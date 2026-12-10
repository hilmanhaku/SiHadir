<?php

namespace Tests\Feature;

use App\Models\AccountRequest;
use App\Models\AssignmentSubmission;
use App\Models\Classroom;
use App\Models\ClassSchedule;
use App\Models\Grade;
use App\Models\LearningMaterial;
use App\Models\MaterialCategory;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FullAcademicWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_approve_student_registration_and_create_account(): void
    {
        [$teacher, $classroom] = $this->academicData();
        $admin = User::factory()->create(['role' => 'admin']);
        $student = Student::create([
            'nis' => '9999998',
            'name' => 'Calon Siswa',
            'gender' => 'L',
            'classroom_id' => $classroom->id,
        ]);

        $this->post(route('register.store'), [
            'name' => $student->name,
            'email' => 'calon.siswa@example.test',
            'nis' => $student->nis,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('login'));

        $request = AccountRequest::where('email', 'calon.siswa@example.test')->firstOrFail();
        $this->actingAs($admin)->patch(route('account-requests.update', $request), [
            'action' => 'approve',
        ])->assertRedirect();

        $user = User::where('email', 'calon.siswa@example.test')->firstOrFail();
        $this->assertSame('siswa', $user->role);
        $this->assertSame($student->id, $user->student_id);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertSame('approved', $request->fresh()->status);
    }

    public function test_admin_can_reject_student_registration_without_creating_account(): void
    {
        [$teacher, $classroom] = $this->academicData();
        $admin = User::factory()->create(['role' => 'admin']);
        $student = Student::create([
            'nis' => '9999997',
            'name' => 'Registrasi Ditolak',
            'gender' => 'P',
            'classroom_id' => $classroom->id,
        ]);

        $this->post(route('register.store'), [
            'name' => $student->name,
            'email' => 'registrasi.ditolak@example.test',
            'nis' => $student->nis,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('login'));

        $request = AccountRequest::where('email', 'registrasi.ditolak@example.test')->firstOrFail();
        $this->actingAs($admin)->patch(route('account-requests.update', $request), [
            'action' => 'reject',
        ])->assertRedirect();

        $this->assertDatabaseMissing('users', ['email' => 'registrasi.ditolak@example.test']);
        $this->assertSame('rejected', $request->fresh()->status);
    }

    public function test_staff_can_publish_announcement_with_image_and_link(): void
    {
        Storage::fake('public');
        [$teacher] = $this->academicData();
        $image = UploadedFile::fake()->image('pengumuman.jpg');

        $this->actingAs($teacher)->post(route('announcements.store'), [
            'title' => 'Penerimaan Siswa Baru',
            'content' => 'Informasi penerimaan siswa baru.',
            'published_at' => now()->toDateTimeString(),
            'is_published' => '1',
            'image' => $image,
            'cropped_image' => 'data:image/jpeg;base64,'.base64_encode(file_get_contents($image->getRealPath())),
            'link' => 'https://example.test/penerimaan',
        ])->assertRedirect();

        $announcement = \App\Models\Announcement::firstOrFail();
        $this->assertSame('https://example.test/penerimaan', $announcement->link);
        $this->assertStringEndsWith('.jpg', $announcement->image_path);
        Storage::disk('public')->assertExists($announcement->image_path);
    }

    public function test_qr_scan_after_late_limit_is_marked_late(): void
    {
        [$teacher, $classroom, $subject, $student] = $this->academicData();

        $this->actingAs($teacher)->postJson(route('attendance.scan'), [
            'token' => $student->qr_token,
            'classroom_id' => $classroom->id,
            'subject_id' => $subject->id,
            'attendance_date' => now()->toDateString(),
            'scan_time' => '07:42',
            'late_after' => '07:30',
        ])
            ->assertOk()
            ->assertJsonPath('late', true);

        $this->assertDatabaseHas('attendances', [
            'student_id' => $student->id,
            'status' => 'terlambat',
            'late_after' => '07:30:00',
        ]);
    }

    public function test_assignment_grade_updates_assignment_component_of_grade(): void
    {
        [$teacher, $classroom, $subject, $student] = $this->academicData();
        $category = MaterialCategory::create(['name' => 'Tugas']);
        $material = LearningMaterial::create([
            'subject_id' => $subject->id,
            'material_category_id' => $category->id,
            'user_id' => $teacher->id,
            'title' => 'Jobsheet',
            'file_path' => 'learning-materials/jobsheet.pdf',
            'file_name' => 'jobsheet.pdf',
            'file_type' => 'pdf',
            'file_size' => 100,
            'accepts_submissions' => true,
        ]);
        $submission = AssignmentSubmission::create([
            'learning_material_id' => $material->id,
            'student_id' => $student->id,
            'semester' => 'Ganjil',
            'academic_year' => '2026/2027',
            'link' => 'https://example.test/task',
            'submitted_at' => now(),
        ]);
        Grade::create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'user_id' => $teacher->id,
            'semester' => 'Ganjil',
            'academic_year' => '2026/2027',
            'daily_score' => 80,
            'assignment_score' => 0,
            'exam_score' => 70,
            'final_score' => 52,
            'predicate' => 'D',
        ]);

        $this->actingAs($teacher)->post(route('assignments.grade', $submission), [
            'score' => 90,
            'feedback' => 'Sangat baik',
        ])->assertRedirect();

        $this->assertDatabaseHas('grades', [
            'student_id' => $student->id,
            'assignment_score' => 90,
            'final_score' => 79,
        ]);
    }

    public function test_teacher_can_save_journal_and_render_report_card(): void
    {
        [$teacher, $classroom, $subject, $student] = $this->academicData();

        $this->actingAs($teacher)->post(route('journals.store'), [
            'classroom_id' => $classroom->id,
            'subject_id' => $subject->id,
            'journal_date' => now()->toDateString(),
            'period' => '1 - 3',
            'topic' => 'Routing Laravel',
            'notes' => 'Kelas kondusif',
        ])->assertRedirect();

        $this->get(route('journals.report'))->assertOk();
        $this->get(route('report-cards.index'))->assertOk();
        $this->assertDatabaseHas('teaching_journals', [
            'classroom_id' => $classroom->id,
            'topic' => 'Routing Laravel',
        ]);
    }

    public function test_admin_can_import_students_from_csv(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $classroom = Classroom::create([
            'name' => 'X TJKT 1',
            'grade' => 'X',
            'school_year' => '2026/2027',
        ]);
        $csv = "nis,name,gender,classroom,guardian_phone\n2524999,Siswa Baru,P,X TJKT 1,628123456";

        $this->actingAs($admin)->post(route('students.import'), [
            'file' => UploadedFile::fake()->createWithContent('students.csv', $csv),
        ])->assertRedirect();

        $this->assertDatabaseHas('students', [
            'nis' => '2524999',
            'name' => 'Siswa Baru',
            'classroom_id' => $classroom->id,
        ]);
    }

    public function test_schedule_is_available_on_dashboard(): void
    {
        [$teacher, $classroom, $subject, $student] = $this->academicData();
        ClassSchedule::create([
            'classroom_id' => $classroom->id,
            'subject_id' => $subject->id,
            'user_id' => $teacher->id,
            'day_of_week' => now()->dayOfWeekIso,
            'start_time' => '07:00',
            'end_time' => '09:00',
            'late_after' => '07:15',
            'room' => 'Lab 1',
        ]);

        $this->actingAs($teacher)->get(route('dashboard'))->assertOk()->assertSee('Lab 1');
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
