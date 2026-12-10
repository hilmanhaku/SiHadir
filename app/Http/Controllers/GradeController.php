<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'semester' => ['nullable', Rule::in(['Ganjil', 'Genap'])],
            'academic_year' => ['nullable', 'regex:/^\d{4}\/\d{4}$/'],
        ]);
        $filters = array_merge([
            'classroom_id' => null,
            'subject_id' => null,
            'semester' => 'Ganjil',
            'academic_year' => '2026/2027',
        ], $filters);

        $students = $this->students($filters);

        return view('grades.index', [
            'students' => $students,
            'classrooms' => Classroom::orderBy('name')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap'])],
            'academic_year' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'records' => ['required', 'array', 'min:1'],
            'records.*.student_id' => ['required', 'integer', 'distinct', 'exists:students,id'],
            'records.*.daily_score' => ['required', 'numeric', 'between:0,100'],
            'records.*.assignment_score' => ['required', 'numeric', 'between:0,100'],
            'records.*.exam_score' => ['required', 'numeric', 'between:0,100'],
            'records.*.notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $studentIds = collect($data['records'])->pluck('student_id');
        $validIds = Student::where('classroom_id', $data['classroom_id'])->whereIn('id', $studentIds)->pluck('id');
        if ($validIds->count() !== $studentIds->count()) {
            return back()->withErrors(['records' => 'Daftar siswa tidak sesuai dengan kelas yang dipilih.'])->withInput();
        }

        DB::transaction(function () use ($data, $request) {
            foreach ($data['records'] as $record) {
                $finalScore = round(($record['daily_score'] * 0.30) + ($record['assignment_score'] * 0.30) + ($record['exam_score'] * 0.40), 2);
                Grade::updateOrCreate([
                    'student_id' => $record['student_id'],
                    'subject_id' => $data['subject_id'],
                    'semester' => $data['semester'],
                    'academic_year' => $data['academic_year'],
                ], [
                    'user_id' => $request->user()->id,
                    'daily_score' => $record['daily_score'],
                    'assignment_score' => $record['assignment_score'],
                    'exam_score' => $record['exam_score'],
                    'final_score' => $finalScore,
                    'predicate' => $this->predicate($finalScore),
                    'notes' => $record['notes'] ?? null,
                ]);
            }
        });

        return redirect()->route('grades.index', [
            'classroom_id' => $data['classroom_id'],
            'subject_id' => $data['subject_id'],
            'semester' => $data['semester'],
            'academic_year' => $data['academic_year'],
        ])->with('success', 'Nilai hasil belajar berhasil disimpan.');
    }

    public function report(Request $request): View
    {
        $filters = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap'])],
            'academic_year' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
        ]);

        return view('grades.report', [
            'students' => $this->students($filters),
            'classroom' => Classroom::findOrFail($filters['classroom_id']),
            'subject' => Subject::findOrFail($filters['subject_id']),
            'filters' => $filters,
        ]);
    }

    private function students(array $filters)
    {
        return Student::with(['classroom', 'grades' => function ($query) use ($filters) {
            $query->where('subject_id', $filters['subject_id'] ?? 0)
                ->where('semester', $filters['semester'])
                ->where('academic_year', $filters['academic_year']);
        }])
            ->when(! empty($filters['classroom_id']), fn ($query) => $query->where('classroom_id', $filters['classroom_id']))
            ->orderBy('name')
            ->get();
    }

    private function predicate(float $score): string
    {
        return match (true) {
            $score >= 90 => 'A',
            $score >= 80 => 'B',
            $score >= 70 => 'C',
            default => 'D',
        };
    }
}
