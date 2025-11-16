@extends('layouts.app')

@section('title', 'Jadwal Generator')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2">Jadwal Generator</h1>
            <p class="text-muted">Buat dan kelola pembuat jadwal otomatis</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('schedule-generators.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Buat Generator Baru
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

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Organisasi</th>
                        <th>Periode</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($generators as $generator)
                        <tr>
                            <td>
                                <strong>{{ $generator->name }}</strong>
                                @if($generator->description)
                                    <br><small class="text-muted">{{ $generator->description }}</small>
                                @endif
                            </td>
                            <td>{{ $generator->organization->name }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($generator->start_date)->format('d M Y') }} -
                                {{ \Carbon\Carbon::parse($generator->end_date)->format('d M Y') }}
                            </td>
                            <td>
                                {{ date('H:i', strtotime($generator->start_time)) }} -
                                {{ date('H:i', strtotime($generator->end_time)) }}
                            </td>
                            <td>
                                @if($generator->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('schedule-generators.show', $generator) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('schedule-generators.edit', $generator) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('schedule-generators.destroy', $generator) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-inbox"></i> Belum ada jadwal generator
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($generators->hasPages())
        <nav aria-label="Page navigation" class="mt-4">
            {{ $generators->links() }}
        </nav>
    @endif
</div>
@endsection
