@extends('layouts.app')

@section('title', 'Detail Jadwal - Sistem Penjadwalan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2">Detail Jadwal</h1>
    <div>
        <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('schedules.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Informasi Jadwal</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Judul</label>
                        <p class="lead">{{ $schedule->title }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Status</label>
                        <p>
                            <span class="badge bg-{{ $schedule->status == 'scheduled' ? 'primary' : ($schedule->status == 'ongoing' ? 'warning' : ($schedule->status == 'completed' ? 'success' : 'danger')) }}">
                                {{ ucfirst($schedule->status) }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Organisasi</label>
                        <p>
                            <a href="{{ route('organizations.show', $schedule->organization) }}">
                                {{ $schedule->organization->name }}
                            </a>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Resource</label>
                        <p>
                            <a href="{{ route('resources.show', $schedule->resource) }}">
                                {{ $schedule->resource->name }}
                            </a>
                        </p>
                    </div>
                </div>

                @if($schedule->department)
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Departemen</label>
                            <p>
                                <a href="{{ route('departments.show', $schedule->department) }}">
                                    {{ $schedule->department->name }}
                                </a>
                            </p>
                        </div>
                    </div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Tanggal Mulai</label>
                        <p>{{ $schedule->start_time->format('d M Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Tanggal Selesai</label>
                        <p>{{ $schedule->end_time->format('d M Y H:i') }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Hari</label>
                        <p>{{ $schedule->day_of_week }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Durasi</label>
                        <p>{{ $schedule->duration_hours }} jam</p>
                    </div>
                </div>

                @if($schedule->location)
                    <div class="mb-3">
                        <label class="form-label text-muted">Lokasi</label>
                        <p>{{ $schedule->location }}</p>
                    </div>
                @endif

                @if($schedule->description)
                    <div class="mb-3">
                        <label class="form-label text-muted">Deskripsi</label>
                        <p>{{ $schedule->description }}</p>
                    </div>
                @endif

                @if($schedule->notes)
                    <div class="mb-3">
                        <label class="form-label text-muted">Catatan</label>
                        <p>{{ $schedule->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Tanggal</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-1">Dibuat</p>
                <p class="mb-3">{{ $schedule->created_at->format('d M Y H:i') }}</p>
                <p class="text-muted mb-1">Diperbarui</p>
                <p>{{ $schedule->updated_at->format('d M Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
