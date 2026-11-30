@extends('layouts.app')
@section('title', 'Laporan Penjualan')
@section('content')
<h4 class="mb-3"><i class="bi bi-graph-up"></i> Laporan Penjualan</h4>
<div class="card mb-3"><div class="card-body">
    <form method="GET" class="row g-2 align-items-end" id="filterForm">
        <div class="col-md-2"><label class="form-label small">Jenis laporan</label>
            <select name="mode" class="form-select"><option value="daily" @selected($mode==='daily')>Harian</option><option value="monthly" @selected($mode==='monthly')>Bulanan</option></select></div>
        <div class="col-md-2"><label class="form-label small">Dari tanggal</label><input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control"></div>
        <div class="col-md-2"><label class="form-label small">Sampai tanggal</label><input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control"></div>
        <div class="col-md-2"><label class="form-label small">Status bayar</label>
            <select name="status" class="form-select"><option value="">Semua</option>
                @foreach(['paid'=>'Lunas','pending'=>'Pending','failed'=>'Gagal','expired'=>'Kedaluwarsa'] as $k=>$v)<option value="{{ $k }}" @selected($status===$k)>{{ $v }}</option>@endforeach</select></div>
        <div class="col-auto"><button class="btn btn-primary"><i class="bi bi-funnel"></i> Tampilkan</button></div>
        <div class="col-auto ms-auto">
            <a class="btn btn-success" href="{{ route('admin.reports.excel', request()->query()) }}"><i class="bi bi-file-earmark-excel"></i> Excel</a>
            <a class="btn btn-danger" href="{{ route('admin.reports.pdf', request()->query()) }}"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        </div>
    </form>
</div></div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted small">Total pendapatan (lunas)</div><div class="fs-4 fw-bold text-success">@rp($revenue)</div></div></div></div>
    @foreach(['paid'=>['Lunas','success'],'pending'=>['Pending','warning'],'failed'=>['Gagal','danger'],'expired'=>['Kedaluwarsa','secondary']] as $k=>[$label,$color])
        <div class="col-6 col-md"><div class="card"><div class="card-body"><div class="text-muted small">Transaksi {{ $label }}</div><div class="fs-4 fw-bold text-{{ $color }}">{{ $countByStatus[$k] ?? 0 }}</div></div></div></div>
    @endforeach
</div>

<div class="card mb-3"><div class="card-body"><h6>Grafik Penjualan {{ $mode === 'monthly' ? 'Bulanan' : 'Harian' }}</h6><canvas id="chart" height="90"></canvas></div></div>

<div class="card"><div class="card-body">
    <h6>Daftar Transaksi ({{ $from->format('d/m/Y') }} – {{ $to->format('d/m/Y') }})</h6>
    <div class="table-responsive"><table class="table table-sm table-hover align-middle">
        <thead><tr><th>Invoice</th><th>Tanggal</th><th>Channel</th><th>Pelanggan</th><th>Kasir</th><th>Metode</th><th>Status Bayar</th><th class="text-end">Total</th></tr></thead><tbody>
        @forelse($transactions as $t)
            <tr><td><a href="{{ route('nota.show', $t) }}">{{ $t->invoice_no }}</a></td><td>{{ $t->created_at->format('d/m/Y H:i') }}</td><td>{{ ucfirst($t->channel) }}</td>
                <td>{{ $t->buyer->name ?? $t->customer_name ?? '-' }}</td><td>{{ $t->cashier->name ?? '-' }}</td>
                <td>{{ $t->payment_method === 'cash' ? 'Tunai' : 'Transfer' }}</td>
                <td>@include('partials.status-badge', ['trx' => $t])</td><td class="text-end">@rp($t->total)</td></tr>
        @empty <tr><td colspan="8" class="text-center text-muted">Tidak ada data pada rentang ini.</td></tr> @endforelse
        </tbody></table></div>
    {{ $transactions->links() }}
</div></div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: { labels: @json($chart['labels']), datasets: [{ label: 'Penjualan (Rp)', data: @json($chart['data']), backgroundColor: '#1f3a2c' }] },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>
@endpush
