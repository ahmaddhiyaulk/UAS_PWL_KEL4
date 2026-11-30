@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h4 class="mb-3">Dashboard Admin</h4>
<div class="row g-3 mb-4">
    @foreach([
        ['Total Buku', $totalBooks, 'bi-book', 'primary'],
        ['Total Kategori', $totalCategories, 'bi-tags', 'info'],
        ['Total Stok', $totalStock, 'bi-boxes', 'warning'],
        ['Transaksi Lunas', $totalTransactions, 'bi-receipt', 'success'],
        ['Total Pendapatan', null, 'bi-cash-coin', 'danger'],
    ] as [$label, $val, $icon, $color])
        <div class="col-6 col-lg">
            <div class="card border-start border-4 border-{{ $color }}"><div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="text-muted small">{{ $label }}</div>
                    <div class="fs-5 fw-bold">{{ $val === null ? '' : number_format($val, 0, ',', '.') }}@if($val === null)@rp($revenue)@endif</div></div>
                <i class="bi {{ $icon }} stat-icon text-{{ $color }}"></i>
            </div></div>
        </div>
    @endforeach
</div>
<div class="row g-3">
    <div class="col-lg-8"><div class="card"><div class="card-body">
        <h6>Grafik Penjualan 14 Hari Terakhir</h6><canvas id="salesChart" height="110"></canvas>
    </div></div></div>
    <div class="col-lg-4"><div class="card"><div class="card-body">
        <h6><i class="bi bi-exclamation-triangle text-danger"></i> Stok Menipis (≤ {{ \App\Models\Book::LOW_STOCK }})</h6>
        <ul class="list-group list-group-flush">
            @forelse($lowStock as $b)
                <li class="list-group-item d-flex justify-content-between px-0"><span>{{ $b->title }}</span><span class="badge bg-danger">{{ $b->stock }}</span></li>
            @empty <li class="list-group-item px-0 text-muted">Semua stok aman.</li> @endforelse
        </ul>
    </div></div></div>
    <div class="col-12"><div class="card"><div class="card-body">
        <h6>Transaksi Terbaru</h6>
        @include('partials.trx-table', ['rows' => $latest])
    </div></div></div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: { labels: @json($chart['labels']), datasets: [{ label: 'Penjualan (Rp)', data: @json($chart['data']), borderColor: '#1f3a2c', backgroundColor: 'rgba(184,147,90,.2)', fill: true, tension: .3 }] },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>
@endpush
