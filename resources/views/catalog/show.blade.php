@extends('layouts.app')
@section('title', $book->title)
@section('content')
<a href="{{ route('catalog.index') }}" class="small text-decoration-none d-inline-block mb-3"><i class="bi bi-arrow-left"></i> Kembali ke katalog</a>
<div class="card mb-5" style="border-radius:1.4rem"><div class="card-body p-4 p-lg-5"><div class="row g-4 g-lg-5">
    <div class="col-md-4 col-lg-3"><img src="{{ $book->cover_url }}" class="book-cover pp-detail-cover" alt=""></div>
    <div class="col-md-8 col-lg-9">
        <span class="badge bg-light">{{ $book->category->name }}</span>
        <h3 class="mt-3 mb-3 pp-detail-title">{{ $book->title }}</h3>
        <table class="table table-sm w-auto pp-meta mb-3">
            <tr><td class="text-muted pe-4">Penulis</td><td>{{ $book->author }}</td></tr>
            <tr><td class="text-muted">Penerbit</td><td>{{ $book->publisher ?? '-' }}</td></tr>
            <tr><td class="text-muted">Tahun terbit</td><td>{{ $book->year ?? '-' }}</td></tr>
            <tr><td class="text-muted">Kode</td><td>{{ $book->code }}</td></tr>
            <tr><td class="text-muted">Stok</td><td>{{ $book->stock }}</td></tr>
        </table>
        <p style="color:#5d5548;line-height:1.75;max-width:42rem">{{ $book->description }}</p>
        <div class="pp-detail-price mb-3">@rp($book->sell_price)</div>
        @if($book->stock > 0)
            @if(auth()->guest() || auth()->user()->isPembeli())
            <form method="POST" action="{{ route('cart.add', $book) }}" class="d-flex gap-2" style="max-width:300px">@csrf
                <input type="number" name="qty" value="1" min="1" max="{{ $book->stock }}" class="form-control" style="max-width:90px">
                <button class="btn btn-primary text-nowrap flex-grow-1"><i class="bi bi-cart-plus"></i> Keranjang</button></form>
            @endif
        @else <span class="badge bg-danger fs-6">Stok habis</span> @endif
    </div>
</div></div></div>
@if($related->count())
<div class="pp-eyebrow">Mungkin kamu suka</div>
<h2 class="pp-section-title mb-3">Buku Terkait</h2>
<div class="row row-cols-2 row-cols-md-4 g-3 g-lg-4">
    @foreach($related as $r)
    <div class="col"><div class="pp-book">
        <a href="{{ route('catalog.show', $r) }}" class="pp-book-cover"><img src="{{ $r->cover_url }}" class="book-cover" alt=""></a>
        <a href="{{ route('catalog.show', $r) }}" class="pp-book-title mt-3">{{ $r->title }}</a>
    </div></div>
    @endforeach
</div>
@endif
@endsection
