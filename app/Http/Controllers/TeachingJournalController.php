<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\TeachingJournal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeachingJournalController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'date' => ['nullable', 'date'],
        ]);

        return view('journals.index', [
            'journals' => TeachingJournal::with(['classroom', 'subject', 'user'])
                ->when(! empty($filters['classroom_id']), fn ($query) => $query->where('classroom_id', $filters['classroom_id']))
                ->when(! empty($filters['subject_id']), fn ($query) => $query->where('subject_id', $filters['subject_id']))
                ->when(! empty($filters['date']), fn ($query) => $query->whereDate('journal_date', $filters['date']))
                ->latest('journal_date')->latest()->get(),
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
            'journal_date' => ['required', 'date'],
            'period' => ['required', 'string', 'max:50'],
            'topic' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $summary = Attendance::whereDate('attendance_date', $data['journal_date'])
            ->where('subject_id', $data['subject_id'])
            ->whereHas('student', fn ($query) => $query->where('classroom_id', $data['classroom_id']))
            ->selectRaw("sum(case when status in ('hadir', 'terlambat') then 1 else 0 end) as present_count, sum(case when status in ('izin', 'sakit', 'alpa') then 1 else 0 end) as absent_count")
            ->first();
        $data['user_id'] = $request->user()->id;
        $data['present_count'] = (int) ($summary->present_count ?? 0);
        $data['absent_count'] = (int) ($summary->absent_count ?? 0);
        TeachingJournal::updateOrCreate([
            'classroom_id' => $data['classroom_id'],
            'subject_id' => $data['subject_id'],
            'journal_date' => $data['journal_date'],
            'period' => $data['period'],
        ], $data);

        return back()->with('success', 'Jurnal mengajar berhasil disimpan.');
    }

    public function report(Request $request): View
    {
        $filters = $request->validate([
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $journals = TeachingJournal::with(['classroom', 'subject', 'user'])
            ->when(! empty($filters['classroom_id']), fn ($query) => $query->where('classroom_id', $filters['classroom_id']))
            ->when(! empty($filters['subject_id']), fn ($query) => $query->where('subject_id', $filters['subject_id']))
            ->when(! empty($filters['from']), fn ($query) => $query->whereDate('journal_date', '>=', $filters['from']))
            ->when(! empty($filters['to']), fn ($query) => $query->whereDate('journal_date', '<=', $filters['to']))
            ->orderBy('journal_date')->get();

        return view('journals.report', ['journals' => $journals, 'filters' => $filters]);
    }
}
