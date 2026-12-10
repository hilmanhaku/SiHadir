@extends('layouts.app')
@section('title', 'Materi Pembelajaran')
@section('content')
<section class="flex flex-wrap items-center justify-between gap-3">
    <div><h2 class="text-xl font-extrabold">Materi pembelajaran digital</h2><p class="mt-1 text-sm text-slate-500">Unggah, kategorikan, dan bagikan materi kepada siswa.</p></div>
    <a href="{{ route('materials.report', $filters) }}" target="_blank" class="rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white"><i class="fa-solid fa-file-pdf mr-2"></i>Cetak daftar PDF</a>
</section>
<section class="grid gap-5 lg:grid-cols-3">
    <div class="space-y-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <h3 class="mb-4 font-bold">Unggah materi</h3>
            <form method="post" action="{{ route('materials.store') }}" enctype="multipart/form-data" class="space-y-3">@csrf
                <select name="subject_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Pilih mata pelajaran</option>@foreach($subjects as $subject)<option value="{{ $subject->id }}">{{ $subject->name }}</option>@endforeach</select>
                <select name="classroom_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Pilih kelas</option>@foreach($classrooms as $classroom)<option value="{{ $classroom->id }}">{{ $classroom->name }}</option>@endforeach</select>
                <select name="material_category_id" required @disabled($categories->isEmpty()) class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select>
                @if($categories->isEmpty())
                    <p class="text-xs text-amber-700">Belum ada kategori. Tambahkan kategori pada bagian di bawah terlebih dahulu.</p>
                @endif
                <input name="title" required maxlength="255" placeholder="Judul materi" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                <textarea name="description" maxlength="2000" placeholder="Deskripsi singkat" rows="3" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"></textarea>
                <input type="file" name="file" required accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.jpg,.jpeg,.png" class="w-full text-xs">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" checked class="rounded"> Publikasikan untuk siswa</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="accepts_submissions" value="1" class="rounded"> Aktifkan pengumpulan tugas</label>
                <label class="block text-xs text-slate-500">Batas pengumpulan<input type="datetime-local" name="submission_deadline" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"></label>
                <button class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-bold text-white">Unggah materi</button>
            </form>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <h3 class="mb-3 font-bold">Kategori</h3>
            <form method="post" action="{{ route('material-categories.store') }}" class="flex gap-2">@csrf<input name="name" required maxlength="100" placeholder="Nama kategori" class="min-w-0 flex-1 rounded-xl border border-slate-200 px-3 py-2 text-sm"><button class="rounded-xl bg-slate-900 px-3 text-sm font-bold text-white">Tambah</button></form>
            <div class="mt-3 space-y-2">@foreach($categories as $category)<div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-sm"><span>{{ $category->name }}</span><form method="post" action="{{ route('material-categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('delete')<button class="text-rose-500"><i class="fa-solid fa-trash"></i></button></form></div>@endforeach</div>
        </div>
    </div>
    <div class="lg:col-span-2">
        <form method="get" class="mb-4 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-5">
            <select name="subject_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Semua mapel</option>@foreach($subjects as $subject)<option value="{{ $subject->id }}" @selected(($filters['subject_id'] ?? '') == $subject->id)>{{ $subject->name }}</option>@endforeach</select>
            <select name="classroom_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Semua kelas</option>@foreach($classrooms as $classroom)<option value="{{ $classroom->id }}" @selected(($filters['classroom_id'] ?? '') == $classroom->id)>{{ $classroom->name }}</option>@endforeach</select>
            <select name="material_category_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(($filters['material_category_id'] ?? '') == $category->id)>{{ $category->name }}</option>@endforeach</select>
            <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul..." class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
            <button class="rounded-xl bg-slate-900 px-3 text-sm font-semibold text-white">Filter</button>
        </form>
        <div class="space-y-3">
            @forelse($materials as $material)
                <article class="rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="flex flex-wrap items-start justify-between gap-3"><div><div class="flex items-center gap-2"><h3 class="font-bold">{{ $material->title }}</h3><span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $material->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $material->is_published ? 'PUBLIK' : 'DRAF' }}</span></div><p class="mt-1 text-xs text-slate-500">{{ $material->subject->name }} · {{ $material->classroom?->name ?? 'Semua kelas' }} · {{ $material->category->name }} · {{ strtoupper($material->file_type) }} · {{ number_format($material->file_size / 1024, 1) }} KB</p><p class="mt-2 text-sm text-slate-600">{{ $material->description ?: 'Tanpa deskripsi.' }}</p></div><div class="flex gap-2"><a href="{{ route('materials.download', $material) }}" class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700"><i class="fa-solid fa-download mr-1"></i>Unduh</a><form method="post" action="{{ route('materials.destroy', $material) }}" onsubmit="return confirm('Hapus materi ini?')">@csrf @method('delete')<button class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700"><i class="fa-solid fa-trash"></i></button></form></div></div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">Belum ada materi pembelajaran.</div>
            @endforelse
        </div>
        <div class="mt-4">{{ $materials->links() }}</div>
    </div>
</section>
@endsection
