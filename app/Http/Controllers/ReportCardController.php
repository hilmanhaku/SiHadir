<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportCardController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'semester' => ['nullable', Rule::in(['Ganjil', 'Genap'])],
            'academic_year' => ['nullable', 'regex:/^\d{4}\/\d{4}$/'],
        ]);
        $filters = array_merge([
            'classroom_id' => Classroom::value('id'),
            'semester' => 'Ganjil',
            'academic_year' => '2026/2027',
        ], $filters);
        $students = Student::with('classroom')
            ->when($filters['classroom_id'], fn ($query) => $query->where('classroom_id', $filters['classroom_id']))
            ->orderBy('name')->get()
            ->map(function (Student $student) use ($filters) {
                $grades = Grade::with('subject')
                    ->where('student_id', $student->id)
                    ->where('semester', $filters['semester'])
                    ->where('academic_year', $filters['academic_year'])->get();
                $attendance = Attendance::where('student_id', $student->id)
                    ->selectRaw("sum(case when status = 'izin' then 1 else 0 end) as izin, sum(case when status = 'sakit' then 1 else 0 end) as sakit, sum(case when status = 'alpa' then 1 else 0 end) as alpa")
                    ->first();
                $student->setRelation('reportGrades', $grades);
                $student->setAttribute('average_score', $grades->avg('final_score'));
                $student->setAttribute('attendance_summary', [
                    'izin' => (int) ($attendance->izin ?? 0),
                    'sakit' => (int) ($attendance->sakit ?? 0),
                    'alpa' => (int) ($attendance->alpa ?? 0),
                ]);

                return $student;
            });
        $ranked = $students->sortByDesc('average_score')->values();
        $ranked->each(function ($student, $index) use ($students) {
            $student->setAttribute('rank', $index + 1);
        });

        return view('reports.report-card', [
            'students' => $ranked,
            'classroom' => Classroom::find($filters['classroom_id']) ?? new Classroom(['name' => 'Belum ada kelas']),
            'subjects' => Subject::orderBy('name')->get(),
            'filters' => $filters,
            'classrooms' => Classroom::orderBy('name')->get(),
        ]);
    }

    public function student(Request $request): View
    {
        $filters = $request->validate([
            'semester' => ['nullable', Rule::in(['Ganjil', 'Genap'])],
            'academic_year' => ['nullable', 'regex:/^\d{4}\/\d{4}$/'],
        ]);
        $filters = array_merge([
            'semester' => 'Ganjil',
            'academic_year' => '2026/2027',
        ], $filters);
        $student = $request->user()->student()->with('classroom')->firstOrFail();
        $grades = Grade::with('subject')->where('student_id', $student->id)
            ->where('semester', $filters['semester'])
            ->where('academic_year', $filters['academic_year'])->get();
        $attendance = Attendance::where('student_id', $student->id)
            ->selectRaw("sum(case when status = 'izin' then 1 else 0 end) as izin, sum(case when status = 'sakit' then 1 else 0 end) as sakit, sum(case when status = 'alpa' then 1 else 0 end) as alpa")
            ->first();

        return view('reports.student-report-card', [
            'student' => $student,
            'grades' => $grades,
            'attendance' => $attendance,
            'filters' => $filters,
        ]);
    }
}
