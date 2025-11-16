@extends('layouts.app')

@section('title', 'Detail Organisasi - Sistem Penjadwalan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2">Detail Organisasi</h1>
    <div>
        <a href="{{ route('organizations.edit', $organization) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('organizations.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Informasi Organisasi</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Nama</label>
                        <p class="lead">{{ $organization->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Tipe</label>
                        <p><span class="badge bg-info">{{ ucfirst($organization->type) }}</span></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Email</label>
                        <p>{{ $organization->email ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Telepon</label>
                        <p>{{ $organization->phone ?? '-' }}</p>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Alamat</label>
                    <p>{{ $organization->address ?? '-' }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Deskripsi</label>
                    <p>{{ $organization->description ?? '-' }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Status</label>
                    <p>
                        @if($organization->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </p>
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
                    <p class="text-muted mb-1">Departemen</p>
                    <h3 class="mb-0">{{ $organization->departments->count() }}</h3>
                </div>
                <div class="mb-3">
                    <p class="text-muted mb-1">Jadwal</p>
                    <h3 class="mb-0">{{ $organization->schedules->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Tanggal</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-1">Dibuat</p>
                <p class="mb-3">{{ $organization->created_at->format('d M Y H:i') }}</p>
                <p class="text-muted mb-1">Diperbarui</p>
                <p>{{ $organization->updated_at->format('d M Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Departments Section -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Departemen</h5>
                <a href="{{ route('departments.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus"></i> Tambah
                </a>
            </div>
            <div class="card-body">
                @if($organization->departments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Kode</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($organization->departments as $dept)
                                    <tr>
                                        <td>{{ $dept->name }}</td>
                                        <td><code>{{ $dept->code }}</code></td>
                                        <td>
                                            @if($dept->is_active)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('departments.edit', $dept) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">Belum ada departemen</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
