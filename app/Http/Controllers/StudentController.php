<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::query();

        if ($request->filled('class_group')) {
            $query->where('class_group', $request->class_group);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('student_number', 'like', "%{$search}%");
            });
        }

        $students = $query->orderBy('name')->get();
        $classGroups = Student::select('class_group')->distinct()->orderBy('class_group')->pluck('class_group');

        return view('students.index', compact('students', 'classGroups'));
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:students,email',
            'student_number' => 'required|string|unique:students,student_number',
            'class_group'    => 'required|string|max:50',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function show(Student $student): View
    {
        $grades = $student->grades()->with('subject')->orderByDesc('date')->get();
        $attendances = $student->attendances()->orderByDesc('date')->get();

        // Attendance calendar for current month
        $year = now()->year;
        $month = now()->month;
        $daysInMonth = now()->daysInMonth;
        $attendanceByDay = $attendances
            ->filter(fn($a) => $a->date->year === $year && $a->date->month === $month)
            ->keyBy(fn($a) => $a->date->day);

        return view('students.show', compact('student', 'grades', 'attendances', 'attendanceByDay', 'daysInMonth', 'month', 'year'));
    }

    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:students,email,' . $student->id,
            'student_number' => 'required|string|unique:students,student_number,' . $student->id,
            'class_group'    => 'required|string|max:50',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted.');
    }
}
