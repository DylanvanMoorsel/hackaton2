@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Students</h2>
    <a href="{{ route('students.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Student
    </a>
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('students.index') }}" class="row g-2 mb-4">
    <div class="col-auto">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name or number…">
    </div>
    <div class="col-auto">
        <select name="class_group" class="form-select">
            <option value="">All classes</option>
            @foreach($classGroups as $group)
                <option value="{{ $group }}" {{ request('class_group') === $group ? 'selected' : '' }}>{{ $group }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Filter</button>
        <a href="{{ route('students.index') }}" class="btn btn-link">Reset</a>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Student Number</th>
                    <th>Email</th>
                    <th>Class</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td class="text-muted">{{ $loop->iteration }}</td>
                    <td><a href="{{ route('students.show', $student) }}" class="fw-semibold text-decoration-none">{{ $student->name }}</a></td>
                    <td>{{ $student->student_number }}</td>
                    <td>{{ $student->email }}</td>
                    <td><span class="badge bg-info text-dark">{{ $student->class_group }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-secondary me-1">Edit</a>
                        <form method="POST" action="{{ route('students.destroy', $student) }}" class="d-inline" onsubmit="return confirm('Delete this student?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No students found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
