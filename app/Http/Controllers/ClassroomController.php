<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    public function index(): View
    {
        return view('classrooms.index', [
            'classrooms' => Classroom::with('homeroomTeacher')->withCount('students')->orderBy('name')->get(),
            'teachers' => User::where('role', 'guru')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Classroom::create($this->validated($request));

        return back()->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function update(Request $request, Classroom $classroom): RedirectResponse
    {
        $classroom->update($this->validated($request, $classroom));

        return back()->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Classroom $classroom): RedirectResponse
    {
        if ($classroom->students()->exists()) {
            return back()->withErrors(['classroom' => 'Kelas yang masih memiliki siswa tidak dapat dihapus.']);
        }

        $classroom->delete();

        return back()->with('success', 'Kelas berhasil dihapus.');
    }

    private function validated(Request $request, ?Classroom $classroom = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('classrooms', 'name')->ignore($classroom?->id)],
            'grade' => ['required', 'string', 'max:10'],
            'school_year' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'homeroom_teacher_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'guru')],
        ]);
    }
}
