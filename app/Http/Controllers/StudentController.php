<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $students = Student::with('classroom')
            ->when($request->filled('q'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->q.'%')->orWhere('nis', 'like', '%'.$request->q.'%');
            }))
            ->when($request->filled('classroom_id'), fn ($query) => $query->where('classroom_id', $request->integer('classroom_id')))
            ->orderBy('name')->paginate(15)->withQueryString();

        return view('students.index', ['students' => $students, 'classrooms' => Classroom::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('students.form', ['student' => new Student(), 'classrooms' => Classroom::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['qr_token'] = (string) Str::uuid();
        $data['photo_path'] = $request->file('photo')?->store('students', 'public');
        unset($data['photo']);
        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Student $student): View
    {
        return view('students.form', ['student' => $student, 'classrooms' => Classroom::orderBy('name')->get()]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $this->validated($request, $student);
        $oldPhotoPath = $student->photo_path;
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('students', 'public');
        }
        unset($data['photo']);
        $student->update($data);
        if ($request->hasFile('photo') && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        if ($student->user()->exists()) {
            return back()->withErrors(['student' => 'Siswa yang memiliki akun tidak dapat dihapus. Hapus akun terlebih dahulu.']);
        }
        if ($student->photo_path) {
            Storage::disk('public')->delete($student->photo_path);
        }
        $student->delete();

        return back()->with('success', 'Data siswa berhasil dihapus.');
    }

    private function validated(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'nis' => ['required', 'string', 'max:30', Rule::unique('students', 'nis')->ignore($student?->id)],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'guardian_phone' => ['nullable', 'string', 'max:30'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
