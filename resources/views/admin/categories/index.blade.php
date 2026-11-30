@extends('layouts.app')
@section('title', 'Kategori Buku')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Kategori Buku</h4>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Nama</th><th>Awalan Kode</th><th>Deskripsi</th><th>Jumlah Buku</th><th class="text-end">Aksi</th></tr></thead><tbody>
    @forelse($categories as $c)
        <tr><td>{{ $c->name }}</td><td><code>{{ $c->code_prefix }}</code></td><td>{{ $c->description ?? '-' }}</td><td>{{ $c->books_count }}</td>
            <td class="text-end">
                <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>
    @empty <tr><td colspan="5" class="text-center text-muted">Belum ada kategori.</td></tr> @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $categories->links() }}</div>
@endsection
