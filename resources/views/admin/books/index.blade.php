@extends('layouts.app')
@section('title', 'Data Buku')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Buku</h4>
    <a href="{{ route('admin.books.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Buku</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul / kode / penulis"></div>
    <div class="col-md-3"><select name="category_id" class="form-select"><option value="">Semua kategori</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-auto"><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button></div>
</form>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Sampul</th><th>Kode</th><th>Judul / Penulis</th><th>Kategori</th><th class="text-end">Harga Beli</th><th class="text-end">Harga Jual</th><th class="text-center">Stok</th><th class="text-end">Aksi</th></tr></thead><tbody>
    @forelse($books as $b)
        <tr>
            <td><img src="{{ $b->cover_url }}" width="42" class="rounded" alt=""></td>
            <td>{{ $b->code }}</td>
            <td><strong>{{ $b->title }}</strong><div class="small text-muted">{{ $b->author }}</div></td>
            <td>{{ $b->category->name }}</td>
            <td class="text-end">@rp($b->buy_price)</td><td class="text-end">@rp($b->sell_price)</td>
            <td class="text-center"><span class="badge bg-{{ $b->stock <= \App\Models\Book::LOW_STOCK ? 'danger' : 'success' }}">{{ $b->stock }}</span></td>
            <td class="text-end">
                <a href="{{ route('admin.books.edit', $b) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('admin.books.destroy', $b) }}" class="d-inline" onsubmit="return confirm('Hapus buku ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td>
        </tr>
    @empty <tr><td colspan="8" class="text-center text-muted">Buku tidak ditemukan.</td></tr> @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $books->links() }}</div>
@endsection
