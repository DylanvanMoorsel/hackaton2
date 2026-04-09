@extends('layouts.app')

@section('title', 'Record Attendance')

@section('content')
<h2 class="fw-bold mb-4">Record Attendance</h2>

{{-- Class group selector --}}
<form method="GET" action="{{ route('attendance.create') }}" class="row g-2 mb-4">
    <div class="col-auto">
        <select name="class_group" class="form-select" onchange="this.form.submit()">
            @foreach($classGroups as $group)
                <option value="{{ $group }}" {{ $selectedGroup === $group ? 'selected' : '' }}>{{ $group }}</option>
            @endforeach
        </select>
    </div>
</form>

<form method="POST" action="{{ route('attendance.store') }}">
    @csrf
    <input type="hidden" name="date" value="{{ $date }}">
    <input type="hidden" name="class_group" value="{{ $selectedGroup }}">

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Class {{ $selectedGroup }} — {{ \Carbon\Carbon::parse($date)->format('l, d F Y') }}</span>
        </div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student</th>
                        <th>Present</th>
                        <th>Late</th>
                        <th>Absent</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td class="fw-semibold align-middle">{{ $student->name }}</td>
                        @foreach(['present','late','absent'] as $status)
                        <td class="align-middle">
                            <div class="form-check">
                                <input class="form-check-input" type="radio"
                                       name="attendance[{{ $student->id }}][status]"
                                       value="{{ $status }}"
                                       {{ $status === 'present' ? 'checked' : '' }}
                                       required>
                            </div>
                        </td>
                        @endforeach
                        <td>
                            <input type="text" name="attendance[{{ $student->id }}][notes]"
                                   class="form-control form-control-sm" placeholder="optional">
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No students in this class group.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->count())
        <div class="card-footer bg-white">
            <button type="submit" class="btn btn-primary">Save Attendance</button>
        </div>
        @endif
    </div>
</form>
@endsection
