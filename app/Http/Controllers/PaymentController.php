<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use RuntimeException;

class PaymentController extends Controller
{
    public function __construct(private MidtransService $midtrans) {}

    private function authorizeTrx(Request $request, Transaction $trx): void
    {
        $u = $request->user();
        abort_unless($u->isStaff() || $trx->user_id === $u->id, 403);
    }

    public function show(Request $request, Transaction $transaction)
    {
        $this->authorizeTrx($request, $transaction);

        if ($transaction->payment_status !== 'pending') {
            return redirect()->route('nota.show', $transaction);
        }

        $isConfigured = $this->midtrans->isConfigured();
        $token = null;

        if ($isConfigured) {
            try {
                $token = $this->midtrans->snapToken($transaction->load('items', 'buyer'));
            } catch (RuntimeException $e) {
                return redirect()->route('nota.show', $transaction)->with('error', $e->getMessage());
            }
        }

        return view('payment.show', [
            'trx' => $transaction,
            'token' => $token,
            'isConfigured' => $isConfigured,
        ]);
    }

    /** Dipanggil setelah Snap selesai (dan sebagai fallback webhook saat development lokal). */
    public function check(Request $request, Transaction $transaction)
    {
        $this->authorizeTrx($request, $transaction);

        if ($this->midtrans->isConfigured()) {
            $data = $this->midtrans->status($transaction->invoice_no);
            if (! empty($data['transaction_status'])) {
                $this->midtrans->apply($transaction->fresh(['items']), $data);
            }
        }

        $fresh = $transaction->fresh();

        return redirect()->route('nota.show', $fresh)->with(
            $fresh->payment_status === 'paid' ? 'success' : 'error',
            $fresh->payment_status === 'paid'
                ? 'Pembayaran berhasil.'
                : 'Status pembayaran: '.strtoupper($fresh->payment_status)
        );
    }

    /** Simulasi pembayaran sandbox lokal saat kunci Midtrans belum diisi di .env. */
    public function simulate(Request $request, Transaction $transaction)
    {
        $this->authorizeTrx($request, $transaction);
        abort_if($this->midtrans->isConfigured(), 403, 'Simulasi dinonaktifkan saat Midtrans aktif.');

        if ($transaction->payment_status !== 'pending') {
            return redirect()->route('nota.show', $transaction);
        }

        $data = $request->validate([
            'action' => 'required|in:success,failed,expired',
            'channel' => 'required|in:bca,bni,bri,mandiri,permata',
        ]);

        $statusMap = [
            'success' => 'settlement',
            'failed' => 'cancel',
            'expired' => 'expire',
        ];

        $this->midtrans->apply($transaction->fresh(['items']), [
            'transaction_status' => $statusMap[$data['action']],
            'fraud_status' => 'accept',
            'payment_type' => 'bank_transfer',
            'va_numbers' => [['bank' => $data['channel']]],
        ]);

        $fresh = $transaction->fresh();

        return redirect()->route('nota.show', $fresh)->with(
            $fresh->payment_status === 'paid' ? 'success' : 'error',
            $fresh->payment_status === 'paid'
                ? 'Pembayaran melalui Payment Gateway berhasil.'
                : 'Pembayaran dibatalkan / kedaluwarsa (stok buku dikembalikan).'
        );
    }

    /** Webhook (HTTP Notification URL) dari Midtrans. */
    public function notification(Request $request)
    {
        if (! $this->midtrans->isConfigured()) {
            return response()->json(['message' => 'midtrans not configured'], 503);
        }

        $data = $request->all();
        if (! $this->midtrans->validSignature($data)) {
            return response()->json(['message' => 'invalid signature'], 403);
        }
        $trx = Transaction::with('items')->where('invoice_no', $data['order_id'] ?? '')->first();
        if ($trx) {
            $this->midtrans->apply($trx, $data);
        }

        return response()->json(['message' => 'ok']);
    }
}
