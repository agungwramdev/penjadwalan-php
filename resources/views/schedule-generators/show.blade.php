@extends('layouts.app')

@section('title', $scheduleGenerator->name)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2">{{ $scheduleGenerator->name }}</h1>
            @if($scheduleGenerator->description)
                <p class="text-muted">{{ $scheduleGenerator->description }}</p>
            @endif
        </div>
        <div class="col-md-4 text-end">
            @if($scheduleGenerator->schedule_mode == 'fixed')
                <a href="{{ route('schedule-generators.templates.edit', $scheduleGenerator) }}" class="btn btn-info">
                    <i class="bi bi-calendar-week"></i> Konfigurasi Template
                </a>
            @endif
            <form action="{{ route('schedule-generators.generate', $scheduleGenerator) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-success" onclick="return confirm('Generate jadwal sekarang?')">
                    <i class="bi bi-play-circle"></i> Generate Jadwal
                </button>
            </form>
            <form action="{{ route('schedule-generators.delete-schedules', $scheduleGenerator) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus semua jadwal yang sudah di-generate? Tindakan ini tidak dapat dibatalkan.')">
                    <i class="bi bi-trash"></i> Hapus Jadwal
                </button>
            </form>
            <a href="{{ route('schedule-generators.edit', $scheduleGenerator) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('schedule-generators.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted">Organisasi</label>
                        <p><strong>{{ $scheduleGenerator->organization->name }}</strong></p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted">Periode</label>
                        <p>
                            <strong>
                                {{ \Carbon\Carbon::parse($scheduleGenerator->start_date)->format('d M Y') }} -
                                {{ \Carbon\Carbon::parse($scheduleGenerator->end_date)->format('d M Y') }}
                            </strong>
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted">Jam Kerja</label>
                        <p>
                            <strong>
                                {{ date('H:i', strtotime($scheduleGenerator->start_time)) }} -
                                {{ date('H:i', strtotime($scheduleGenerator->end_time)) }}
                            </strong>
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted">Jam Istirahat</label>
                        <p>
                            <strong>
                                {{ date('H:i', strtotime($scheduleGenerator->break_start_time ?? '12:00')) }} -
                                {{ date('H:i', strtotime($scheduleGenerator->break_end_time ?? '13:00')) }}
                            </strong>
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted">Status</label>
                        <p>
                            @if($scheduleGenerator->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-clock"></i> Resource yang Di-assign</h5>
                </div>
                <div class="card-body">
                    @php
                        // assigned_resources sudah di-cast sebagai array di model
                        $assignedResources = $scheduleGenerator->assigned_resources;
                        if (is_string($assignedResources)) {
                            $assignedResources = json_decode($assignedResources, true);
                        }
                    @endphp

                    @if(!empty($assignedResources))
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama</th>
                                        <th>Jam/Minggu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($assignedResources as $assigned)
                                        @php
                                            $resource = App\Models\Resource::find($assigned['resource_id']);
                                        @endphp
                                        @if($resource)
                                            <tr>
                                                <td>
                                                    <strong>{{ $resource->name }}</strong><br>
                                                    <small class="text-muted">{{ $resource->type }}</small>
                                                </td>
                                                <td>
                                                    <strong>{{ $assigned['assignment_hours_per_week'] ?? $assigned['assignment_hours_per_day'] ?? 'N/A' }}</strong> jam
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Tidak ada resource yang di-assign</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Jadwal yang Dihasilkan</h5>
        </div>
        <div class="card-body">
            @php
                $generatedSchedules = \App\Models\Schedule::where('description', 'like', "%Auto-generated dari {$scheduleGenerator->name}%")->get();
            @endphp

            @if($generatedSchedules->count() > 0)
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Total <strong>{{ $generatedSchedules->count() }}</strong> jadwal telah dibuat dari generator ini.
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal & Waktu</th>
                                <th>Resource</th>
                                <th>Durasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($generatedSchedules as $schedule)
                                <tr>
                                    <td>
                                        <strong>{{ $schedule->start_time->format('d M Y') }}</strong><br>
                                        <small>{{ $schedule->start_time->format('H:i') }} - {{ $schedule->end_time->format('H:i') }}</small>
                                    </td>
                                    <td>{{ $schedule->resource->name }}</td>
                                    <td>{{ $schedule->duration_hours }} jam</td>
                                    <td>
                                        <span class="badge bg-info">{{ $schedule->status }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('schedules.show', $schedule) }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-circle"></i> Belum ada jadwal yang dihasilkan. Klik tombol <strong>Generate Jadwal</strong> untuk membuat jadwal.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
