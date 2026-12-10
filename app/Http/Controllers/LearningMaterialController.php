<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\LearningMaterial;
use App\Models\MaterialCategory;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LearningMaterialController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'material_category_id' => ['nullable', 'exists:material_categories,id'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $materials = LearningMaterial::with(['subject', 'classroom', 'category', 'user'])
            ->when(! empty($filters['subject_id']), fn ($query) => $query->where('subject_id', $filters['subject_id']))
            ->when(! empty($filters['classroom_id']), fn ($query) => $query->where('classroom_id', $filters['classroom_id']))
            ->when(! empty($filters['material_category_id']), fn ($query) => $query->where('material_category_id', $filters['material_category_id']))
            ->when(! empty($filters['q']), fn ($query) => $query->where('title', 'like', '%'.$filters['q'].'%'))
            ->latest()->paginate(15)->withQueryString();

        return view('materials.index', [
            'materials' => $materials,
            'subjects' => Subject::orderBy('name')->get(),
            'classrooms' => Classroom::orderBy('name')->get(),
            'categories' => MaterialCategory::orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'material_category_id' => ['required', 'exists:material_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png', 'max:10240'],
            'is_published' => ['nullable', Rule::in(['0', '1'])],
            'accepts_submissions' => ['nullable', Rule::in(['0', '1'])],
            'submission_deadline' => ['nullable', 'date'],
        ]);
        $file = $request->file('file');
        LearningMaterial::create([
            'subject_id' => $data['subject_id'],
            'classroom_id' => $data['classroom_id'],
            'material_category_id' => $data['material_category_id'],
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'file_path' => $file->store('learning-materials', 'public'),
            'file_name' => $file->getClientOriginalName(),
            'file_type' => strtolower($file->getClientOriginalExtension()),
            'file_size' => $file->getSize(),
            'is_published' => $request->boolean('is_published'),
            'accepts_submissions' => $request->boolean('accepts_submissions'),
            'submission_deadline' => $data['submission_deadline'] ?? null,
        ]);

        return back()->with('success', 'Materi pembelajaran berhasil diunggah.');
    }

    public function update(Request $request, LearningMaterial $material): RedirectResponse
    {
        $data = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'material_category_id' => ['required', 'exists:material_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png', 'max:10240'],
            'is_published' => ['nullable', Rule::in(['0', '1'])],
            'accepts_submissions' => ['nullable', Rule::in(['0', '1'])],
            'submission_deadline' => ['nullable', 'date'],
        ]);
        $oldFilePath = $material->file_path;
        $material->fill([
            'subject_id' => $data['subject_id'],
            'classroom_id' => $data['classroom_id'],
            'material_category_id' => $data['material_category_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'is_published' => $request->boolean('is_published'),
            'accepts_submissions' => $request->boolean('accepts_submissions'),
            'submission_deadline' => $data['submission_deadline'] ?? null,
        ]);
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $material->file_path = $file->store('learning-materials', 'public');
            $material->file_name = $file->getClientOriginalName();
            $material->file_type = strtolower($file->getClientOriginalExtension());
            $material->file_size = $file->getSize();
        }
        $material->save();
        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($oldFilePath);
        }

        return back()->with('success', 'Materi pembelajaran berhasil diperbarui.');
    }

    public function destroy(LearningMaterial $material): RedirectResponse
    {
        Storage::disk('public')->delete($material->file_path);
        $material->delete();

        return back()->with('success', 'Materi pembelajaran berhasil dihapus.');
    }

    public function download(Request $request, LearningMaterial $material): StreamedResponse
    {
        abort_if($request->user()->isStudent() && ! $material->is_published, 404);
        abort_if(
            $request->user()->isStudent()
            && $material->classroom_id !== null
            && $material->classroom_id !== $request->user()->student->classroom_id,
            404
        );
        abort_unless(Storage::disk('public')->exists($material->file_path), 404);

        return Storage::disk('public')->download($material->file_path, $material->file_name);
    }

    public function report(Request $request): View
    {
        $filters = $request->validate([
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'material_category_id' => ['nullable', 'exists:material_categories,id'],
        ]);
        $materials = LearningMaterial::with(['subject', 'classroom', 'category', 'user'])
            ->when(! empty($filters['subject_id']), fn ($query) => $query->where('subject_id', $filters['subject_id']))
            ->when(! empty($filters['classroom_id']), fn ($query) => $query->where('classroom_id', $filters['classroom_id']))
            ->when(! empty($filters['material_category_id']), fn ($query) => $query->where('material_category_id', $filters['material_category_id']))
            ->orderBy('title')->get();

        return view('materials.report', [
            'materials' => $materials,
            'filters' => $filters,
            'subjects' => Subject::orderBy('name')->get(),
            'classrooms' => Classroom::orderBy('name')->get(),
            'categories' => MaterialCategory::orderBy('name')->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:material_categories,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
        MaterialCategory::create($data);

        return back()->with('success', 'Kategori materi berhasil ditambahkan.');
    }

    public function destroyCategory(MaterialCategory $category): RedirectResponse
    {
        if ($category->learningMaterials()->exists()) {
            return back()->withErrors(['category' => 'Kategori yang masih digunakan tidak dapat dihapus.']);
        }
        $category->delete();

        return back()->with('success', 'Kategori materi berhasil dihapus.');
    }
}
