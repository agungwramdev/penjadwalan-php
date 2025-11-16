@extends('layouts.app')

@section('title', 'Detail Departemen - Sistem Penjadwalan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2">Detail Departemen</h1>
    <div>
        <a href="{{ route('departments.edit', $department) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('departments.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Informasi Departemen</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Nama</label>
                        <p class="lead">{{ $department->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Kode</label>
                        <p><code class="lead">{{ $department->code }}</code></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Organisasi</label>
                        <p>
                            <a href="{{ route('organizations.show', $department->organization) }}">
                                {{ $department->organization->name }}
                            </a>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Status</label>
                        <p>
                            @if($department->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Deskripsi</label>
                    <p>{{ $department->description ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Statistik</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <p class="text-muted mb-1">Resource</p>
                    <h3 class="mb-0">{{ $department->resources->count() }}</h3>
                </div>
                <div class="mb-3">
                    <p class="text-muted mb-1">Jadwal</p>
                    <h3 class="mb-0">{{ $department->schedules->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Tanggal</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-1">Dibuat</p>
                <p class="mb-3">{{ $department->created_at->format('d M Y H:i') }}</p>
                <p class="text-muted mb-1">Diperbarui</p>
                <p>{{ $department->updated_at->format('d M Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Resources Section -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Resource</h5>
                <a href="{{ route('resources.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus"></i> Tambah
                </a>
            </div>
            <div class="card-body">
                @if($department->resources->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Tipe</th>
                                    <th>Kode</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($department->resources as $resource)
                                    <tr>
                                        <td>{{ $resource->name }}</td>
                                        <td><span class="badge bg-secondary">{{ ucfirst($resource->type) }}</span></td>
                                        <td><code>{{ $resource->code }}</code></td>
                                        <td>
                                            @if($resource->is_active)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('resources.edit', $resource) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">Belum ada resource</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
