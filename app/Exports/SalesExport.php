<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalesExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(private Collection $rows) {}

    public function headings(): array
    {
        return ['No. Invoice', 'Tanggal', 'Channel', 'Pelanggan', 'Kasir', 'Metode', 'Status Bayar', 'Status Pesanan', 'Total'];
    }

    public function collection(): Enumerable
    {
        return $this->rows->map(fn ($t) => [
            $t->invoice_no,
            $t->created_at->format('d/m/Y H:i'),
            ucfirst($t->channel),
            $t->buyer->name ?? $t->customer_name ?? '-',
            $t->cashier->name ?? '-',
            $t->payment_method === 'cash' ? 'Tunai' : 'Transfer',
            strtoupper($t->payment_status),
            $t->order_status,
            $t->total,
        ]);
    }
}
