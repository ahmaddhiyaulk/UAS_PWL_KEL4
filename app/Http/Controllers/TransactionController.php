<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function nota(Request $request, Transaction $transaction)
    {
        $u = $request->user();
        abort_unless($u->isStaff() || $transaction->user_id === $u->id, 403);

        return view('transactions.nota', ['trx' => $transaction->load('items', 'buyer', 'cashier')]);
    }
}
