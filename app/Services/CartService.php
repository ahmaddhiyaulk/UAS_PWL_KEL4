<?php

namespace App\Services;

use App\Models\Book;

/** Keranjang berbasis session. $scope: 'kasir' atau 'pembeli'. */
class CartService
{
    public function __construct(private string $scope = 'pembeli') {}

    private function key(): string { return 'cart_'.$this->scope; }

    public function raw(): array { return session($this->key(), []); }

    public function add(int $bookId, int $qty): void
    {
        $cart = $this->raw();
        $cart[$bookId] = ($cart[$bookId] ?? 0) + $qty;
        session([$this->key() => $cart]);
    }

    public function set(int $bookId, int $qty): void
    {
        $cart = $this->raw();
        if ($qty <= 0) {
            unset($cart[$bookId]);
        } else {
            $cart[$bookId] = $qty;
        }
        session([$this->key() => $cart]);
    }

    public function remove(int $bookId): void { $this->set($bookId, 0); }

    public function clear(): void { session()->forget($this->key()); }

    public function qty(int $bookId): int { return $this->raw()[$bookId] ?? 0; }

    public function count(): int { return array_sum($this->raw()); }

    /** @return \Illuminate\Support\Collection<int, array{book:Book, qty:int, subtotal:int}> */
    public function items()
    {
        $cart = $this->raw();
        $books = Book::whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)->map(function ($qty, $id) use ($books) {
            $book = $books[$id] ?? null;
            return $book ? ['book' => $book, 'qty' => $qty, 'subtotal' => $book->sell_price * $qty] : null;
        })->filter()->values();
    }

    public function total(): int { return (int) $this->items()->sum('subtotal'); }
}
