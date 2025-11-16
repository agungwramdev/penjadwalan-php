@extends('layouts.app')

@section('title', 'Organisasi - Sistem Penjadwalan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2">Daftar Organisasi</h1>
    <a href="{{ route('organizations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Organisasi
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($organizations->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tipe</th>
                            <th>Email</th>
                            <th>Kontak</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($organizations as $organization)
                            <tr>
                                <td>
                                    <strong>{{ $organization->name }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($organization->type) }}</span>
                                </td>
                                <td>{{ $organization->email ?? '-' }}</td>
                                <td>{{ $organization->phone ?? '-' }}</td>
                                <td>
                                    @if($organization->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('organizations.show', $organization) }}" class="btn btn-sm btn-info" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('organizations.edit', $organization) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('organizations.destroy', $organization) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info mb-0">
                <i class="bi bi-info-circle"></i> Belum ada organisasi yang dibuat. <a href="{{ route('organizations.create') }}">Buat sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
