@extends('layouts.app')

@section('title', 'Detail Resource - Sistem Penjadwalan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2">Detail Resource</h1>
    <div>
        <a href="{{ route('resources.edit', $resource) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('resources.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Informasi Resource</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Nama</label>
                        <p class="lead">{{ $resource->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Tipe</label>
                        <p><span class="badge bg-info">{{ ucfirst($resource->type) }}</span></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Kode</label>
                        <p><code class="lead">{{ $resource->code }}</code></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Departemen</label>
                        <p>
                            <a href="{{ route('departments.show', $resource->department) }}">
                                {{ $resource->department->name }}
                            </a>
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Email</label>
                        <p>{{ $resource->email ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Telepon</label>
                        <p>{{ $resource->phone ?? '-' }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Maksimal Jam per Minggu</label>
                        <p>{{ $resource->max_hours_per_week }} jam</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Status</label>
                        <p>
                            @if($resource->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Deskripsi</label>
                    <p>{{ $resource->description ?? '-' }}</p>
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
                    <p class="text-muted mb-1">Total Jadwal</p>
                    <h3 class="mb-0">{{ $resource->schedules->count() }}</h3>
                </div>
                <div class="mb-3">
                    <p class="text-muted mb-1">Total Jam Terjadwal</p>
                    <h3 class="mb-0">{{ $resource->schedules->sum('duration_hours') }} jam</h3>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Tanggal</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-1">Dibuat</p>
                <p class="mb-3">{{ $resource->created_at->format('d M Y H:i') }}</p>
                <p class="text-muted mb-1">Diperbarui</p>
                <p>{{ $resource->updated_at->format('d M Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Schedules Section -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Jadwal Resource Ini</h5>
                <a href="{{ route('schedules.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus"></i> Tambah Jadwal
                </a>
            </div>
            <div class="card-body">
                @if($resource->schedules->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Durasi</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($resource->schedules as $schedule)
                                    <tr>
                                        <td>{{ $schedule->title }}</td>
                                        <td>{{ $schedule->start_time->format('d M Y H:i') }}</td>
                                        <td>{{ $schedule->duration_hours }} jam</td>
                                        <td>
                                            <span class="badge bg-{{ $schedule->status == 'scheduled' ? 'primary' : ($schedule->status == 'ongoing' ? 'warning' : ($schedule->status == 'completed' ? 'success' : 'danger')) }}">
                                                {{ ucfirst($schedule->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">Belum ada jadwal untuk resource ini</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
