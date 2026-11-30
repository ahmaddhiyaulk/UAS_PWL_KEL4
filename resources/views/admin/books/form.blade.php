@extends('layouts.app')
@section('title', $book->exists ? 'Edit Buku' : 'Tambah Buku')
@section('content')
<div class="card"><div class="card-body p-4">
    <h4 class="mb-3">{{ $book->exists ? 'Edit' : 'Tambah' }} Buku</h4>
    <form method="POST" enctype="multipart/form-data" action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}">
        @csrf @if($book->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-md-3 mb-3"><label class="form-label">Kode buku</label><input id="code" value="{{ $book->code }}" class="form-control bg-light" readonly placeholder="Pilih kategori dulu">
                <div class="form-text">Otomatis sesuai kategori.</div></div>
            <div class="col-md-9 mb-3"><label class="form-label">Judul</label><input name="title" value="{{ old('title', $book->title) }}" class="form-control" required></div>
            <div class="col-md-4 mb-3"><label class="form-label">Penulis</label><input name="author" value="{{ old('author', $book->author) }}" class="form-control" required></div>
            <div class="col-md-4 mb-3"><label class="form-label">Penerbit</label><input name="publisher" value="{{ old('publisher', $book->publisher) }}" class="form-control"></div>
            <div class="col-md-2 mb-3"><label class="form-label">Tahun</label><input type="number" name="year" value="{{ old('year', $book->year) }}" class="form-control"></div>
            <div class="col-md-2 mb-3"><label class="form-label">Kategori</label>
                <select name="category_id" id="category_id" class="form-select" required><option value="">Pilih</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $book->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-4 mb-3"><label class="form-label">Harga beli (Rp)</label><input type="number" min="0" name="buy_price" value="{{ old('buy_price', $book->buy_price) }}" class="form-control" required></div>
            <div class="col-md-4 mb-3"><label class="form-label">Harga jual (Rp)</label><input type="number" min="0" name="sell_price" value="{{ old('sell_price', $book->sell_price) }}" class="form-control" required></div>
            <div class="col-md-4 mb-3"><label class="form-label">Stok</label><input type="number" min="0" name="stock" value="{{ old('stock', $book->stock ?? 0) }}" class="form-control" required></div>
            <div class="col-md-8 mb-3"><label class="form-label">Deskripsi</label><textarea name="description" rows="3" class="form-control">{{ old('description', $book->description) }}</textarea></div>
            <div class="col-md-4 mb-3"><label class="form-label">Foto sampul (maks 2 MB)</label>
                <input type="file" name="cover" accept="image/*" class="form-control" onchange="document.getElementById('preview').src = window.URL.createObjectURL(this.files[0])">
                <img id="preview" src="{{ $book->exists ? $book->cover_url : '' }}" class="mt-2 rounded" width="90" alt=""></div>
        </div>
        <button class="btn btn-primary">Simpan</button> <a href="{{ route('admin.books.index') }}" class="btn btn-light">Batal</a>
    </form>
</div></div>
@push('scripts')
<script>
(function () {
    const sel = document.getElementById('category_id'), code = document.getElementById('code');
    const url = @json(route('admin.books.next-code')), bookId = @json($book->exists ? $book->id : null);
    function refresh() {
        if (!sel.value) { code.value = ''; return; }
        const q = new URLSearchParams({ category_id: sel.value }); if (bookId) q.set('book', bookId);
        fetch(url + '?' + q, { headers: { 'Accept': 'application/json' } })
            .then(r => r.json()).then(d => { code.value = d.code || ''; }).catch(() => {});
    }
    sel.addEventListener('change', refresh);
    if (!code.value && sel.value) refresh();
})();
</script>
@endpush
@endsection
