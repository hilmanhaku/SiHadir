<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user()->load('student.classroom'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cropped_photo' => ['nullable', 'string', 'starts_with:data:image/jpeg;base64,', 'max:5000000'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $oldPhotoPath = $user->profile_photo_path;
        $oldStudentPhotoPath = $user->student?->photo_path;
        $croppedPhoto = $data['cropped_photo'] ?? null;
        $password = $data['password'] ?? null;
        unset($data['profile_photo'], $data['cropped_photo'], $data['current_password'], $data['password']);
        $user->email = $data['email'];

        if ($croppedPhoto) {
            $encodedPhoto = Str::after($croppedPhoto, 'base64,');
            $decodedPhoto = base64_decode($encodedPhoto, true);
            if ($decodedPhoto === false) {
                return back()->withErrors(['profile_photo' => 'Foto hasil potongan tidak valid.'])->withInput();
            }
            $directory = $user->isStudent() ? 'students' : 'profiles';
            $photoPath = $directory.'/'.Str::uuid().'.jpg';
            Storage::disk('public')->put($photoPath, $decodedPhoto);
            $user->profile_photo_path = $photoPath;
            if ($user->student) {
                $user->student->update(['photo_path' => $photoPath]);
            }
        } elseif ($request->hasFile('profile_photo')) {
            $directory = $user->isStudent() ? 'students' : 'profiles';
            $photoPath = $request->file('profile_photo')->store($directory, 'public');
            $user->profile_photo_path = $photoPath;
            if ($user->student) {
                $user->student->update(['photo_path' => $photoPath]);
            }
        }
        if (! empty($password)) {
            $user->password = Hash::make($password);
        }
        $user->save();

        if (($croppedPhoto || $request->hasFile('profile_photo')) && $oldPhotoPath && $oldPhotoPath !== $user->profile_photo_path) {
            Storage::disk('public')->delete($oldPhotoPath);
        }
        if (($croppedPhoto || $request->hasFile('profile_photo')) && $oldStudentPhotoPath && $oldStudentPhotoPath !== $user->profile_photo_path) {
            Storage::disk('public')->delete($oldStudentPhotoPath);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
