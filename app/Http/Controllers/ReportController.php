<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'month' => ['nullable', 'date_format:Y-m'],
        ]);
        $month = $filters['month'] ?? now()->format('Y-m');
        $query = Attendance::query()->whereYear('attendance_date', substr($month, 0, 4))
            ->whereMonth('attendance_date', substr($month, 5, 2));
        if (! empty($filters['subject_id'])) {
            $query->where('subject_id', $filters['subject_id']);
        }
        if (! empty($filters['classroom_id'])) {
            $query->whereHas('student', fn ($query) => $query->where('classroom_id', $filters['classroom_id']));
        }
        $counts = $query->selectRaw('student_id, status, count(*) as total')->groupBy('student_id', 'status')
            ->get()->groupBy('student_id');
        $students = Student::with('classroom')
            ->when(! empty($filters['classroom_id']), fn ($query) => $query->where('classroom_id', $filters['classroom_id']))
            ->orderBy('name')->get()->map(function (Student $student) use ($counts) {
                $studentCounts = $counts->get($student->id, collect())->pluck('total', 'status');
                $student->setAttribute(                'attendance_counts', [
                    'hadir' => (int) $studentCounts->get('hadir', 0),
                    'terlambat' => (int) $studentCounts->get('terlambat', 0),
                    'izin' => (int) $studentCounts->get('izin', 0),
                    'sakit' => (int) $studentCounts->get('sakit', 0),
                    'alpa' => (int) $studentCounts->get('alpa', 0),
                ]);

                return $student;
            });

        return view('reports.index', [
            'students' => $students,
            'classrooms' => Classroom::orderBy('name')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'filters' => array_merge($filters, ['month' => $month]),
        ]);
    }
}
