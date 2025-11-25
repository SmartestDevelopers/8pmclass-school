<?php

namespace Tests\Feature;

use App\User;
use App\Student;
use App\Teacher;
use App\Subject;
use App\Fee;
use App\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudModulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
    }

    public function test_student_crud_flow()
    {
        $user = factory(User::class)->create(['role' => 'editor']);
        $this->actingAs($user);

        $this->post(route('student.store'), [
            'student_name' => 'John Doe',
            'class_name' => 'Grade 1',
        ])->assertRedirect();
        $stud = Student::first();
        $this->assertNotNull($stud);

        $this->post(route('student.update', ['id' => $stud->id]), [
            'student_name' => 'John D.',
            'class_name' => 'Grade 1',
        ])->assertRedirect();

        $this->post(route('student.destroy', ['id' => $stud->id]))->assertRedirect();
        $this->assertSoftDeleted('students', ['id' => $stud->id]);
        $this->post(route('student.restore', ['id' => $stud->id]))->assertRedirect();
    }

    public function test_teacher_crud_flow()
    {
        $user = factory(User::class)->create(['role' => 'editor']);
        $this->actingAs($user);
        $this->post(route('teacher.store'), [
            'name' => 'Ms. Smith',
        ])->assertRedirect();
        $t = Teacher::first();
        $this->post(route('teacher.update', ['id' => $t->id]), [
            'name' => 'Ms. S.'
        ])->assertRedirect();
        $this->post(route('teacher.destroy', ['id' => $t->id]))->assertRedirect();
        $this->assertSoftDeleted('teachers', ['id' => $t->id]);
        $this->post(route('teacher.restore', ['id' => $t->id]))->assertRedirect();
    }

    public function test_subject_crud_flow()
    {
        $user = factory(User::class)->create(['role' => 'editor']);
        $this->actingAs($user);
        $this->post(route('subject.store'), [
            'subject_code' => 'MATH101',
            'name' => 'Mathematics',
            'credit_hours' => 3,
        ])->assertRedirect();
        $s = Subject::first();
        $this->post(route('subject.update', ['id' => $s->id]), [
            'subject_code' => 'MATH101',
            'name' => 'Mathematics I',
            'credit_hours' => 3,
        ])->assertRedirect();
        $this->post(route('subject.destroy', ['id' => $s->id]))->assertRedirect();
        $this->assertSoftDeleted('subjects', ['id' => $s->id]);
        $this->post(route('subject.restore', ['id' => $s->id]))->assertRedirect();
    }

    public function test_fees_crud_flow()
    {
        $user = factory(User::class)->create(['role' => 'editor']);
        $this->actingAs($user);
        $this->post(route('fees.store'), [
            'student_id' => 1,
            'payment_period' => '2025-Q1',
            'amount' => 100.00,
            'status' => 'unpaid',
        ])->assertRedirect();
        $f = Fee::first();
        $this->post(route('fees.update', ['id' => $f->id]), [
            'student_id' => 1,
            'payment_period' => '2025-Q1',
            'amount' => 100.00,
            'status' => 'paid',
        ])->assertRedirect();
        $this->post(route('fees.destroy', ['id' => $f->id]))->assertRedirect();
        $this->assertSoftDeleted('fees', ['id' => $f->id]);
        $this->post(route('fees.restore', ['id' => $f->id]))->assertRedirect();
    }

    public function test_attendance_crud_flow()
    {
        $user = factory(User::class)->create(['role' => 'editor']);
        $this->actingAs($user);
        $this->post(route('attendance.store'), [
            'student_id' => 1,
            'date' => '2025-11-25',
            'status' => 'present'
        ])->assertRedirect();
        $r = Attendance::first();
        $this->post(route('attendance.update',['id'=>$r->id]), [
            'student_id' => 1,
            'date' => '2025-11-25',
            'status' => 'absent',
            'reason' => 'Sick'
        ])->assertRedirect();
        $this->post(route('attendance.destroy', ['id'=>$r->id]))->assertRedirect();
        $this->assertSoftDeleted('attendance', ['id' => $r->id]);
        $this->post(route('attendance.restore',['id'=>$r->id]))->assertRedirect();
    }
}

