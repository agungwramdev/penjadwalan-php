@extends('layouts.app')

@section('title', 'Edit Jadwal Generator')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2">Edit Jadwal Generator</h1>
            <p class="text-muted">{{ $scheduleGenerator->name }}</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Validasi Gagal:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('schedule-generators.update', $scheduleGenerator) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Dasar</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="organization_id" class="form-label">Organisasi <span class="text-danger">*</span></label>
                    <select class="form-select @error('organization_id') is-invalid @enderror" id="organization_id" name="organization_id" required onchange="loadResources()">
                        <option value="">-- Pilih Organisasi --</option>
                        @foreach($organizations as $org)
                            <option value="{{ $org->id }}" {{ $scheduleGenerator->organization_id == $org->id ? 'selected' : '' }}>
                                {{ $org->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('organization_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Generator <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ $scheduleGenerator->name }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <input type="text" class="form-control" id="description" name="description" value="{{ $scheduleGenerator->description }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-calendar"></i> Periode & Waktu</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="start_date" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ $scheduleGenerator->start_date->format('Y-m-d') }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="end_date" class="form-label">Tanggal Akhir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ $scheduleGenerator->end_date->format('Y-m-d') }}" required>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="start_time" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" class="form-control @error('start_time') is-invalid @enderror" id="start_time" name="start_time" value="{{ $scheduleGenerator->start_time }}" required>
                            @error('start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="end_time" class="form-label">Jam Akhir <span class="text-danger">*</span></label>
                            <input type="time" class="form-control @error('end_time') is-invalid @enderror" id="end_time" name="end_time" value="{{ $scheduleGenerator->end_time }}" required>
                            @error('end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="break_start_time" class="form-label">Jam Mulai Istirahat</label>
                            <input type="time" class="form-control @error('break_start_time') is-invalid @enderror" id="break_start_time" name="break_start_time" value="{{ $scheduleGenerator->break_start_time ?? '12:00' }}">
                            @error('break_start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="break_end_time" class="form-label">Jam Akhir Istirahat</label>
                            <input type="time" class="form-control @error('break_end_time') is-invalid @enderror" id="break_end_time" name="break_end_time" value="{{ $scheduleGenerator->break_end_time ?? '13:00' }}">
                            @error('break_end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-gear"></i> Mode Penjadwalan</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Pilih Mode Jadwal <span class="text-danger">*</span></label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="schedule_mode" id="mode_fixed" value="fixed" {{ $scheduleGenerator->schedule_mode == 'fixed' ? 'checked' : '' }} onchange="toggleModeUI()">
                        <label class="form-check-label" for="mode_fixed">
                            <strong>✓ Diulang Per Minggu (Template)</strong>
                            <small class="text-muted d-block">Jadwal sama setiap minggu. Konfigurasi sekali, pakai terus sesuai periode.</small>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="schedule_mode" id="mode_random" value="random" {{ $scheduleGenerator->schedule_mode == 'random' ? 'checked' : '' }} onchange="toggleModeUI()">
                        <label class="form-check-label" for="mode_random">
                            <strong>~ Acak Setiap Hari</strong>
                            <small class="text-muted d-block">Sistem otomatis acak jadwal setiap hari, lebih fleksibel tapi kurang terstruktur.</small>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-people"></i> Resource/Guru/Dosen/Karyawan (Jam/Minggu)</h5>
                <button type="button" class="btn btn-sm btn-success" onclick="addResourceRow()">
                    <i class="bi bi-plus"></i> Tambah
                </button>
            </div>
            <div class="card-body">
                <div id="resources-container">
                    @php
                        // assigned_resources sudah di-cast sebagai array di model
                        $assignedResources = $scheduleGenerator->assigned_resources;
                        if (is_string($assignedResources)) {
                            $assignedResources = json_decode($assignedResources, true);
                        }
                    @endphp
                    @forelse($assignedResources as $index => $assigned)
                        <div class="row mb-3 resource-row" id="resource-row-{{ $index }}">
                            <div class="col-md-6">
                                <select class="form-select" name="resource_ids[]" required>
                                    <option value="">-- Pilih Resource --</option>
                                    @php
                                        $resources = \App\Models\Resource::whereHas('department', function ($query) use ($scheduleGenerator) {
                                            $query->where('organization_id', $scheduleGenerator->organization_id);
                                        })->get();
                                    @endphp
                                    @foreach($resources as $resource)
                                        <option value="{{ $resource->id }}" {{ $assigned['resource_id'] == $resource->id ? 'selected' : '' }}>
                                            {{ $resource->name }} ({{ $resource->type }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="number" class="form-control" name="hours_per_week[]" step="0.5" min="0.5" max="40" value="{{ $assigned['assignment_hours_per_week'] ?? $assigned['assignment_hours_per_day'] ?? 5 }}" required>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeResourceRow({{ $index }})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <!-- No resources yet -->
                    @endforelse
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Update Generator
            </button>
            <a href="{{ route('schedule-generators.show', $scheduleGenerator) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>

<script>
@php
    $assignedResourcesArray = $scheduleGenerator->assigned_resources;
    if (is_string($assignedResourcesArray)) {
        $assignedResourcesArray = json_decode($assignedResourcesArray, true);
    }
    $resourceCount = is_array($assignedResourcesArray) ? count($assignedResourcesArray) : 0;
@endphp
let resourceIndex = {{ $resourceCount }};
let resourcesCache = {};

function loadResources() {
    const orgId = document.getElementById('organization_id').value;

    if (!orgId) {
        return;
    }

    fetch(`/organizations/${orgId}/resources`)
        .then(response => response.json())
        .then(data => {
            resourcesCache = data;
        })
        .catch(error => console.error('Error:', error));
}

function addResourceRow() {
    const container = document.getElementById('resources-container');
    const row = document.createElement('div');
    row.className = 'row mb-3 resource-row';
    row.id = `resource-row-${resourceIndex}`;

    let optionsHtml = '<option value="">-- Pilih Resource --</option>';
    if (resourcesCache.length > 0) {
        resourcesCache.forEach(resource => {
            optionsHtml += `<option value="${resource.id}">${resource.name} (${resource.type})</option>`;
        });
    }

    row.innerHTML = `
        <div class="col-md-6">
            <select class="form-select" name="resource_ids[]" required>
                ${optionsHtml}
            </select>
        </div>
        <div class="col-md-4">
            <input type="number" class="form-control" name="hours_per_week[]" step="0.5" min="0.5" max="40" placeholder="Jam/minggu" value="5" required>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeResourceRow(${resourceIndex})">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    `;

    container.appendChild(row);
    resourceIndex++;
}

function removeResourceRow(index) {
    const row = document.getElementById(`resource-row-${index}`);
    if (row) {
        row.remove();
    }
    // Validasi: minimal ada 1 resource
    const container = document.getElementById('resources-container');
    if (container.children.length === 0) {
        addResourceRow();
    }
}

function toggleModeUI() {
    const mode = document.querySelector('input[name="schedule_mode"]:checked').value;
    // Placeholder untuk future: hide/show template configuration UI based on mode
    console.log('Schedule mode changed to:', mode);
}

document.addEventListener('DOMContentLoaded', function() {
    loadResources();
    toggleModeUI();
});
</script>

<style>
.form-label {
    font-weight: 600;
    color: #333;
}

.card-header {
    border-bottom: 2px solid #e9ecef;
}
</style>
@endsection
