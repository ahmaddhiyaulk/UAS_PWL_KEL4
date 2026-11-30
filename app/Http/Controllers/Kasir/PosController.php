<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $booksQuery = Book::with('category')->where('stock', '>', 0);

        if ($request->filled('category_id')) {
            $booksQuery->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $booksQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        $books = $booksQuery->orderBy('title')->get();

        $cart = session()->get('pos_cart', []);
        $subtotal = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);

        return view('kasir.pos', compact('categories', 'books', 'cart', 'subtotal'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'qty'     => 'nullable|integer|min:1',
        ]);

        $book = Book::findOrFail($request->book_id);
        $qtyToAdd = $request->input('qty', 1);

        if ($book->stock < $qtyToAdd) {
            return back()->with('error', "Stok buku \"{$book->title}\" tidak mencukupi (sisa {$book->stock}).");
        }

        $cart = session()->get('pos_cart', []);

        if (isset($cart[$book->id])) {
            $newQty = $cart[$book->id]['qty'] + $qtyToAdd;
            if ($newQty > $book->stock) {
                return back()->with('error', "Jumlah melebihi stok tersedia ({$book->stock}).");
            }
            $cart[$book->id]['qty'] = $newQty;
        } else {
            $cart[$book->id] = [
                'book_id' => $book->id,
                'title'   => $book->title,
                'author'  => $book->author,
                'price'   => (float) $book->price,
                'qty'     => $qtyToAdd,
                'stock'   => (int) $book->stock,
            ];
        }

        session()->put('pos_cart', $cart);

        return back()->with('success', "\"{$book->title}\" ditambahkan ke keranjang kasir.");
    }

    public function updateCart(Request $request, $bookId)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $cart = session()->get('pos_cart', []);
        if (!isset($cart[$bookId])) {
            return back()->with('error', 'Item tidak ditemukan di keranjang.');
        }

        $book = Book::findOrFail($bookId);
        if ($request->qty > $book->stock) {
            return back()->with('error', "Stok maksimal untuk buku ini adalah {$book->stock}.");
        }

        $cart[$bookId]['qty'] = $request->qty;
        session()->put('pos_cart', $cart);

        return back()->with('success', 'Jumlah item diperbarui.');
    }

    public function removeFromCart($bookId)
    {
        $cart = session()->get('pos_cart', []);
        if (isset($cart[$bookId])) {
            unset($cart[$bookId]);
            session()->put('pos_cart', $cart);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function clearCart()
    {
        session()->forget('pos_cart');
        return back()->with('success', 'Keranjang kasir dikosongkan.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name'  => 'nullable|string|max:120',
            'payment_method' => 'required|in:cash,qris,transfer',
            'paid_amount'    => 'required|numeric|min:0',
            'discount'       => 'nullable|numeric|min:0',
            'notes'          => 'nullable|string|max:500',
        ]);

        $cart = session()->get('pos_cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang kasir masih kosong.');
        }

        $subtotal = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);
        $discount = min((float) $request->input('discount', 0), $subtotal);
        $totalAmount = max(0, $subtotal - $discount);
        $paidAmount = (float) $request->paid_amount;

        if ($request->payment_method === 'cash' && $paidAmount < $totalAmount) {
            return back()->with('error', 'Nominal uang bayar kurang dari total transaksi.');
        }

        $changeAmount = max(0, $paidAmount - $totalAmount);

        try {
            $transaction = DB::transaction(function () use ($request, $cart, $totalAmount, $paidAmount, $changeAmount) {
                $invoiceCode = 'INV-POS-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));

                $trx = Transaction::create([
                    'code'           => $invoiceCode,
                    'user_id'        => Auth::id(),
                    'customer_name'  => $request->filled('customer_name') ? $request->customer_name : 'Pelanggan Umum',
                    'total_amount'   => $totalAmount,
                    'paid_amount'    => $paidAmount,
                    'change_amount'  => $changeAmount,
                    'payment_method' => $request->payment_method,
                    'status'         => 'paid',
                    'channel'        => 'pos',
                    'notes'          => $request->notes,
                ]);

                foreach ($cart as $item) {
                    $book = Book::lockForUpdate()->findOrFail($item['book_id']);

                    if ($book->stock < $item['qty']) {
                        throw new \RuntimeException("Stok \"{$book->title}\" tidak mencukupi.");
                    }

                    $lineSubtotal = $item['price'] * $item['qty'];

                    TransactionItem::create([
                        'transaction_id' => $trx->id,
                        'book_id'        => $book->id,
                        'quantity'       => $item['qty'],
                        'price'          => $item['price'],
                        'subtotal'       => $lineSubtotal,
                    ]);

                    $book->decrement('stock', $item['qty']);
                }

                return $trx;
            });

            session()->forget('pos_cart');

            return redirect()
                ->route('transactions.nota', $transaction->id)
                ->with('success', 'Transaksi POS berhasil disimpan.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }

    public function orders(Request $request)
    {
        $status = $request->get('status', 'pending');

        $orders = Transaction::with(['items.book', 'user'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15);

        return view('kasir.orders', compact('orders', 'status'));
    }

    public function confirmOrder($id)
    {
        $transaction = Transaction::with('items.book')->findOrFail($id);

        if ($transaction->status === 'paid') {
            return redirect()->route('transactions.nota', $transaction->id)
                ->with('info', 'Pesanan sudah berstatus lunas.');
        }

        DB::transaction(function () use ($transaction) {
            foreach ($transaction->items as $item) {
                if ($item->book) {
                    $item->book->decrement('stock', $item->quantity);
                }
            }

            $transaction->update([
                'status'      => 'paid',
                'paid_amount' => $transaction->paid_amount ?: $transaction->total_amount,
            ]);
        });

        return redirect()
            ->route('transactions.nota', $transaction->id)
            ->with('success', 'Pesanan berhasil dikonfirmasi dan stok telah diperbarui.');
    }

    public function history(Request $request)
    {
        $query = Transaction::with(['items.book', 'user'])
            ->where('status', 'paid');

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $transactions = $query->latest()->paginate(15);
        $totalOmzet = (clone $query)->sum('total_amount');

        return view('kasir.history', compact('transactions', 'totalOmzet'));
    }
}