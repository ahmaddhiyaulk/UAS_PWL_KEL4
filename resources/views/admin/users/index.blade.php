@extends('layouts.app')
@section('title', 'Manajemen User')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Manajemen User & Hak Akses</h4>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah User</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / email"></div>
    <div class="col-md-3"><select name="role" class="form-select"><option value="">Semua role</option>
        @foreach(\App\Models\User::ROLES as $k => $v)<option value="{{ $k }}" @selected(request('role') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-auto"><button class="btn btn-outline-primary">Cari</button></div>
</form>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Role (Hak Akses)</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @foreach($users as $u)
        <tr>
            <td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->phone ?? '-' }}</td>
            <td><span class="badge bg-{{ ['admin'=>'danger','kasir'=>'info','pembeli'=>'secondary'][$u->role] }}">{{ ucfirst($u->role) }}</span></td>
            <td>{!! $u->is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' !!}</td>
            <td class="text-end">
                <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                @if($u->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Hapus user ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody></table></div></div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
