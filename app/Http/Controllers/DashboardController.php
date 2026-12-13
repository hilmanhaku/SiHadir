<?php

namespace App\Http\Controllers;

use App\Models\AccountRequest;
use App\Models\Announcement;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\ClassSchedule;
use App\Models\Student;
use App\Models\TeachingJournal;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = now()->toDateString();
        $todayRecords = Attendance::whereDate('attendance_date', $today);
        $counts = (clone $todayRecords)->selectRaw('status, count(*) as total')->groupBy('status')
            ->pluck('total', 'status');
        $studentCount = Student::count();
        $todayPresent = (clone $todayRecords)->whereIn('status', ['hadir', 'terlambat'])->distinct('student_id')->count('student_id');
        $qrTodayCount = (clone $todayRecords)->whereIn('status', ['hadir', 'terlambat'])->where('method', 'qr')->count();
        $days = collect(range(6, 0))->map(fn (int $offset) => Carbon::today()->subDays($offset));
        $trend = $days->map(function (Carbon $day) {
            $counts = Attendance::whereDate('attendance_date', $day)->selectRaw('status, count(*) as total')
                ->groupBy('status')->pluck('total', 'status');

            return [
                'label' => $day->translatedFormat('D d/m'),
                'hadir' => (int) $counts->get('hadir', 0),
                'izin' => (int) $counts->get('izin', 0),
                'sakit' => (int) $counts->get('sakit', 0),
                'alpa' => (int) $counts->get('alpa', 0),
            ];
        });
        $composition = Attendance::where('attendance_date', '>=', Carbon::today()->subDays(29))
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $compositionTotal = (int) $composition->sum();
        $compositionPercentages = collect(['hadir', 'izin', 'sakit', 'alpa'])->mapWithKeys(function (string $status) use ($composition, $compositionTotal) {
            return [$status => $compositionTotal ? round(((int) $composition->get($status, 0) / $compositionTotal) * 100, 1) : 0];
        });
        $compositionChartData = collect(['hadir', 'izin', 'sakit', 'alpa'])
            ->map(fn (string $status) => (int) $composition->get($status, 0))
            ->values()
            ->all();
        $riskStudents = Student::with(['classroom', 'attendances' => function ($query) {
            $query->where('attendance_date', '>=', Carbon::today()->subDays(29));
        }])->get()->map(function (Student $student) {
            $total = $student->attendances->count();
            $present = $student->attendances->whereIn('status', ['hadir', 'terlambat'])->count();
            $alpa = $student->attendances->where('status', 'alpa')->count();
            $percentage = $total ? round(($present / $total) * 100) : 0;

            return [
                'student' => $student,
                'alpa' => $alpa,
                'percentage' => $percentage,
                'risk' => $total > 0 && ($percentage < 75 || $alpa >= 3),
            ];
        })->where('risk', true)->sortBy([
            ['percentage', 'asc'],
            ['alpa', 'desc'],
        ])->take(8)->values();

        $userId = auth()->id();
        $todayDayOfWeek = now()->dayOfWeekIso;

        return view('dashboard', [
            'studentCount' => $studentCount,
            'teacherCount' => User::where('role', 'guru')->count(),
            'classroomCount' => Classroom::count(),
            'pendingAccountRequestsCount' => AccountRequest::where('status', 'pending')->count(),
            'teacherSchedulesTodayCount' => ClassSchedule::where('day_of_week', $todayDayOfWeek)
                ->where('user_id', $userId)
                ->count(),
            'ungradedSubmissionsCount' => AssignmentSubmission::whereNull('graded_at')
                ->whereHas('material', fn ($query) => $query->where('user_id', $userId))
                ->count(),
            'teacherJournalThisMonthCount' => TeachingJournal::where('user_id', $userId)
                ->whereMonth('journal_date', now()->month)
                ->whereYear('journal_date', now()->year)
                ->count(),
            'todayCount' => (clone $todayRecords)->count(),
            'todayPresent' => $todayPresent,
            'todayAttendancePercentage' => $studentCount ? round(($todayPresent / $studentCount) * 100, 1) : 0,
            'qrTodayCount' => $qrTodayCount,
            'counts' => $counts,
            'recent' => Attendance::with(['student.classroom', 'subject', 'user'])
                ->whereDate('attendance_date', $today)->latest('recorded_at')->limit(8)->get(),
            'trend' => $trend,
            'composition' => $composition,
            'compositionPercentages' => $compositionPercentages,
            'compositionChartData' => $compositionChartData,
            'compositionTotal' => $compositionTotal,
            'riskStudents' => $riskStudents,
            'announcements' => Announcement::with('user')->where('is_published', true)
                ->where('published_at', '<=', now())
                ->where(function ($query) {
                    $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
                })->latest('published_at')->limit(3)->get(),
            'schedules' => ClassSchedule::with(['classroom', 'subject', 'user'])
                ->where('day_of_week', $todayDayOfWeek)->orderBy('start_time')->limit(6)->get(),
        ]);
    }
}
