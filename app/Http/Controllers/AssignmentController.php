<?php

namespace App\Http\Controllers;

use App\Models\AssignmentSubmission;
use App\Models\Grade;
use App\Models\LearningMaterial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $materials = LearningMaterial::with(['subject', 'category'])
            ->where('accepts_submissions', true)
            ->when($request->user()->isStudent(), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->whereNull('classroom_id')
                        ->orWhere('classroom_id', $request->user()->student->classroom_id);
                });
            })->latest()->get();
        $submissions = AssignmentSubmission::with(['material.subject', 'student.classroom'])
            ->when($request->filled('material_id'), fn ($query) => $query->where('learning_material_id', $request->integer('material_id')))
            ->latest('submitted_at')->get();

        return view('assignments.index', ['materials' => $materials, 'submissions' => $submissions]);
    }

    public function store(Request $request, LearningMaterial $material): RedirectResponse
    {
        abort_unless($material->accepts_submissions && $material->is_published, 404);
        abort_if(
            $request->user()->isStudent()
            && $material->classroom_id !== null
            && $material->classroom_id !== $request->user()->student->classroom_id,
            404
        );
        abort_if($material->submission_deadline && now()->gt($material->submission_deadline), 422, 'Batas waktu pengumpulan tugas telah berakhir.');
        $data = $request->validate([
            'link' => ['nullable', 'url', 'max:2048'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png', 'max:10240'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap'])],
            'academic_year' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
        ], ['link.required' => 'Isi tautan atau unggah berkas tugas.']);
        if (! $request->filled('link') && ! $request->hasFile('file')) {
            return back()->withErrors(['link' => 'Isi tautan atau unggah berkas tugas.'])->withInput();
        }
        $student = $request->user()->student;
        $submission = AssignmentSubmission::where('learning_material_id', $material->id)->where('student_id', $student->id)->first() ?? new AssignmentSubmission([
            'learning_material_id' => $material->id,
            'student_id' => $student->id,
        ]);
        $oldFilePath = $submission->file_path;
        $submission->fill([
            'semester' => $data['semester'],
            'academic_year' => $data['academic_year'],
            'link' => $data['link'] ?? null,
            'notes' => $data['notes'] ?? null,
            'submitted_at' => now(),
        ]);
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $submission->file_path = $file->store('assignment-submissions', 'public');
            $submission->file_name = $file->getClientOriginalName();
        }
        $submission->save();
        if ($request->hasFile('file') && $oldFilePath) {
            Storage::disk('public')->delete($oldFilePath);
        }

        return back()->with('success', 'Tugas berhasil dikumpulkan.');
    }

    public function grade(Request $request, AssignmentSubmission $submission): RedirectResponse
    {
        $data = $request->validate([
            'score' => ['required', 'numeric', 'between:0,100'],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);
        DB::transaction(function () use ($submission, $data) {
            $submission->update([
                'score' => $data['score'],
                'feedback' => $data['feedback'] ?? null,
                'graded_at' => now(),
            ]);
            $average = AssignmentSubmission::whereHas('material', fn ($query) => $query->where('subject_id', $submission->material->subject_id))
                ->where('student_id', $submission->student_id)
                ->where('semester', $submission->semester)
                ->where('academic_year', $submission->academic_year)
                ->whereNotNull('score')->avg('score');
            if ($average !== null) {
                $grade = Grade::where('student_id', $submission->student_id)
                    ->where('subject_id', $submission->material->subject_id)
                    ->where('semester', $submission->semester)
                    ->where('academic_year', $submission->academic_year)->first();
                if ($grade) {
                    $grade->assignment_score = round($average, 2);
                    $grade->final_score = round(($grade->daily_score * .30) + ($grade->assignment_score * .30) + ($grade->exam_score * .40), 2);
                    $grade->predicate = match (true) {
                        $grade->final_score >= 90 => 'A',
                        $grade->final_score >= 80 => 'B',
                        $grade->final_score >= 70 => 'C',
                        default => 'D',
                    };
                    $grade->save();
                }
            }
        });

        return back()->with('success', 'Nilai tugas disimpan dan disinkronkan ke nilai hasil belajar.');
    }

    public function download(Request $request, AssignmentSubmission $submission)
    {
        abort_if($request->user()->isStudent() && $submission->student_id !== $request->user()->student_id, 403);
        abort_unless($submission->file_path && Storage::disk('public')->exists($submission->file_path), 404);

        return Storage::disk('public')->download($submission->file_path, $submission->file_name);
    }
}
