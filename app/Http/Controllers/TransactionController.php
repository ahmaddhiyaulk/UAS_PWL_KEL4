<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::with(['items.book', 'user'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15);

        return view('kasir.history', compact('transactions'));
    }

    public function show($id)
    {
        $transaction = Transaction::with(['items.book.category', 'user'])->findOrFail($id);

        return view('transactions.nota', compact('transaction'));
    }

    public function nota($id)
    {
        $transaction = Transaction::with(['items.book.category', 'user'])->findOrFail($id);

        return view('transactions.nota', compact('transaction'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,cancelled',
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }
}