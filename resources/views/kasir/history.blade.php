@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Riwayat Transaksi</h4>
    <form class="d-flex gap-2" method="GET"><input type="date" name="date" value="{{ request('date') }}" class="form-control"><button class="btn btn-outline-primary">Filter</button></form>
</div>
<div class="card"><div class="card-body">@include('partials.trx-table', ['rows' => $transactions])</div></div>
<div class="mt-3">{{ $transactions->links() }}</div>
@endsection
