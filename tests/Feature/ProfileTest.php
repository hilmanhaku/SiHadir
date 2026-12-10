<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_update_profile_photo_email_and_password(): void
    {
        Storage::fake('public');
        $classroom = Classroom::create([
            'name' => 'X TJKT 1',
            'grade' => 'X',
            'school_year' => '2026/2027',
        ]);
        $student = Student::create([
            'nis' => '2524101',
            'name' => 'Aulia Rahma',
            'gender' => 'P',
            'classroom_id' => $classroom->id,
        ]);
        $user = User::factory()->create([
            'role' => 'siswa',
            'student_id' => $student->id,
            'email' => 'aulia@example.test',
            'password' => 'password123',
        ]);

        $this->actingAs($user)->put(route('profile.update'), [
            'email' => 'aulia.updated@example.test',
            'profile_photo' => UploadedFile::fake()->image('profile.jpg'),
            'cropped_photo' => 'data:image/jpeg;base64,'.base64_encode('cropped-photo-test'),
            'current_password' => 'password123',
            'password' => 'password456',
            'password_confirmation' => 'password456',
        ])->assertRedirect();

        $user->refresh();
        $this->assertSame('aulia.updated@example.test', $user->email);
        $this->assertTrue(Hash::check('password456', $user->password));
        $this->assertNotNull($user->profile_photo_path);
        $this->assertSame($user->profile_photo_path, $student->fresh()->photo_path);
        Storage::disk('public')->assertExists($user->profile_photo_path);
    }

    public function test_password_change_requires_current_password(): void
    {
        $user = User::factory()->create([
            'role' => 'guru',
            'password' => 'password123',
        ]);

        $this->actingAs($user)->put(route('profile.update'), [
            'email' => $user->email,
            'password' => 'password456',
            'password_confirmation' => 'password456',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password123', $user->fresh()->password));
    }
}
