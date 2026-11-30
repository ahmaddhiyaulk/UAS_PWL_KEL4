<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Laporan Penjualan</title>
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
    h2 { margin: 0 0 4px; } table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #999; padding: 4px 6px; } th { background: #e9ecef; } .r { text-align: right; }
</style></head><body>
<h2>Laporan Penjualan — TB. Nusantara Ilmu</h2>
<div>Periode: {{ $from->format('d/m/Y') }} s/d {{ $to->format('d/m/Y') }} ({{ $mode === 'monthly' ? 'Bulanan' : 'Harian' }})</div>
<div>Total pendapatan (lunas): <strong>Rp {{ number_format($revenue, 0, ',', '.') }}</strong></div>
<table>
    <thead><tr><th>No</th><th>Invoice</th><th>Tanggal</th><th>Channel</th><th>Pelanggan</th><th>Kasir</th><th>Metode</th><th>Status</th><th>Total</th></tr></thead>
    <tbody>
    @foreach($rows as $i => $t)
        <tr><td>{{ $i + 1 }}</td><td>{{ $t->invoice_no }}</td><td>{{ $t->created_at->format('d/m/Y H:i') }}</td><td>{{ ucfirst($t->channel) }}</td>
            <td>{{ $t->buyer->name ?? $t->customer_name ?? '-' }}</td><td>{{ $t->cashier->name ?? '-' }}</td>
            <td>{{ $t->payment_method === 'cash' ? 'Tunai' : 'Transfer' }}</td><td>{{ strtoupper($t->payment_status) }}</td>
            <td class="r">Rp {{ number_format($t->total, 0, ',', '.') }}</td></tr>
    @endforeach
    </tbody>
</table>
</body></html>
