<?php

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('Level3: dashboard returns 200', function () {
    $this->get(route('dashboard'))->assertStatus(200);
});

test('Level3: dashboard shows total students count', function () {
    Student::factory(5)->create();

    $this->get(route('dashboard'))->assertSee('5');
});

test('Level3: dashboard shows attendance rate', function () {
    $student = Student::factory()->create();
    Attendance::create(['student_id' => $student->id, 'date' => today()->toDateString(), 'status' => 'present']);
    Attendance::create(['student_id' => $student->id, 'date' => today()->subDay()->toDateString(), 'status' => 'absent']);

    $this->get(route('dashboard'))->assertSee('50');
});

test('Level3: students can be filtered by class group', function () {
    Student::factory()->create(['name' => 'Alice', 'class_group' => '2A']);
    Student::factory()->create(['name' => 'Bob',   'class_group' => '2B']);

    $response = $this->get(route('students.index', ['class_group' => '2A']));
    $response->assertSee('Alice')->assertDontSee('Bob');
});

test('Level3: dashboard shows grade overview per subject', function () {
    $student = Student::factory()->create();
    $subject = Subject::create(['name' => 'Mathematics', 'code' => 'MATH101', 'teacher_name' => 'Mr. J']);
    Grade::create(['student_id' => $student->id, 'subject_id' => $subject->id, 'score' => 8.0, 'date' => today()->toDateString()]);

    $this->get(route('dashboard'))->assertSee('Mathematics');
});
