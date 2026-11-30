<?php

namespace App\Http\Controllers\Admin;

use App\Exports\SalesExport;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$from, $to, $mode, $status] = $this->filters($request);
        $query = $this->query($from, $to, $status);

        return view('reports.index', [
            'from' => $from, 'to' => $to, 'mode' => $mode, 'status' => $status,
            'transactions' => (clone $query)->latest()->paginate(15)->withQueryString(),
            'revenue' => Transaction::paid()->whereBetween('created_at', [$from, $to])->sum('total'),
            'countByStatus' => Transaction::whereBetween('created_at', [$from, $to])
                ->selectRaw('payment_status, count(*) as c')->groupBy('payment_status')->pluck('c', 'payment_status'),
            'chart' => Transaction::salesSeries($from, $to, $mode),
        ]);
    }

    public function excel(Request $request)
    {
        [$from, $to, , $status] = $this->filters($request);
        $rows = $this->query($from, $to, $status)->latest()->get();
        $filename = 'laporan-penjualan-'.$from->format('Ymd').'-'.$to->format('Ymd').'.xlsx';

        return response(
            Excel::raw(new SalesExport($rows), \Maatwebsite\Excel\Excel::XLSX),
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            ]
        );
    }

    public function pdf(Request $request)
    {
        [$from, $to, $mode, $status] = $this->filters($request);
        $rows = $this->query($from, $to, $status)->latest()->get();

        $pdf = Pdf::loadView('reports.pdf', [
            'rows' => $rows, 'from' => $from, 'to' => $to, 'mode' => $mode,
            'revenue' => $rows->where('payment_status', 'paid')->sum('total'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-penjualan-'.$from->format('Ymd').'-'.$to->format('Ymd').'.pdf');
    }

    private function filters(Request $request): array
    {
        $mode = $request->input('mode') === 'monthly' ? 'monthly' : 'daily';
        $from = Carbon::parse($request->input('from', $mode === 'monthly' ? now()->subMonths(5)->startOfMonth() : now()->subDays(29)))->startOfDay();
        $to = Carbon::parse($request->input('to', now()))->endOfDay();
        if ($from->gt($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }
        $status = in_array($request->status, ['pending', 'paid', 'failed', 'expired']) ? $request->status : null;

        return [$from, $to, $mode, $status];
    }

    private function query(Carbon $from, Carbon $to, ?string $status)
    {
        return Transaction::with(['buyer', 'cashier'])
            ->whereBetween('created_at', [$from, $to])
            ->when($status, fn ($q) => $q->where('payment_status', $status));
    }
}
