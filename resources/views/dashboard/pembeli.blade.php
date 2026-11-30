@extends('layouts.app')
@section('title', 'Dashboard Pembeli')
@section('content')
<h4 class="mb-3">Halo, {{ auth()->user()->name }} 👋</h4>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Total pesanan</div><div class="fs-3 fw-bold">{{ $orderCount }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Belum dibayar</div><div class="fs-3 fw-bold">{{ $unpaid->count() }}</div></div></div></div>
    <div class="col-md-4"><div class="card bg-primary text-white"><div class="card-body d-flex justify-content-between align-items-center">
        <span>Cari buku favoritmu</span><a href="{{ route('catalog.index') }}" class="btn btn-warning btn-sm">Buka Katalog</a></div></div></div>
</div>
@if($unpaid->count())
    <div class="alert alert-warning">
        Anda memiliki pesanan yang belum dibayar:
        @foreach($unpaid as $t)<a class="alert-link ms-2" href="{{ route('payment.show', $t) }}">{{ $t->invoice_no }}</a>@endforeach
    </div>
@endif
<div class="card"><div class="card-body"><h6>Pesanan Terakhir</h6>@include('partials.trx-table', ['rows' => $latest])</div></div>
@endsection
