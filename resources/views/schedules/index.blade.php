@extends('layouts.app')

@section('title', 'Jadwal - Sistem Penjadwalan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2">Daftar Jadwal</h1>
    <a href="{{ route('schedules.create') }}" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Jadwal
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($schedules->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Resource</th>
                            <th>Organisasi</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($schedules as $schedule)
                            <tr>
                                <td><strong>{{ $schedule->title }}</strong></td>
                                <td>{{ $schedule->resource->name }}</td>
                                <td>{{ $schedule->organization->name }}</td>
                                <td>{{ $schedule->start_time->format('d M Y H:i') }}</td>
                                <td>{{ $schedule->end_time->format('d M Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-{{ $schedule->status == 'scheduled' ? 'primary' : ($schedule->status == 'ongoing' ? 'warning' : ($schedule->status == 'completed' ? 'success' : 'danger')) }}">
                                        {{ ucfirst($schedule->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('schedules.show', $schedule) }}" class="btn btn-sm btn-info" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('schedules.destroy', $schedule) }}" method="POST" style="display:inline-block;">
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
                <i class="bi bi-info-circle"></i> Belum ada jadwal yang dibuat. <a href="{{ route('schedules.create') }}">Buat sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
