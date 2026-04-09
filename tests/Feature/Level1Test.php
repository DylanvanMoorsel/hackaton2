<?php

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('Level1: students table exists with correct columns', function () {
    expect(\Schema::hasTable('students'))->toBeTrue();
    expect(\Schema::hasColumns('students', ['id', 'name', 'email', 'student_number', 'class_group', 'created_at']))->toBeTrue();
});

test('Level1: subjects table exists with correct columns', function () {
    expect(\Schema::hasTable('subjects'))->toBeTrue();
    expect(\Schema::hasColumns('subjects', ['id', 'name', 'code', 'teacher_name']))->toBeTrue();
});

test('Level1: grades table exists with correct columns', function () {
    expect(\Schema::hasTable('grades'))->toBeTrue();
    expect(\Schema::hasColumns('grades', ['id', 'student_id', 'subject_id', 'score', 'date', 'notes']))->toBeTrue();
});

test('Level1: attendances table exists with correct columns', function () {
    expect(\Schema::hasTable('attendances'))->toBeTrue();
    expect(\Schema::hasColumns('attendances', ['id', 'student_id', 'date', 'status', 'notes']))->toBeTrue();
});

test('Level1: Student model can be created', function () {
    $student = Student::create([
        'name'           => 'Alice Smith',
        'email'          => 'alice@example.com',
        'student_number' => 'S0001',
        'class_group'    => '2A',
    ]);

    expect($student->id)->toBeInt();
    expect($student->name)->toBe('Alice Smith');
});

test('Level1: Subject model can be created', function () {
    $subject = Subject::create([
        'name'         => 'Mathematics',
        'code'         => 'MATH101',
        'teacher_name' => 'Mr. Johnson',
    ]);

    expect($subject->id)->toBeInt();
    expect($subject->code)->toBe('MATH101');
});

test('Level1: Grade model can be created', function () {
    $student = Student::factory()->create();
    $subject = Subject::create(['name' => 'English', 'code' => 'ENG101', 'teacher_name' => 'Ms. Lee']);

    $grade = Grade::create([
        'student_id' => $student->id,
        'subject_id' => $subject->id,
        'score'      => 7.5,
        'date'       => today()->toDateString(),
    ]);

    expect($grade->id)->toBeInt();
    expect((float) $grade->score)->toBe(7.5);
});

test('Level1: Attendance model can be created', function () {
    $student = Student::factory()->create();

    $attendance = Attendance::create([
        'student_id' => $student->id,
        'date'       => today()->toDateString(),
        'status'     => 'present',
    ]);

    expect($attendance->id)->toBeInt();
    expect($attendance->status)->toBe('present');
});

test('Level1: Student hasMany grades', function () {
    $student = Student::factory()->create();
    $subject = Subject::create(['name' => 'Physics', 'code' => 'PHY101', 'teacher_name' => 'Dr. Brown']);

    Grade::create(['student_id' => $student->id, 'subject_id' => $subject->id, 'score' => 8.0, 'date' => today()->toDateString()]);
    Grade::create(['student_id' => $student->id, 'subject_id' => $subject->id, 'score' => 6.5, 'date' => today()->toDateString()]);

    expect($student->grades()->count())->toBe(2);
});

test('Level1: Student hasMany attendances', function () {
    $student = Student::factory()->create();

    Attendance::create(['student_id' => $student->id, 'date' => today()->toDateString(), 'status' => 'present']);
    Attendance::create(['student_id' => $student->id, 'date' => today()->subDay()->toDateString(), 'status' => 'absent']);

    expect($student->attendances()->count())->toBe(2);
});

test('Level1: Subject hasMany grades', function () {
    $student = Student::factory()->create();
    $subject = Subject::create(['name' => 'History', 'code' => 'HIS101', 'teacher_name' => 'Mrs. Davis']);

    Grade::create(['student_id' => $student->id, 'subject_id' => $subject->id, 'score' => 9.0, 'date' => today()->toDateString()]);

    expect($subject->grades()->count())->toBe(1);
    expect($subject->grades->first()->student->id)->toBe($student->id);
});
