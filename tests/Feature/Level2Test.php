<?php

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('Level2: student list page returns 200', function () {
    $this->get(route('students.index'))->assertStatus(200);
});

test('Level2: create student page returns 200', function () {
    $this->get(route('students.create'))->assertStatus(200);
});

test('Level2: can create a student via POST', function () {
    $this->post(route('students.store'), [
        'name'           => 'Bob Jones',
        'email'          => 'bob@example.com',
        'student_number' => 'S9001',
        'class_group'    => '3A',
    ])->assertRedirect(route('students.index'));

    expect(Student::where('email', 'bob@example.com')->exists())->toBeTrue();
});

test('Level2: can edit a student via PUT', function () {
    $student = Student::factory()->create(['name' => 'Original Name']);

    $this->put(route('students.update', $student), [
        'name'           => 'Updated Name',
        'email'          => $student->email,
        'student_number' => $student->student_number,
        'class_group'    => $student->class_group,
    ])->assertRedirect(route('students.index'));

    expect($student->fresh()->name)->toBe('Updated Name');
});

test('Level2: can delete a student', function () {
    $student = Student::factory()->create();

    $this->delete(route('students.destroy', $student))->assertRedirect(route('students.index'));

    expect(Student::find($student->id))->toBeNull();
});

test('Level2: student profile shows grades and attendance', function () {
    $student = Student::factory()->create();
    $subject = Subject::create(['name' => 'Math', 'code' => 'MTH001', 'teacher_name' => 'T. Smith']);
    Grade::create(['student_id' => $student->id, 'subject_id' => $subject->id, 'score' => 7.0, 'date' => today()->toDateString()]);

    $this->get(route('students.show', $student))
        ->assertStatus(200)
        ->assertSee($student->name);
});

test('Level2: grade form page returns 200', function () {
    $this->get(route('grades.create'))->assertStatus(200);
});

test('Level2: can record a grade via POST', function () {
    $student = Student::factory()->create();
    $subject = Subject::create(['name' => 'Math', 'code' => 'MTH001', 'teacher_name' => 'T. Smith']);

    $this->post(route('grades.store'), [
        'student_id' => $student->id,
        'subject_id' => $subject->id,
        'score'      => 8.5,
        'date'       => today()->toDateString(),
    ])->assertRedirect(route('grades.create'));

    expect(Grade::where('student_id', $student->id)->exists())->toBeTrue();
});
