<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CheckoutService
{
    /**
     * Membuat transaksi + item, lalu mengurangi stok secara otomatis (atomik).
     * @param array<int,int> $cart book_id => qty
     */
    public function create(array $cart, array $attributes): Transaction
    {
        if (empty($cart)) {
            throw new RuntimeException('Keranjang masih kosong.');
        }

        return DB::transaction(function () use ($cart, $attributes) {
            $books = Book::whereIn('id', array_keys($cart))->lockForUpdate()->get()->keyBy('id');
            $lines = [];
            $total = 0;

            foreach ($cart as $id => $qty) {
                $book = $books[$id] ?? null;
                if (! $book) {
                    continue;
                }
                if ($book->stock < $qty) {
                    throw new RuntimeException("Stok \"{$book->title}\" tidak cukup (sisa {$book->stock}).");
                }
                $subtotal = $book->sell_price * $qty;
                $total += $subtotal;
                $lines[] = [
                    'book_id' => $book->id, 'title' => $book->title,
                    'price' => $book->sell_price, 'qty' => $qty, 'subtotal' => $subtotal,
                ];
            }

            if (empty($lines)) {
                throw new RuntimeException('Buku pada keranjang tidak ditemukan.');
            }

            $attributes['paid_amount'] = $attributes['payment_status'] === 'paid'
                ? max($attributes['paid_amount'] ?? 0, $total) : 0;
            $attributes['change_amount'] = $attributes['payment_status'] === 'paid'
                ? max(0, $attributes['paid_amount'] - $total) : 0;

            $trx = Transaction::create($attributes + [
                'invoice_no' => Transaction::invoiceNo(),
                'total' => $total,
            ]);

            foreach ($lines as $line) {
                $trx->items()->create($line);
                Book::where('id', $line['book_id'])->decrement('stock', $line['qty']); // stok berkurang otomatis
            }

            return $trx;
        });
    }
}
