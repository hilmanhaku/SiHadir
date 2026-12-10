<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\ClassSchedule;
use App\Models\LearningMaterial;
use App\Models\MaterialCategory;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AcademicFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_store_calculated_grades(): void
    {
        [$teacher, $classroom, $subject, $student] = $this->academicData();

        $this->actingAs($teacher)->post(route('grades.store'), [
            'classroom_id' => $classroom->id,
            'subject_id' => $subject->id,
            'semester' => 'Ganjil',
            'academic_year' => '2026/2027',
            'records' => [[
                'student_id' => $student->id,
                'daily_score' => 80,
                'assignment_score' => 90,
                'exam_score' => 70,
                'notes' => 'Baik',
            ]],
        ])->assertRedirect();

        $this->assertDatabaseHas('grades', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'final_score' => 79,
            'predicate' => 'C',
        ]);
    }

    public function test_teacher_can_upload_material_and_student_can_download_it(): void
    {
        Storage::fake('public');
        [$teacher, $classroom, $subject, $student] = $this->academicData();
        $category = MaterialCategory::create(['name' => 'Modul']);
        $studentUser = User::factory()->create([
            'role' => 'siswa',
            'student_id' => $student->id,
        ]);

        $this->actingAs($teacher)->post(route('materials.store'), [
            'subject_id' => $subject->id,
            'classroom_id' => $classroom->id,
            'material_category_id' => $category->id,
            'title' => 'Modul Basis Data',
            'description' => 'Pengenalan basis data',
            'file' => UploadedFile::fake()->create('modul.pdf', 100, 'application/pdf'),
            'is_published' => '1',
        ])->assertRedirect();

        $material = LearningMaterial::firstOrFail();
        $this->assertSame($classroom->id, $material->classroom_id);
        Storage::disk('public')->assertExists($material->file_path);
        $this->actingAs($studentUser)->get(route('student.e-learning'))
            ->assertOk()
            ->assertViewIs('student.e-learning');
        $this->actingAs($studentUser)->get(route('student.materials.download', $material))->assertOk();
    }

    public function test_student_can_view_personal_portal_and_record_attendance(): void
    {
        Storage::fake('public');
        [$teacher, $classroom, $subject, $student] = $this->academicData();
        $studentUser = User::factory()->create([
            'role' => 'siswa',
            'student_id' => $student->id,
        ]);
        ClassSchedule::create([
            'classroom_id' => $classroom->id,
            'subject_id' => $subject->id,
            'user_id' => $teacher->id,
            'day_of_week' => now()->dayOfWeekIso,
            'start_time' => '07:00',
            'end_time' => '08:30',
            'late_after' => '07:15',
            'room' => 'Lab 1',
        ]);

        $this->actingAs($studentUser)->get(route('student.portal'))
            ->assertOk()
            ->assertViewHas('attendanceTrend')
            ->assertViewHas('attendanceCompositionChartData')
            ->assertViewHas('todaySchedules', fn ($schedules) => $schedules->contains('subject_id', $subject->id));
        $this->get(route('student.attendance'))
            ->assertOk()
            ->assertViewIs('student.attendance');
        $this->post(route('student.attendance.store'), [
            'subject_id' => $subject->id,
            'attendance_date' => now()->toDateString(),
            'status' => 'hadir',
            'latitude' => -6.2000000,
            'longitude' => 106.8166667,
            'location_accuracy' => 12,
            'photo' => UploadedFile::fake()->image('selfie.jpg'),
        ])->assertRedirect();

        $this->assertDatabaseHas('attendances', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'status' => 'hadir',
            'method' => 'self',
            'latitude' => -6.2000000,
            'longitude' => 106.8166667,
        ]);
        Storage::disk('public')->assertExists(Attendance::firstOrFail()->evidence_path);
    }

    public function test_student_can_submit_leave_with_permission_letter(): void
    {
        Storage::fake('public');
        [$teacher, $classroom, $subject, $student] = $this->academicData();
        $studentUser = User::factory()->create([
            'role' => 'siswa',
            'student_id' => $student->id,
        ]);

        $this->actingAs($studentUser)->post(route('student.attendance.store'), [
            'subject_id' => $subject->id,
            'attendance_date' => now()->toDateString(),
            'status' => 'izin',
            'note' => 'Menghadiri acara keluarga',
            'evidence' => UploadedFile::fake()->create('surat-izin.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $attendance = Attendance::firstOrFail();
        $this->assertSame('izin', $attendance->status);
        $this->assertSame('Menghadiri acara keluarga', $attendance->note);
        Storage::disk('public')->assertExists($attendance->evidence_path);
    }

    public function test_student_cannot_access_staff_academic_pages(): void
    {
        [$teacher, $classroom, $subject, $student] = $this->academicData();
        $studentUser = User::factory()->create([
            'role' => 'siswa',
            'student_id' => $student->id,
        ]);

        $this->actingAs($studentUser)->get(route('grades.index'))->assertForbidden();
        $this->get(route('materials.index'))->assertForbidden();
    }

    private function academicData(): array
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $classroom = Classroom::create([
            'name' => 'X TJKT 1',
            'grade' => 'X',
            'school_year' => '2026/2027',
        ]);
        $subject = Subject::create([
            'code' => 'PWB-01',
            'name' => 'Pemrograman Web',
            'weekly_hours' => 4,
        ]);
        $student = Student::create([
            'nis' => '2524101',
            'qr_token' => 'SHD-2524101',
            'name' => 'Aulia Rahma',
            'gender' => 'P',
            'classroom_id' => $classroom->id,
        ]);

        return [$teacher, $classroom, $subject, $student];
    }
}
