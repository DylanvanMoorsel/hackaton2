<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function create(Request $request): View
    {
        $classGroups = Student::select('class_group')->distinct()->orderBy('class_group')->pluck('class_group');
        $selectedGroup = $request->get('class_group', $classGroups->first());
        $students = Student::where('class_group', $selectedGroup)->orderBy('name')->get();
        $date = today()->toDateString();

        return view('attendance.create', compact('students', 'classGroups', 'selectedGroup', 'date'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'date'               => 'required|date',
            'class_group'        => 'required|string',
            'attendance'         => 'required|array',
            'attendance.*.status'=> 'required|in:present,absent,late',
        ]);

        $date = $request->date;

        foreach ($request->attendance as $studentId => $data) {
            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'date' => $date],
                [
                    'status' => $data['status'],
                    'notes'  => $data['notes'] ?? null,
                ]
            );
        }

        return redirect()->route('attendance.create', ['class_group' => $request->class_group])
            ->with('success', 'Attendance saved for ' . $date . '.');
    }
}
