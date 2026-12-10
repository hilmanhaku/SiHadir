@extends('layouts.app')
@section('title', $student->exists ? 'Ubah Data Siswa' : 'Tambah Siswa')
@section('content')
<div class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-white p-6">
    <div class="mb-5"><h2 class="text-xl font-extrabold">{{ $student->exists ? 'Ubah data siswa' : 'Tambah siswa' }}</h2><p class="mt-1 text-sm text-slate-500">Token kartu QR dibuat otomatis saat data disimpan.</p></div>
    <form method="post" enctype="multipart/form-data" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}" class="grid gap-4 sm:grid-cols-2">
        @csrf @if($student->exists) @method('put') @endif
        <label class="text-sm font-semibold">NIS<input name="nis" value="{{ old('nis', $student->nis) }}" required class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2 font-normal"></label>
        <label class="text-sm font-semibold">Jenis kelamin<select name="gender" required class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2 font-normal"><option value="L" @selected(old('gender', $student->gender) === 'L')>Laki-laki</option><option value="P" @selected(old('gender', $student->gender) === 'P')>Perempuan</option></select></label>
        <label class="text-sm font-semibold sm:col-span-2">Nama lengkap<input name="name" value="{{ old('name', $student->name) }}" required class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2 font-normal"></label>
        <label class="text-sm font-semibold">Kelas<select name="classroom_id" required class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2 font-normal"><option value="">Pilih kelas</option>@foreach($classrooms as $classroom)<option value="{{ $classroom->id }}" @selected(old('classroom_id', $student->classroom_id) == $classroom->id)>{{ $classroom->name }}</option>@endforeach</select></label>
        <label class="text-sm font-semibold">No. HP wali<input name="guardian_phone" value="{{ old('guardian_phone', $student->guardian_phone) }}" placeholder="62812..." class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2 font-normal"></label>
        <label class="text-sm font-semibold sm:col-span-2">Foto siswa (JPG/PNG maks. 2 MB)<input type="file" name="photo" accept="image/*" class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2 font-normal"></label>
        <div class="flex justify-end gap-2 border-t border-slate-100 pt-4 sm:col-span-2"><a href="{{ route('students.index') }}" class="rounded-xl border px-4 py-2 text-sm">Batal</a><button class="rounded-xl bg-blue-600 px-5 py-2 text-sm font-bold text-white">Simpan data</button></div>
    </form>
</div>
@endsection
