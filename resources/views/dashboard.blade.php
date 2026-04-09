@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2 class="mb-4 fw-bold">Dashboard</h2>

<div class="row g-4 mb-5">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card shadow-sm text-white" style="background:#3b82f6;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Total Students</p>
                        <h3 class="fw-bold mb-0">{{ $totalStudents }}</h3>
                    </div>
                    <i class="bi bi-people-fill fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card shadow-sm text-white" style="background:#10b981;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Average Grade</p>
                        <h3 class="fw-bold mb-0">{{ number_format($avgGrade, 1) }}</h3>
                    </div>
                    <i class="bi bi-graph-up fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card shadow-sm text-white" style="background:#f59e0b;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Attendance Rate</p>
                        <h3 class="fw-bold mb-0">{{ $attendanceRate }}%</h3>
                    </div>
                    <i class="bi bi-calendar-check fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card shadow-sm text-white" style="background:#ef4444;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Failing Students</p>
                        <h3 class="fw-bold mb-0">{{ $failingStudents }}</h3>
                    </div>
                    <i class="bi bi-exclamation-triangle-fill fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header fw-semibold bg-white">Grade Overview per Subject</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Subject</th>
                    <th>Code</th>
                    <th>Average Grade</th>
                    <th>Grades Recorded</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjectAverages as $subject)
                <tr>
                    <td>{{ $subject['name'] }}</td>
                    <td><span class="badge bg-secondary">{{ $subject['code'] }}</span></td>
                    <td>
                        <span class="fw-semibold {{ $subject['avg'] < 5.5 ? 'text-danger' : 'text-success' }}">
                            {{ $subject['avg'] > 0 ? number_format($subject['avg'], 1) : '—' }}
                        </span>
                    </td>
                    <td>{{ $subject['count'] }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-muted text-center py-3">No subjects yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
