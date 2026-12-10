<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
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

        return view('dashboard', [
            'studentCount' => Student::count(),
            'classroomCount' => Classroom::count(),
            'todayCount' => (clone $todayRecords)->count(),
            'counts' => $counts,
            'recent' => Attendance::with(['student.classroom', 'subject', 'user'])
                ->whereDate('attendance_date', $today)->latest('recorded_at')->limit(8)->get(),
            'trend' => $trend,
        ]);
    }
}
