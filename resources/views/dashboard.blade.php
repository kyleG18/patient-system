@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="glass-card p-4 d-flex align-items-center">
            <div class="fs-1 text-primary me-4"><i class="fa-solid fa-users"></i></div>
            <div>
                <h5 class="text-muted mb-1">Total Patients</h5>
                <h2 class="mb-0 fw-bold">{{ $patientCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 d-flex align-items-center">
            <div class="fs-1 text-info me-4"><i class="fa-solid fa-user-doctor"></i></div>
            <div>
                <h5 class="text-muted mb-1">Total Doctors</h5>
                <h2 class="mb-0 fw-bold">{{ $doctorCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 d-flex align-items-center">
            <div class="fs-1 text-success me-4"><i class="fa-solid fa-file-prescription"></i></div>
            <div>
                <h5 class="text-muted mb-1">Prescriptions</h5>
                <h2 class="mb-0 fw-bold">{{ $prescriptionCount }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="glass-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold">Recent Prescriptions</h5>
        <a href="/prescriptions" class="btn btn-sm btn-primary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentPrescriptions as $p)
                <tr>
                    <td>#{{ $p->id }}</td>
                    <td>{{ $p->patient->firstname }} {{ $p->patient->lastname }}</td>
                    <td>{{ $p->doctor->name }}</td>
                    <td>
                        <span class="badge rounded-pill badge-{{ strtolower($p->status) }}">
                            {{ $p->status }}
                        </span>
                    </td>
                    <td>{{ $p->created_at->format('M d, Y') }}</td>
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
@endsection
