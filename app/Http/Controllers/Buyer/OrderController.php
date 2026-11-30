<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use RuntimeException;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = new CartService('pembeli');
        $items = $cart->items();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        return view('buyer.checkout', ['items' => $items, 'total' => $cart->total()]);
    }

    public function store(Request $request, CheckoutService $service)
    {
        $data = $request->validate([
            'pickup_method' => 'required|in:ambil_sendiri',
            'note' => 'nullable|string|max:255',
        ]);
        $cart = new CartService('pembeli');

        try {
            $trx = $service->create($cart->raw(), [
                'user_id' => $request->user()->id,
                'channel' => 'online',
                'customer_name' => $request->user()->name,
                'payment_method' => 'midtrans',
                'payment_status' => 'pending',
                'order_status' => 'menunggu_pembayaran',
                'pickup_method' => $data['pickup_method'],
                'note' => $data['note'] ?? null,
            ]);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $cart->clear();

        return redirect()->route('payment.show', $trx);
    }

    public function history(Request $request)
    {
        return view('buyer.history', [
            'orders' => $request->user()->transactions()->withCount('items')->latest()->paginate(10),
        ]);
    }
}
