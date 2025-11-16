@extends('layouts.app')

@section('title', 'Konfigurasi Template Jadwal')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="h2">Konfigurasi Template Jadwal</h1>
            <p class="text-muted">{{ $scheduleGenerator->name }} - Periode: {{ $scheduleGenerator->start_date->format('d M Y') }} s/d {{ $scheduleGenerator->end_date->format('d M Y') }}</p>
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

    <form action="{{ route('schedule-generators.templates.save', $scheduleGenerator) }}" method="POST">
        @csrf

        <div class="alert alert-info mb-4">
            <i class="bi bi-info-circle"></i>
            <strong>Informasi:</strong> Template ini akan diulang setiap minggu selama periode jadwal. Pastikan seluruh jam kerja ({{ $scheduleGenerator->start_time }} - {{ $scheduleGenerator->end_time }}) tercakup.
        </div>

        <div id="days-container">
            @foreach($dayNames as $dayIndex => $dayName)
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">{{ $dayName }}</h5>
                    </div>
                    <div class="card-body">
                        <div id="slots-{{ $dayName }}" class="day-slots">
                            @php
                                $dayTemplates = $existingTemplates->get($dayName, []);
                            @endphp
                            @forelse($dayTemplates as $slot)
                                <div class="slot-row mb-3" data-day="{{ $dayName }}">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="form-label">Resource/Guru</label>
                                            <select class="form-select" name="templates[{{ $loop->parent->loopIndex }}_{{ $loop->index }}][resource_id]" required>
                                                <option value="">-- Pilih Resource --</option>
                                                @foreach($resources as $resource)
                                                    <option value="{{ $resource->id }}" {{ $slot->resource_id == $resource->id ? 'selected' : '' }}>
                                                        {{ $resource->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Jam Mulai</label>
                                            <input type="time" class="form-control" name="templates[{{ $loop->parent->loopIndex }}_{{ $loop->index }}][start_time]" value="{{ $slot->start_time }}" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Jam Selesai</label>
                                            <input type="time" class="form-control" name="templates[{{ $loop->parent->loopIndex }}_{{ $loop->index }}][end_time]" value="{{ $slot->end_time }}" required>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeSlot(this)">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </div>
                                        <input type="hidden" name="templates[{{ $loop->parent->loopIndex }}_{{ $loop->index }}][day_of_week]" value="{{ $dayName }}">
                                    </div>
                                </div>
                            @empty
                                <!-- No slots for this day yet -->
                            @endforelse
                        </div>

                        <button type="button" class="btn btn-sm btn-success" onclick="addSlot('{{ $dayName }}')">
                            <i class="bi bi-plus"></i> Tambah Slot
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Simpan Template
            </button>
            <a href="{{ route('schedule-generators.show', $scheduleGenerator) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>

<script>
let slotCounter = {};

// Initialize slot counter for each day
@foreach($dayNames as $dayName)
    slotCounter['{{ $dayName }}'] = document.querySelectorAll('#slots-{{ $dayName }} .slot-row').length;
@endforeach

function addSlot(dayName) {
    const container = document.getElementById(`slots-${dayName}`);
    const slotIndex = slotCounter[dayName] || 0;
    const dayIndex = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'].indexOf(dayName);

    const slotHtml = `
        <div class="slot-row mb-3" data-day="${dayName}">
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Resource/Guru</label>
                    <select class="form-select" name="templates[${dayIndex}_${slotIndex}][resource_id]" required>
                        <option value="">-- Pilih Resource --</option>
                        @foreach($resources as $resource)
                            <option value="{{ $resource->id }}">{{ $resource->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" class="form-control" name="templates[${dayIndex}_${slotIndex}][start_time]" value="{{ $scheduleGenerator->start_time }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" class="form-control" name="templates[${dayIndex}_${slotIndex}][end_time]" value="{{ $scheduleGenerator->end_time }}" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeSlot(this)">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </div>
                <input type="hidden" name="templates[${dayIndex}_${slotIndex}][day_of_week]" value="${dayName}">
            </div>
        </div>
    `;

    const div = document.createElement('div');
    div.innerHTML = slotHtml;
    container.appendChild(div.firstElementChild);

    slotCounter[dayName]++;
}

function removeSlot(button) {
    button.closest('.slot-row').remove();
}

// Optional: Add validation for time ranges
document.querySelector('form').addEventListener('submit', function(e) {
    // Could add validation here if needed
    console.log('Form submitted with template configuration');
});
</script>

<style>
.slot-row {
    padding: 15px;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 4px;
}

.card-header {
    border-bottom: 2px solid #e9ecef;
}

.form-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 0.5rem;
}
</style>
@endsection
