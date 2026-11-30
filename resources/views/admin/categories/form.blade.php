@extends('layouts.app')
@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('content')
<div class="row justify-content-center"><div class="col-md-6"><div class="card"><div class="card-body p-4">
    <h4 class="mb-3">{{ $category->exists ? 'Edit' : 'Tambah' }} Kategori</h4>
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf @if($category->exists) @method('PUT') @endif
        <div class="mb-3"><label class="form-label">Nama kategori</label><input name="name" value="{{ old('name', $category->name) }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Awalan kode buku</label>
            <input name="code_prefix" value="{{ old('code_prefix', $category->code_prefix) }}" class="form-control text-uppercase" maxlength="5" placeholder="Otomatis dari nama, mis. AGM" @if($category->exists && $category->books()->exists()) readonly @endif>
            <div class="form-text">Kode buku dibuat otomatis, contoh <code>{{ old('code_prefix', $category->code_prefix) ?: 'AGM' }}-001</code>. Kosongkan untuk dibuat otomatis dari nama kategori.@if($category->exists && $category->books()->exists()) Awalan dikunci karena kategori ini sudah punya buku.@endif</div></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><input name="description" value="{{ old('description', $category->description) }}" class="form-control"></div>
        <button class="btn btn-primary">Simpan</button> <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Batal</a>
    </form>
</div></div></div></div>
@endsection
