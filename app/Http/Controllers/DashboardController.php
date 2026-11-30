<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route(match ($request->user()->role) {
            'admin' => 'admin.dashboard',
            'kasir' => 'kasir.dashboard',
            default => 'catalog.index',
        });
    }

    public function admin()
    {
        $chart = Transaction::salesSeries(now()->subDays(13)->startOfDay(), now()->endOfDay());

        return view('dashboard.admin', [
            'totalBooks' => Book::count(),
            'totalCategories' => Category::count(),
            'totalStock' => Book::sum('stock'),
            'totalTransactions' => Transaction::paid()->count(),
            'revenue' => Transaction::paid()->sum('total'),
            'lowStock' => Book::where('stock', '<=', Book::LOW_STOCK)->orderBy('stock')->limit(8)->get(),
            'latest' => Transaction::latest()->limit(8)->get(),
            'chart' => $chart,
        ]);
    }

    public function kasir(Request $request)
    {
        $me = $request->user()->id;
        $today = Transaction::paid()->where('cashier_id', $me)->whereDate('paid_at', today());

        return view('dashboard.kasir', [
            'todayCount' => (clone $today)->count(),
            'todayRevenue' => (clone $today)->sum('total'),
            'pendingOrders' => Transaction::paid()->where('channel', 'online')->whereIn('order_status', ['diproses', 'siap_diambil'])->count(),
            'latest' => Transaction::where('cashier_id', $me)->latest()->limit(8)->get(),
        ]);
    }

    public function pembeli(Request $request)
    {
        $me = $request->user();

        return view('dashboard.pembeli', [
            'orderCount' => $me->transactions()->count(),
            'unpaid' => $me->transactions()->where('payment_status', 'pending')->get(),
            'latest' => $me->transactions()->latest()->limit(5)->get(),
        ]);
    }
}
