@extends('layouts.app')
@section('title', 'Data Kelas')
@section('content')
<section class="grid gap-5 lg:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="mb-4 text-lg font-extrabold">Tambah kelas</h2>
        <form method="post" action="{{ route('classrooms.store') }}" class="space-y-3">@csrf
            <label class="block text-sm font-medium">Nama kelas<input name="name" required placeholder="X TJKT 1" class="mt-1 w-full rounded-xl border px-3 py-2"></label>
            <label class="block text-sm font-medium">Tingkat<input name="grade" required placeholder="X" class="mt-1 w-full rounded-xl border px-3 py-2"></label>
            <label class="block text-sm font-medium">Tahun ajaran<input name="school_year" required pattern="\d{4}/\d{4}" placeholder="2026/2027" class="mt-1 w-full rounded-xl border px-3 py-2"></label>
            <label class="block text-sm font-medium">Wali kelas<select name="homeroom_teacher_id" class="mt-1 w-full rounded-xl border px-3 py-2"><option value="">Belum ditentukan</option>@foreach($teachers as $teacher)<option value="{{ $teacher->id }}">{{ $teacher->name }}</option>@endforeach</select></label>
            <button class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-bold text-white">Simpan kelas</button>
        </form>
    </div>
    <div class="space-y-3 lg:col-span-2">
        @forelse($classrooms as $classroom)
        <details class="rounded-2xl border border-slate-200 bg-white p-4" @if($errors->any()) open @endif>
            <summary class="flex cursor-pointer list-none items-center justify-between gap-3"><div><div class="font-bold">{{ $classroom->name }} <span class="ml-1 rounded-lg bg-blue-50 px-2 py-1 text-xs text-blue-700">{{ $classroom->school_year }}</span></div><div class="mt-1 text-xs text-slate-500">{{ $classroom->students_count }} siswa · Wali: {{ $classroom->homeroomTeacher?->name ?? 'Belum ditentukan' }}</div></div><i class="fa-solid fa-pen text-sm text-slate-400"></i></summary>
            <form method="post" action="{{ route('classrooms.update', $classroom) }}" class="mt-4 grid gap-3 border-t pt-4 sm:grid-cols-2">@csrf @method('put')
                <input name="name" value="{{ $classroom->name }}" required class="rounded-xl border px-3 py-2 text-sm">
                <input name="grade" value="{{ $classroom->grade }}" required class="rounded-xl border px-3 py-2 text-sm">
                <input name="school_year" value="{{ $classroom->school_year }}" required class="rounded-xl border px-3 py-2 text-sm">
                <select name="homeroom_teacher_id" class="rounded-xl border px-3 py-2 text-sm"><option value="">Belum ditentukan</option>@foreach($teachers as $teacher)<option value="{{ $teacher->id }}" @selected($classroom->homeroom_teacher_id === $teacher->id)>{{ $teacher->name }}</option>@endforeach</select>
                <button class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white">Simpan perubahan</button>
                <button form="delete-class-{{ $classroom->id }}" class="rounded-xl border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-600">Hapus kelas</button>
            </form>
            <form id="delete-class-{{ $classroom->id }}" method="post" action="{{ route('classrooms.destroy', $classroom) }}" onsubmit="return confirm('Hapus kelas ini? Kelas yang masih memiliki siswa tidak dapat dihapus.')">@csrf @method('delete')</form>
        </details>
        @empty<div class="rounded-2xl border border-dashed p-8 text-center text-sm text-slate-500">Belum ada data kelas.</div>@endforelse
    </div>
</section>
@endsection
