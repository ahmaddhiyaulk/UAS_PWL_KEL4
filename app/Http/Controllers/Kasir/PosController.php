<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use RuntimeException;

class PosController extends Controller
{
    private function cart(): CartService { return new CartService('kasir'); }

    public function index(Request $request)
    {
        $cart = $this->cart();

        return view('kasir.pos', [
            'books' => Book::search($request->q)->where('stock', '>', 0)->orderBy('title')->limit(12)->get(),
            'items' => $cart->items(),
            'total' => $cart->total(),
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate(['book_id' => 'required|exists:books,id', 'qty' => 'required|integer|min:1']);
        $book = Book::findOrFail($data['book_id']);
        $want = $this->cart()->qty($book->id) + $data['qty'];

        if ($want > $book->stock) {
            return back()->with('error', "Stok \"{$book->title}\" hanya {$book->stock}.");
        }
        $this->cart()->add($book->id, $data['qty']);

        return back()->with('success', "\"{$book->title}\" ditambahkan.");
    }

    public function update(Request $request, Book $book)
    {
        $qty = (int) $request->validate(['qty' => 'required|integer|min:0'])['qty'];
        if ($qty > $book->stock) {
            return back()->with('error', "Stok \"{$book->title}\" hanya {$book->stock}.");
        }
        $this->cart()->set($book->id, $qty);

        return back();
    }

    public function remove(Book $book)
    {
        $this->cart()->remove($book->id);

        return back();
    }

    public function checkout(Request $request, CheckoutService $service)
    {
        $cart = $this->cart();
        $total = $cart->total();
        $data = $request->validate([
            'payment_method' => 'required|in:cash,midtrans',
            'customer_name' => 'nullable|string|max:100',
            'paid_amount' => 'required_if:payment_method,cash|nullable|integer|min:0',
        ]);

        if ($data['payment_method'] === 'cash' && (int) $data['paid_amount'] < $total) {
            return back()->withInput()->with('error', 'Uang pembayaran kurang dari total belanja.');
        }

        $isCash = $data['payment_method'] === 'cash';

        try {
            $trx = $service->create($cart->raw(), [
                'cashier_id' => $request->user()->id,
                'channel' => 'kasir',
                'customer_name' => $data['customer_name'] ?? null,
                'payment_method' => $data['payment_method'],
                'payment_status' => $isCash ? 'paid' : 'pending',
                'order_status' => $isCash ? 'selesai' : 'menunggu_pembayaran',
                'paid_amount' => $isCash ? (int) $data['paid_amount'] : 0,
                'paid_at' => $isCash ? now() : null,
            ]);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $cart->clear();

        return $isCash
            ? redirect()->route('nota.show', $trx)->with('success', 'Transaksi berhasil disimpan.')
            : redirect()->route('payment.show', $trx);
    }

    public function history(Request $request)
    {
        $transactions = Transaction::where('cashier_id', $request->user()->id)
            ->when($request->date, fn ($q, $d) => $q->whereDate('created_at', $d))
            ->latest()->paginate(15)->withQueryString();

        return view('kasir.history', compact('transactions'));
    }

    /** Pesanan online (pembeli) yang perlu disiapkan / diambil. */
    public function orders()
    {
        $orders = Transaction::with(['buyer', 'items'])->where('channel', 'online')
            ->latest()->paginate(15);

        return view('kasir.orders', compact('orders'));
    }

    public function updateOrder(Request $request, Transaction $transaction)
    {
        abort_unless($transaction->channel === 'online' && $transaction->payment_status === 'paid', 404);
        $data = $request->validate(['order_status' => 'required|in:diproses,siap_diambil,selesai']);
        $transaction->update($data);

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
