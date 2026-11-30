<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Integrasi Midtrans Snap (sandbox) via HTTP API. */
class MidtransService
{
    public function isConfigured(): bool
    {
        $serverKey = (string) config('midtrans.server_key');
        $clientKey = (string) config('midtrans.client_key');

        return $serverKey !== ''
            && $clientKey !== ''
            && ! str_contains($serverKey, 'ISI_DISINI')
            && ! str_contains($clientKey, 'ISI_DISINI');
    }

    public function snapToken(Transaction $trx): string
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Kunci Midtrans belum dikonfigurasi pada file .env.');
        }

        if ($trx->snap_token) {
            return $trx->snap_token;
        }

        $customerDetails = array_filter([
            'first_name' => $trx->customer_name ?: ($trx->buyer->name ?? 'Pelanggan'),
            'email' => $trx->buyer->email ?? null,
            'phone' => $trx->buyer->phone ?? null,
        ], fn ($value) => filled($value));

        $payload = [
            'transaction_details' => [
                'order_id' => $trx->invoice_no,
                'gross_amount' => (int) $trx->total,
            ],
            'item_details' => $trx->items->map(fn ($i) => [
                'id' => (string) ($i->book_id ?? $i->id),
                'price' => (int) $i->price,
                'quantity' => (int) $i->qty,
                'name' => mb_substr($i->title, 0, 50),
            ])->values()->all(),
            'customer_details' => $customerDetails,
            'enabled_payments' => ['bank_transfer', 'bca_va', 'bni_va', 'bri_va', 'permata_va', 'echannel'],
            'callbacks' => [
                'finish' => route('payment.check', $trx),
            ],
        ];

        $res = Http::withBasicAuth((string) config('midtrans.server_key'), '')
            ->timeout(15)
            ->acceptJson()
            ->asJson()
            ->post(config('midtrans.snap_url'), $payload);

        if ($res->failed() || ! $res->json('token')) {
            $message = $res->json('error_messages.0') ?? $res->body();
            throw new RuntimeException('Gagal membuat token pembayaran: '.$message);
        }

        $trx->update(['snap_token' => $res->json('token')]);

        return $res->json('token');
    }

    public function status(string $orderId): array
    {
        if (! $this->isConfigured()) {
            return [];
        }

        $res = Http::withBasicAuth((string) config('midtrans.server_key'), '')
            ->timeout(15)
            ->acceptJson()
            ->get(config('midtrans.api_url')."/v2/{$orderId}/status");

        return $res->successful() ? ($res->json() ?? []) : [];
    }

    public function validSignature(array $d): bool
    {
        $serverKey = (string) config('midtrans.server_key');
        if ($serverKey === '') {
            return false;
        }

        $expected = hash(
            'sha512',
            ($d['order_id'] ?? '').($d['status_code'] ?? '').($d['gross_amount'] ?? '').$serverKey
        );

        return hash_equals($expected, (string) ($d['signature_key'] ?? ''));
    }

    public function apply(Transaction $trx, array $d): void
    {
        $status = $d['transaction_status'] ?? '';
        $fraud = $d['fraud_status'] ?? 'accept';
        $detail = $this->extractPaymentDetail($d);

        if ($status === 'capture' && $fraud === 'challenge') {
            if ($detail) {
                $trx->update(['payment_detail' => $detail]);
            }
            return;
        }

        if (in_array($status, ['capture', 'settlement'], true) && $fraud === 'accept') {
            $trx->markPaid($detail);
        } elseif ($status === 'pending') {
            if ($detail) {
                $trx->update(['payment_detail' => $detail]);
            }
        } elseif (in_array($status, ['deny', 'cancel', 'failure'], true)) {
            $trx->markFailed('failed');
        } elseif ($status === 'expire') {
            $trx->markFailed('expired');
        }
    }

    private function extractPaymentDetail(array $d): ?string
    {
        $type = $d['payment_type'] ?? null;
        if (! $type) {
            return null;
        }

        if ($type === 'bank_transfer' && ! empty($d['va_numbers'][0]['bank'])) {
            return 'bank_transfer ('.strtoupper((string) $d['va_numbers'][0]['bank']).')';
        }

        if ($type === 'bank_transfer' && ! empty($d['permata_va_number'])) {
            return 'bank_transfer (PERMATA)';
        }

        if ($type === 'echannel') {
            return 'bank_transfer (MANDIRI)';
        }

        return (string) $type;
    }
}
