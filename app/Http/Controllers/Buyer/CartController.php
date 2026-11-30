<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function cart(): CartService { return new CartService('pembeli'); }

    public function index()
    {
        $cart = $this->cart();

        return view('buyer.cart', ['items' => $cart->items(), 'total' => $cart->total()]);
    }

    public function add(Request $request, Book $book)
    {
        $qty = (int) $request->validate(['qty' => 'required|integer|min:1'])['qty'];
        if ($this->cart()->qty($book->id) + $qty > $book->stock) {
            return back()->with('error', "Stok \"{$book->title}\" hanya {$book->stock}.");
        }
        $this->cart()->add($book->id, $qty);

        return redirect()->route('cart.index')->with('success', 'Buku masuk keranjang.');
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
}
