@extends('layouts.app')

@section('title', $student->name)

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h2 class="fw-bold mb-1">{{ $student->name }}</h2>
        <span class="badge bg-info text-dark me-2">{{ $student->class_group }}</span>
        <span class="text-muted">{{ $student->student_number }}</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('students.edit', $student) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
</div>

<div class="row g-4">
    {{-- Grades --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Grades</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>Subject</th><th>Score</th><th>Date</th><th>Notes</th></tr>
                    </thead>
                    <tbody>
                        @forelse($grades as $grade)
                        <tr>
                            <td>{{ $grade->subject->name }}</td>
                            <td><span class="fw-semibold {{ $grade->score < 5.5 ? 'text-danger' : 'text-success' }}">{{ number_format($grade->score, 1) }}</span></td>
                            <td>{{ $grade->date->format('d M Y') }}</td>
                            <td class="text-muted small">{{ $grade->notes ?? '—' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No grades recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Attendance calendar --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                Attendance — {{ \Carbon\Carbon::create($year, $month)->format('F Y') }}
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-1">
                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php $a = $attendanceByDay->get($day); @endphp
                        <div class="text-center" style="width:36px;">
                            <div class="small text-muted">{{ $day }}</div>
                            <div class="rounded d-flex align-items-center justify-content-center fw-bold"
                                 style="height:32px; font-size:0.7rem;
                                 background: {{ $a ? ($a->status === 'present' ? '#d1fae5' : ($a->status === 'late' ? '#fef3c7' : '#fee2e2')) : '#f1f5f9' }};
                                 color: {{ $a ? ($a->status === 'present' ? '#065f46' : ($a->status === 'late' ? '#92400e' : '#991b1b')) : '#94a3b8' }};">
                                {{ $a ? strtoupper(substr($a->status, 0, 1)) : '·' }}
                            </div>
                        </div>
                    @endfor
                </div>
                <div class="mt-3 d-flex gap-3 small text-muted">
                    <span><span class="badge" style="background:#d1fae5;color:#065f46;">P</span> Present</span>
                    <span><span class="badge" style="background:#fef3c7;color:#92400e;">L</span> Late</span>
                    <span><span class="badge" style="background:#fee2e2;color:#991b1b;">A</span> Absent</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Attendance history --}}
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Attendance History</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>Date</th><th>Status</th><th>Notes</th></tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $att)
                        <tr>
                            <td>{{ $att->date->format('d M Y') }}</td>
                            <td>
                                @if($att->status === 'present')
                                    <span class="badge bg-success">Present</span>
                                @elseif($att->status === 'late')
                                    <span class="badge bg-warning text-dark">Late</span>
                                @else
                                    <span class="badge bg-danger">Absent</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $att->notes ?? '—' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No attendance records.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
