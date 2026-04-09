<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 5 fixed subjects
        $subjects = collect([
            ['name' => 'Mathematics',  'code' => 'MATH101', 'teacher_name' => 'Mr. Johnson'],
            ['name' => 'English',      'code' => 'ENG101',  'teacher_name' => 'Ms. Williams'],
            ['name' => 'Physics',      'code' => 'PHY101',  'teacher_name' => 'Dr. Brown'],
            ['name' => 'History',      'code' => 'HIS101',  'teacher_name' => 'Mrs. Davis'],
            ['name' => 'Biology',      'code' => 'BIO101',  'teacher_name' => 'Mr. Miller'],
        ])->map(fn($data) => Subject::create($data));

        // 20 students spread across class groups
        $students = Student::factory(20)->create();

        // Random grades: each student gets 1-3 grades per subject
        foreach ($students as $student) {
            foreach ($subjects as $subject) {
                $count = rand(1, 3);
                for ($i = 0; $i < $count; $i++) {
                    Grade::create([
                        'student_id' => $student->id,
                        'subject_id' => $subject->id,
                        'score'      => round(rand(10, 100) / 10, 1),
                        'date'       => now()->subDays(rand(0, 180))->toDateString(),
                        'notes'      => null,
                    ]);
                }
            }
        }

        // Attendance: last 30 school days
        foreach ($students as $student) {
            for ($day = 0; $day < 30; $day++) {
                $date = now()->subDays($day)->toDateString();
                $status = fake()->randomElement(['present', 'present', 'present', 'late', 'absent']);
                Attendance::create([
                    'student_id' => $student->id,
                    'date'       => $date,
                    'status'     => $status,
                    'notes'      => null,
                ]);
            }
        }
    }
}
