@extends('layouts.app')

@section('title', 'Buat Jadwal Generator')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2">Buat Jadwal Generator Baru</h1>
            <p class="text-muted">Setup otomatis generate jadwal untuk grup/kelas</p>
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

    <form action="{{ route('schedule-generators.store') }}" method="POST">
        @csrf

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
                            <option value="{{ $org->id }}" {{ old('organization_id') == $org->id ? 'selected' : '' }}>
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
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Misal: Kelas 1A" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <input type="text" class="form-control" id="description" name="description" placeholder="Optional" value="{{ old('description') }}">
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
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="end_date" class="form-label">Tanggal Akhir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date') }}" required>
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
                            <input type="time" class="form-control @error('start_time') is-invalid @enderror" id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                            @error('start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="end_time" class="form-label">Jam Akhir <span class="text-danger">*</span></label>
                            <input type="time" class="form-control @error('end_time') is-invalid @enderror" id="end_time" name="end_time" value="{{ old('end_time') }}" required>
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
                            <input type="time" class="form-control @error('break_start_time') is-invalid @enderror" id="break_start_time" name="break_start_time" value="{{ old('break_start_time', '12:00') }}">
                            @error('break_start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Default: 12:00</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="break_end_time" class="form-label">Jam Akhir Istirahat</label>
                            <input type="time" class="form-control @error('break_end_time') is-invalid @enderror" id="break_end_time" name="break_end_time" value="{{ old('break_end_time', '13:00') }}">
                            @error('break_end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Default: 13:00</small>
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
                        <input class="form-check-input" type="radio" name="schedule_mode" id="mode_fixed" value="fixed" {{ old('schedule_mode', 'fixed') == 'fixed' ? 'checked' : '' }} onchange="toggleModeUI()">
                        <label class="form-check-label" for="mode_fixed">
                            <strong>✓ Diulang Per Minggu (Template)</strong>
                            <small class="text-muted d-block">Jadwal sama setiap minggu. Konfigurasi sekali, pakai terus sesuai periode.</small>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="schedule_mode" id="mode_random" value="random" {{ old('schedule_mode') == 'random' ? 'checked' : '' }} onchange="toggleModeUI()">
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
                    <!-- Resource rows akan ditambah di sini -->
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Simpan Generator
            </button>
            <a href="{{ route('schedule-generators.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>

<script>
let resourceIndex = 0;
let resourcesCache = {};

function loadResources() {
    const orgId = document.getElementById('organization_id').value;

    if (!orgId) {
        document.getElementById('resources-container').innerHTML = '';
        resourcesCache = {};
        return;
    }

    fetch(`/organizations/${orgId}/resources`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (Array.isArray(data)) {
                resourcesCache = data;
                console.log('Resources loaded:', resourcesCache);
                // Clear dan tambah row pertama jika kosong
                const container = document.getElementById('resources-container');
                if (container.children.length === 0) {
                    addResourceRow();
                }
            } else {
                console.error('Invalid data format:', data);
                resourcesCache = [];
            }
        })
        .catch(error => {
            console.error('Error loading resources:', error);
            resourcesCache = [];
        });
}

function addResourceRow() {
    const container = document.getElementById('resources-container');
    const row = document.createElement('div');
    row.className = 'row mb-3 resource-row';
    row.id = `resource-row-${resourceIndex}`;

    let optionsHtml = '<option value="">-- Pilih Resource --</option>';

    // Check if resourcesCache is an array and has items
    if (Array.isArray(resourcesCache) && resourcesCache.length > 0) {
        resourcesCache.forEach(resource => {
            optionsHtml += `<option value="${resource.id}">${resource.name} (${resource.type})</option>`;
        });
    } else if (!Array.isArray(resourcesCache)) {
        optionsHtml += '<option value="">Loading resources...</option>';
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

// Initial load
document.addEventListener('DOMContentLoaded', function() {
    const orgId = document.getElementById('organization_id').value;
    if (orgId) {
        // Tunggu sebentar untuk memastikan loadResources selesai
        loadResources();
    } else {
        // Tambah row kosong jika belum pilih organisasi
        setTimeout(() => {
            addResourceRow();
        }, 100);
    }

    // Setup organization change handler
    document.getElementById('organization_id').addEventListener('change', function() {
        // Clear container
        document.getElementById('resources-container').innerHTML = '';
        loadResources();
    });

    // Initialize mode UI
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
