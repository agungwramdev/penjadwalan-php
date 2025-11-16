@extends('layouts.app')

@section('title', 'Resource - Sistem Penjadwalan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2">Daftar Resource</h1>
    <a href="{{ route('resources.create') }}" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Resource
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($resources->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tipe</th>
                            <th>Kode</th>
                            <th>Departemen</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($resources as $resource)
                            <tr>
                                <td><strong>{{ $resource->name }}</strong></td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($resource->type) }}</span>
                                </td>
                                <td><code>{{ $resource->code }}</code></td>
                                <td>{{ $resource->department->name }}</td>
                                <td>{{ $resource->email ?? '-' }}</td>
                                <td>
                                    @if($resource->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('resources.show', $resource) }}" class="btn btn-sm btn-info" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('resources.edit', $resource) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('resources.destroy', $resource) }}" method="POST" style="display:inline-block;">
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
                <i class="bi bi-info-circle"></i> Belum ada resource yang dibuat. <a href="{{ route('resources.create') }}">Buat sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
