@extends('layouts.app')

@section('title', 'Prescriptions')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="glass-card p-4">
            <h5 class="fw-bold mb-4">Create Prescription</h5>
            <form action="/prescriptions" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Select Patient</label>
                    <select name="patient_id" class="form-select" required>
                        <option value="">-- Select Patient --</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->firstname }} {{ $patient->lastname }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Doctor</label>
                    <select name="doctor_id" class="form-select" required>
                        <option value="">-- Select Doctor --</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->name }} ({{ $doctor->specialization }})</option>
                        @endforeach
                    </select>
                </div>
                
                <hr>
                <h6 class="fw-bold">Medicines</h6>
                <div id="medicine-list">
                    <div class="row mb-3 g-2 bg-light p-2 rounded border">
                        <div class="col-12">
                            <input type="text" name="medicines[]" class="form-control form-control-sm" placeholder="Medicine Name" required>
                        </div>
                        <div class="col-4">
                            <input type="number" name="quantities[]" class="form-control form-control-sm" placeholder="Qty" min="1" required>
                        </div>
                        <div class="col-8">
                            <input type="text" name="instructions[]" class="form-control form-control-sm" placeholder="Dosage (e.g. 1x a day)">
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary mb-3" onclick="addMedicineRow()">+ Add Another Medicine</button>

                <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-paper-plane"></i> Send to Pharmacy</button>
            </form>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="glass-card p-4">
            <h5 class="fw-bold mb-4">Prescription History</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Items</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prescriptions as $p)
                        <tr>
                            <td>#{{ $p->id }}</td>
                            <td>{{ $p->patient->firstname }} {{ $p->patient->lastname }}</td>
                            <td>{{ $p->doctor->name }}</td>
                            <td>
                                <ul class="list-unstyled mb-0">
                                @foreach($p->items as $item)
                                    <li class="d-flex align-items-start gap-2 mb-1">
                                        @if($item->dispense_status === 'dispensed')
                                            <span class="badge bg-success mt-1" title="Dispensed"><i class="fa-solid fa-check"></i></span>
                                        @elseif($item->dispense_status === 'unavailable')
                                            <span class="badge bg-danger mt-1" title="Unavailable"><i class="fa-solid fa-xmark"></i></span>
                                        @else
                                            <span class="badge bg-secondary mt-1" title="Pending"><i class="fa-solid fa-clock"></i></span>
                                        @endif
                                        <div>
                                            <span>{{ $item->quantity }}x {{ $item->medicine_name }}</span>
                                            @if($item->instruction)<br><small class="text-muted">Sig: {{ $item->instruction }}</small>@endif
                                        </div>
                                    </li>
                                @endforeach
                                </ul>
                            </td>
                            <td>
                                @php
                                    $statusMap = [
                                        'Pending'             => 'warning',
                                        'Dispensed'           => 'success',
                                        'Partially Dispensed' => 'info',
                                        'Not Available'       => 'danger',
                                    ];
                                    $color = $statusMap[$p->status] ?? 'secondary';
                                @endphp
                                <span class="badge rounded-pill bg-{{ $color }} px-3 py-2">
                                    {{ $p->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No prescriptions found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function addMedicineRow() {
        const row = `
        <div class="row mb-3 g-2 bg-light p-2 rounded border mt-2">
            <div class="col-12">
                <input type="text" name="medicines[]" class="form-control form-control-sm" placeholder="Medicine Name" required>
            </div>
            <div class="col-4">
                <input type="number" name="quantities[]" class="form-control form-control-sm" placeholder="Qty" min="1" required>
            </div>
            <div class="col-8">
                <input type="text" name="instructions[]" class="form-control form-control-sm" placeholder="Dosage">
            </div>
        </div>
        `;
        document.getElementById('medicine-list').insertAdjacentHTML('beforeend', row);
    }
</script>
@endsection
