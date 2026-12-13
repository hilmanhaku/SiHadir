<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\ClassSchedule;
use App\Models\LearningMaterial;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student()->with('classroom')->firstOrFail();
        $attendance = Attendance::with('subject')
            ->where('student_id', $student->id)
            ->latest('attendance_date')->latest('recorded_at')->limit(20)->get();
        $attendanceSummary = Attendance::where('student_id', $student->id)
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $grades = $student->grades()->with('subject')->latest('academic_year')->latest('semester')->get();
        $days = collect(range(6, 0))->map(fn (int $offset) => Carbon::today()->subDays($offset));
        $attendanceTrend = $days->map(function (Carbon $day) use ($student) {
            $counts = Attendance::where('student_id', $student->id)
                ->whereDate('attendance_date', $day)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            return [
                'label' => $day->translatedFormat('D d/m'),
                'hadir' => (int) $counts->get('hadir', 0),
                'izin' => (int) $counts->get('izin', 0),
                'sakit' => (int) $counts->get('sakit', 0),
                'alpa' => (int) $counts->get('alpa', 0),
            ];
        });
        $attendanceComposition = Attendance::where('student_id', $student->id)
            ->where('attendance_date', '>=', Carbon::today()->subDays(29))
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $attendanceCompositionTotal = (int) $attendanceComposition->sum();
        $attendanceCompositionPercentages = collect(['hadir', 'izin', 'sakit', 'alpa'])->mapWithKeys(
            fn (string $status) => [
                $status => $attendanceCompositionTotal
                    ? round(((int) $attendanceComposition->get($status, 0) / $attendanceCompositionTotal) * 100, 1)
                    : 0,
            ]
        );
        $attendanceCompositionChartData = collect(['hadir', 'izin', 'sakit', 'alpa'])
            ->map(fn (string $status) => (int) $attendanceComposition->get($status, 0))
            ->values()
            ->all();

        $recentMaterials = LearningMaterial::with(['subject', 'category', 'user'])
            ->where('is_published', true)
            ->where(function ($query) use ($student) {
                $query->whereNull('classroom_id')->orWhere('classroom_id', $student->classroom_id);
            })
            ->latest()
            ->limit(6)
            ->get();
        $materialSubmissions = AssignmentSubmission::where('student_id', $student->id)
            ->whereIn('learning_material_id', $recentMaterials->pluck('id'))
            ->get()
            ->keyBy('learning_material_id');
        $submittedMaterialIds = AssignmentSubmission::where('student_id', $student->id)
            ->pluck('learning_material_id');
        $pendingTasksCount = LearningMaterial::where('is_published', true)
            ->where('accepts_submissions', true)
            ->where(function ($query) use ($student) {
                $query->whereNull('classroom_id')->orWhere('classroom_id', $student->classroom_id);
            })
            ->whereNotIn('id', $submittedMaterialIds)
            ->count();

        return view('student.portal', [
            'student' => $student,
            'attendance' => $attendance,
            'attendanceSummary' => $attendanceSummary,
            'attendanceTrend' => $attendanceTrend,
            'attendanceCompositionPercentages' => $attendanceCompositionPercentages,
            'attendanceCompositionChartData' => $attendanceCompositionChartData,
            'pendingTasksCount' => $pendingTasksCount,
            'recentMaterials' => $recentMaterials,
            'materialSubmissions' => $materialSubmissions,
            'todaySchedules' => ClassSchedule::with(['subject', 'user'])
                ->where('classroom_id', $student->classroom_id)
                ->where('day_of_week', now()->dayOfWeekIso)
                ->orderBy('start_time')
                ->get(),
            'grades' => $grades,
            'announcements' => Announcement::with('user')->where('is_published', true)
                ->where('published_at', '<=', now())
                ->where(function ($query) {
                    $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
                })->latest('published_at')->limit(3)->get(),
        ]);
    }

    public function storeAttendance(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'attendance_date' => ['required', 'date', 'before_or_equal:today'],
            'status' => ['required', 'in:hadir,izin,sakit'],
            'latitude' => ['required_if:status,hadir', 'nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['required_if:status,hadir', 'nullable', 'numeric', 'between:-180,180'],
            'location_accuracy' => ['required_if:status,hadir', 'nullable', 'integer', 'min:0', 'max:65535'],
            'photo' => ['required_if:status,hadir', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'evidence' => ['required_if:status,izin,sakit', 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'note' => ['required_if:status,izin,sakit', 'nullable', 'string', 'max:1000'],
        ]);
        $student = $request->user()->student;
        $attendance = Attendance::where('student_id', $student->id)
            ->where('subject_id', $data['subject_id'])
            ->whereDate('attendance_date', $data['attendance_date'])
            ->first();
        if ($attendance && in_array($attendance->status, ['hadir', 'terlambat'], true)) {
            return back()->withErrors(['attendance' => 'Kehadiran untuk mata pelajaran ini sudah tercatat.']);
        }

        $storedEvidencePath = null;

        try {
            DB::transaction(function () use ($data, $student, $request, $attendance, &$storedEvidencePath) {
                $attendance ??= new Attendance([
                    'student_id' => $student->id,
                    'subject_id' => $data['subject_id'],
                    'attendance_date' => $data['attendance_date'],
                ]);
                $oldEvidencePath = $attendance->evidence_path;
                $uploadedEvidence = $data['status'] === 'hadir'
                    ? $request->file('photo')
                    : $request->file('evidence');

                if ($uploadedEvidence) {
                    $storedEvidencePath = $uploadedEvidence->store('attendance-evidence', 'public');
                }

                $attendance->user_id = $request->user()->id;
                $attendance->status = $data['status'];
                $attendance->method = 'self';
                $attendance->recorded_at = now()->format('H:i:s');
                $attendance->latitude = $data['status'] === 'hadir' ? $data['latitude'] : null;
                $attendance->longitude = $data['status'] === 'hadir' ? $data['longitude'] : null;
                $attendance->location_accuracy = $data['status'] === 'hadir' ? $data['location_accuracy'] : null;
                $attendance->note = $data['status'] === 'hadir'
                    ? 'Absensi mandiri oleh siswa'
                    : $data['note'];
                $attendance->evidence_path = $storedEvidencePath ?? $oldEvidencePath;
                $attendance->save();

                if ($storedEvidencePath && $oldEvidencePath) {
                    Storage::disk('public')->delete($oldEvidencePath);
                }
            });
        } catch (\Throwable $exception) {
            if ($storedEvidencePath) {
                Storage::disk('public')->delete($storedEvidencePath);
            }

            throw $exception;
        }

        return back()->with('success', 'Absensi berhasil dicatat.');
    }

    public function attendance(Request $request): View
    {
        return view('student.attendance', [
            'student' => $request->user()->student()->with('classroom')->firstOrFail(),
            'subjects' => Subject::orderBy('name')->get(),
        ]);
    }

    public function qr(Request $request): View
    {
        return view('student.qr', ['student' => $request->user()->student()->with(['classroom', 'user'])->firstOrFail()]);
    }

    public function eLearning(Request $request): View
    {
        $student = $request->user()->student()->with('classroom')->firstOrFail();
        $materials = LearningMaterial::with(['subject', 'category'])
            ->where('is_published', true)
            ->where(function ($query) use ($student) {
                $query->whereNull('classroom_id')->orWhere('classroom_id', $student->classroom_id);
            })
            ->latest()->get();
        $submissions = AssignmentSubmission::where('student_id', $student->id)
            ->get()
            ->keyBy('learning_material_id');
        $schedules = ClassSchedule::with(['subject', 'user'])
            ->where('classroom_id', $student->classroom_id)
            ->orderBy('day_of_week')->orderBy('start_time')->get()
            ->groupBy('day_of_week');

        return view('student.e-learning', [
            'student' => $student,
            'materials' => $materials,
            'submissions' => $submissions,
            'schedules' => $schedules,
        ]);
    }
}
