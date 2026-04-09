<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function create(): View
    {
        $students = Student::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        return view('grades.create', compact('students', 'subjects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'score'      => 'required|numeric|min:1.0|max:10.0',
            'date'       => 'required|date',
            'notes'      => 'nullable|string|max:500',
        ]);

        Grade::create($validated);

        return redirect()->route('grades.create')->with('success', 'Grade recorded successfully.');
    }
}
