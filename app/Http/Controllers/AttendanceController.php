<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\ClassSchedule;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'classroom_id' => ['nullable', 'integer', 'exists:classrooms,id'],
            'status' => ['nullable', Rule::in(['hadir', 'terlambat', 'izin', 'sakit', 'alpa'])],
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $attendances = Attendance::with(['student.classroom', 'subject', 'user'])
            ->when($request->filled('date'), fn ($query) => $query->whereDate('attendance_date', $request->date))
            ->when($request->filled('classroom_id'), fn ($query) => $query->whereHas('student', fn ($query) => $query->where('classroom_id', $request->integer('classroom_id'))))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('q'), fn ($query) => $query->whereHas('student', fn ($query) => $query->where('name', 'like', '%'.$request->q.'%')->orWhere('nis', 'like', '%'.$request->q.'%')))
            ->latest('attendance_date')->latest('recorded_at')->paginate(20)->withQueryString();

        return view('attendance.index', ['attendances' => $attendances, 'classrooms' => Classroom::orderBy('name')->get()]);
    }

    public function create(Request $request): View
    {
        $filters = $request->validate([
            'classroom_id' => ['nullable', 'integer', 'exists:classrooms,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $classrooms = Classroom::orderBy('name')->get();
        $classroomId = $filters['classroom_id'] ?? $classrooms->first()?->id;
        $subjectId = $filters['subject_id'] ?? Subject::query()->value('id');
        $date = $filters['date'] ?? now()->toDateString();
        $schedule = $classroomId && $subjectId
            ? ClassSchedule::where('classroom_id', $classroomId)->where('subject_id', $subjectId)
                ->where('day_of_week', now()->dayOfWeekIso)->first()
            : null;
        $students = $classroomId
            ? Student::where('classroom_id', $classroomId)->with(['attendances' => fn ($query) => $query->where('subject_id', $subjectId)->whereDate('attendance_date', $date)])->orderBy('name')->get()
            : collect();

        return view('attendance.create', [
            'classrooms' => $classrooms,
            'subjects' => Subject::orderBy('name')->get(),
            'students' => $students,
            'classroomId' => $classroomId,
            'subjectId' => $subjectId,
            'date' => $date,
            'schedule' => $schedule,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'attendance_date' => ['required', 'date'],
            'records' => ['required', 'array', 'min:1'],
            'records.*.student_id' => ['required', 'integer', 'distinct', 'exists:students,id'],
            'records.*.status' => ['required', Rule::in(['hadir', 'terlambat', 'izin', 'sakit', 'alpa'])],
            'records.*.method' => ['nullable', Rule::in(['manual', 'qr'])],
            'records.*.note' => ['nullable', 'string', 'max:1000'],
            'evidence.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $studentIds = collect($data['records'])->pluck('student_id');
        $validIds = Student::where('classroom_id', $data['classroom_id'])->whereIn('id', $studentIds)->pluck('id');
        if ($validIds->count() !== $studentIds->count()) {
            return back()->withErrors(['records' => 'Daftar siswa tidak sesuai dengan kelas yang dipilih.'])->withInput();
        }

        DB::transaction(function () use ($data, $request) {
            foreach ($data['records'] as $record) {
                $attendance = Attendance::where('student_id', $record['student_id'])
                    ->where('subject_id', $data['subject_id'])
                    ->whereDate('attendance_date', $data['attendance_date'])
                    ->first() ?? new Attendance([
                        'student_id' => $record['student_id'],
                        'subject_id' => $data['subject_id'],
                        'attendance_date' => $data['attendance_date'],
                    ]);
                $attendance->user_id = $request->user()->id;
                $attendance->status = $record['status'];
                $attendance->method = $record['method'] ?? 'manual';
                $attendance->recorded_at = now()->format('H:i:s');
                $attendance->note = $record['note'] ?? null;
                if ($request->hasFile('evidence.'.$record['student_id'])) {
                    $oldEvidencePath = $attendance->evidence_path;
                    $attendance->evidence_path = $request->file('evidence.'.$record['student_id'])->store('attendance-evidence', 'public');
                } else {
                    $oldEvidencePath = null;
                }
                $attendance->save();
                if ($oldEvidencePath) {
                    Storage::disk('public')->delete($oldEvidencePath);
                }
            }
        });

        return redirect()->route('attendance.index')->with('success', 'Kehadiran kelas berhasil disimpan.');
    }

    public function scan(Request $request): JsonResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'max:100'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'attendance_date' => ['required', 'date'],
            'scan_time' => ['nullable', 'date_format:H:i'],
            'late_after' => ['nullable', 'date_format:H:i'],
        ]);
        $token = trim($data['token']);
        $result = DB::transaction(function () use ($data, $token, $request) {
            $student = Student::where('qr_token', $token)->orWhere('nis', $token)->lockForUpdate()->first();

            if (! $student) {
                return ['http_status' => 404, 'message' => 'Kode QR/NIS tidak terdaftar.'];
            }
            if ((int) $student->classroom_id !== (int) $data['classroom_id']) {
                return ['http_status' => 422, 'message' => 'Siswa bukan anggota kelas yang sedang dipilih.'];
            }

            $attendance = Attendance::where('student_id', $student->id)
                ->where('subject_id', $data['subject_id'])
                ->whereDate('attendance_date', $data['attendance_date'])
                ->first();
            if ($attendance && in_array($attendance->status, ['hadir', 'terlambat'], true)) {
                return [
                    'duplicate' => true,
                    'message' => $student->name.' sudah tercatat hadir.',
                    'student' => $student->name,
                ];
            }

            $attendance ??= new Attendance([
                'student_id' => $student->id,
                'subject_id' => $data['subject_id'],
                'attendance_date' => $data['attendance_date'],
            ]);
            $attendance->user_id = $request->user()->id;
            $recordedAt = $data['scan_time'] ?? now()->format('H:i');
            $isLate = ! empty($data['late_after']) && $recordedAt > $data['late_after'];
            $attendance->status = $isLate ? 'terlambat' : 'hadir';
            $attendance->method = 'qr';
            $attendance->recorded_at = $recordedAt.':00';
            $attendance->late_after = $data['late_after'] ?? null;
            $attendance->note = $isLate ? 'Scan QR Kokarde — Terlambat' : 'Scan QR Kokarde';
            $attendance->save();

            return [
                'duplicate' => false,
                'message' => $student->name.' berhasil dicatat '.($isLate ? 'terlambat.' : 'hadir.'),
                'student' => $student->name,
                'time' => substr($attendance->recorded_at, 0, 5),
                'late' => $isLate,
            ];
        });

        $status = $result['http_status'] ?? 200;
        unset($result['http_status']);

        return response()->json($result, $status);
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        if ($attendance->evidence_path) {
            Storage::disk('public')->delete($attendance->evidence_path);
        }
        $attendance->delete();

        return back()->with('success', 'Catatan kehadiran dihapus.');
    }
}
