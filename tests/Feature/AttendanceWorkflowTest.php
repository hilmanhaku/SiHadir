<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_scan_a_student_and_repeat_scan_does_not_duplicate_attendance(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $classroom = Classroom::create(['name' => 'X TJKT 1', 'grade' => 'X', 'school_year' => '2026/2027']);
        $subject = Subject::create(['code' => 'PWB-01', 'name' => 'Pemrograman Web', 'weekly_hours' => 4]);
        $student = Student::create([
            'nis' => '2524101',
            'qr_token' => 'SHD-2524101',
            'name' => 'Aulia Rahma',
            'gender' => 'P',
            'classroom_id' => $classroom->id,
        ]);
        $payload = [
            'token' => $student->qr_token,
            'classroom_id' => $classroom->id,
            'subject_id' => $subject->id,
            'attendance_date' => '2026-12-09',
        ];

        $this->actingAs($teacher)->postJson(route('attendance.scan'), $payload)
            ->assertOk()->assertJsonPath('duplicate', false);
        $this->postJson(route('attendance.scan'), $payload)
            ->assertOk()->assertJsonPath('duplicate', true);

        $this->assertSame(1, Attendance::count());
        $this->assertDatabaseHas('attendances', ['student_id' => $student->id, 'status' => 'hadir', 'method' => 'qr']);
    }

    public function test_teacher_cannot_scan_a_student_who_already_self_attended(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $classroom = Classroom::create(['name' => 'X TJKT 1', 'grade' => 'X', 'school_year' => '2026/2027']);
        $subject = Subject::create(['code' => 'PWB-01', 'name' => 'Pemrograman Web', 'weekly_hours' => 4]);
        $student = Student::create([
            'nis' => '2524101',
            'qr_token' => 'SHD-2524101',
            'name' => 'Aulia Rahma',
            'gender' => 'P',
            'classroom_id' => $classroom->id,
        ]);
        Attendance::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'subject_id' => $subject->id,
            'attendance_date' => '2026-12-09',
            'status' => 'hadir',
            'method' => 'self',
            'recorded_at' => '07:30:00',
        ]);

        $this->actingAs($teacher)->postJson(route('attendance.scan'), [
            'token' => $student->qr_token,
            'classroom_id' => $classroom->id,
            'subject_id' => $subject->id,
            'attendance_date' => '2026-12-09',
        ])->assertOk()->assertJsonPath('duplicate', true);

        $this->assertSame(1, Attendance::count());
    }

    public function test_teacher_cannot_access_administrator_routes(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'guru']))
            ->get(route('classrooms.index'))
            ->assertForbidden();
    }

    public function test_administrator_can_render_application_pages(): void
    {
        $this->withoutExceptionHandling();
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        foreach ([
            'dashboard',
            'students.index',
            'classrooms.index',
            'subjects.index',
            'users.index',
            'attendance.index',
            'attendance.create',
            'reports.index',
            'grades.index',
            'materials.index',
            'schedules.index',
            'journals.index',
            'report-cards.index',
            'assignments.index',
        ] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_teacher_can_save_manual_attendance_to_the_database(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $classroom = Classroom::create(['name' => 'X TJKT 1', 'grade' => 'X', 'school_year' => '2026/2027']);
        $subject = Subject::create(['code' => 'PWB-01', 'name' => 'Pemrograman Web', 'weekly_hours' => 4]);
        $student = Student::create([
            'nis' => '2524101',
            'qr_token' => 'SHD-2524101',
            'name' => 'Aulia Rahma',
            'gender' => 'P',
            'classroom_id' => $classroom->id,
        ]);

        $this->actingAs($teacher)->post(route('attendance.store'), [
            'classroom_id' => $classroom->id,
            'subject_id' => $subject->id,
            'attendance_date' => '2026-12-09',
            'records' => [['student_id' => $student->id, 'status' => 'sakit', 'note' => 'Demam']],
        ])->assertRedirect(route('attendance.index'));

        $this->assertDatabaseHas('attendances', [
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'status' => 'sakit',
            'method' => 'manual',
            'note' => 'Demam',
        ]);
    }
}
