@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<h4 class="mb-3">Checkout</h4>
<div class="row g-3">
    <div class="col-md-7"><div class="card"><div class="card-body">
        <h6>Ringkasan Pesanan</h6>
        <table class="table table-sm">
            @foreach($items as $i)<tr><td>{{ $i['book']->title }} <span class="text-muted">× {{ $i['qty'] }}</span></td><td class="text-end">@rp($i['subtotal'])</td></tr>@endforeach
            <tr class="fw-bold"><td>Total</td><td class="text-end">@rp($total)</td></tr>
        </table>
    </div></div></div>
    <div class="col-md-5"><div class="card"><div class="card-body">
        <form method="POST" action="{{ route('checkout.store') }}">@csrf
            <h6>Metode Pengambilan</h6>
            <div class="form-check mb-3"><input class="form-check-input" type="radio" name="pickup_method" id="p1" value="ambil_sendiri" checked>
                <label class="form-check-label" for="p1"><i class="bi bi-shop"></i> Ambil sendiri di TB. Nusantara Ilmu</label></div>
            <div class="mb-3"><label class="form-label">Catatan (opsional)</label><input name="note" class="form-control" maxlength="255" placeholder="Misal: diambil sore hari"></div>
            <div class="alert alert-info small">Pembayaran diproses melalui <strong>Payment Gateway (Sandbox)</strong>. Stok ditahan hingga pembayaran selesai/kedaluwarsa.</div>
            <button class="btn btn-success w-100"><i class="bi bi-credit-card"></i> Buat Pesanan & Bayar</button>
        </form>
    </div></div></div>
</div>
@endsection
