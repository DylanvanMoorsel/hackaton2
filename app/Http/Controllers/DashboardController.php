<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalStudents = Student::count();

        $avgGrade = Grade::avg('score') ?? 0;

        $totalAttendances = Attendance::count();
        $presentAttendances = Attendance::where('status', 'present')->count();
        $attendanceRate = $totalAttendances > 0
            ? round(($presentAttendances / $totalAttendances) * 100, 1)
            : 0;

        $failingStudents = Student::whereHas('grades', function ($q) {
            $q->select('student_id')
              ->groupBy('student_id')
              ->havingRaw('AVG(score) < 5.5');
        })->count();

        $subjectAverages = Subject::with('grades')
            ->get()
            ->map(fn($subject) => [
                'name' => $subject->name,
                'code' => $subject->code,
                'avg'  => round($subject->grades->avg('score') ?? 0, 2),
                'count' => $subject->grades->count(),
            ]);

        return view('dashboard', compact(
            'totalStudents',
            'avgGrade',
            'attendanceRate',
            'failingStudents',
            'subjectAverages'
        ));
    }
}
