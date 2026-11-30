@extends('layouts.app')
@section('title', 'Keranjang Belanja')
@section('content')
<h4 class="mb-3"><i class="bi bi-cart3"></i> Keranjang Belanja</h4>
@if($items->isEmpty())
    <div class="alert alert-info">Keranjang masih kosong. <a href="{{ route('catalog.index') }}">Lihat katalog</a></div>
@else
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Buku</th><th class="text-end">Harga</th><th style="width:110px">Jumlah</th><th class="text-end">Subtotal</th><th></th></tr></thead><tbody>
    @foreach($items as $i)
        <tr>
            <td><div class="d-flex align-items-center gap-2"><img src="{{ $i['book']->cover_url }}" width="40" class="rounded" alt=""><span>{{ $i['book']->title }}</span></div></td>
            <td class="text-end">@rp($i['book']->sell_price)</td>
            <td><form method="POST" action="{{ route('cart.update', $i['book']) }}">@csrf @method('PUT')
                <input type="number" name="qty" value="{{ $i['qty'] }}" min="0" max="{{ $i['book']->stock }}" class="form-control form-control-sm" onchange="this.form.submit()"></form></td>
            <td class="text-end">@rp($i['subtotal'])</td>
            <td><form method="POST" action="{{ route('cart.remove', $i['book']) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td>
        </tr>
    @endforeach
    </tbody><tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end fs-5">@rp($total)</th><th></th></tr></tfoot></table></div></div>
<div class="d-flex justify-content-between mt-3">
    <a href="{{ route('catalog.index') }}" class="btn btn-light">Lanjut belanja</a>
    <a href="{{ route('checkout') }}" class="btn btn-success">Checkout <i class="bi bi-arrow-right"></i></a>
</div>
@endif
@endsection
