@extends('layouts.app')
@section('title', 'Dashboard Kasir')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Dashboard Kasir</h4>
    <a href="{{ route('kasir.pos') }}" class="btn btn-primary"><i class="bi bi-cart-plus"></i> Transaksi Baru</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Transaksi saya hari ini</div><div class="fs-3 fw-bold">{{ $todayCount }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Pendapatan hari ini</div><div class="fs-3 fw-bold">@rp($todayRevenue)</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Pesanan online perlu diproses</div>
        <div class="fs-3 fw-bold">{{ $pendingOrders }} <a class="fs-6" href="{{ route('kasir.orders') }}">lihat</a></div></div></div></div>
</div>
<div class="card"><div class="card-body"><h6>Transaksi Terakhir Saya</h6>@include('partials.trx-table', ['rows' => $latest])</div></div>
@endsection
