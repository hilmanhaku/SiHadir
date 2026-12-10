@extends('layouts.app')
@section('title', 'Jurnal Mengajar')
@section('content')
<section class="grid gap-5 lg:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-bold">Catat jurnal mengajar</h2>
        <form method="post" action="{{ route('journals.store') }}" class="mt-4 space-y-3">@csrf
            <select name="classroom_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Pilih kelas</option>@foreach($classrooms as $classroom)<option value="{{ $classroom->id }}">{{ $classroom->name }}</option>@endforeach</select>
            <select name="subject_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Pilih mata pelajaran</option>@foreach($subjects as $subject)<option value="{{ $subject->id }}">{{ $subject->name }}</option>@endforeach</select>
            <div class="grid grid-cols-2 gap-2"><input type="date" name="journal_date" value="{{ now()->toDateString() }}" required class="rounded-xl border border-slate-200 px-3 py-2 text-sm"><input name="period" required maxlength="50" placeholder="Jam ke-1 – 3" class="rounded-xl border border-slate-200 px-3 py-2 text-sm"></div>
            <input name="topic" required maxlength="255" placeholder="Pokok bahasan" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
            <textarea name="notes" maxlength="5000" rows="4" placeholder="Catatan kejadian / kendala kelas" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"></textarea>
            <p class="rounded-xl bg-slate-50 p-3 text-xs text-slate-500">Ringkasan kehadiran dihitung otomatis berdasarkan data absensi pada tanggal dan mata pelajaran yang dipilih.</p>
            <button class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-bold text-white">Simpan jurnal</button>
        </form>
    </div>
    <div class="lg:col-span-2">
        <div class="mb-4 flex flex-wrap justify-between gap-3">
            <form method="get" class="flex flex-wrap gap-2">
                <select name="classroom_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Semua kelas</option>@foreach($classrooms as $classroom)<option value="{{ $classroom->id }}" @selected(($filters['classroom_id'] ?? '') == $classroom->id)>{{ $classroom->name }}</option>@endforeach</select>
                <input type="date" name="date" value="{{ $filters['date'] ?? '' }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                <button class="rounded-xl bg-slate-900 px-4 text-sm font-semibold text-white">Filter</button>
            </form>
            <a href="{{ route('journals.report', $filters) }}" target="_blank" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-bold text-white"><i class="fa-solid fa-file-pdf mr-1"></i>Cetak laporan PDF</a>
        </div>
        <div class="space-y-3">@forelse($journals as $journal)<article class="rounded-2xl border border-slate-200 bg-white p-5"><div class="flex flex-wrap justify-between gap-2"><span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">{{ $journal->classroom->name }} · {{ $journal->subject->name }}</span><span class="text-xs text-slate-500">{{ $journal->journal_date->translatedFormat('d M Y') }} · Jam {{ $journal->period }}</span></div><h3 class="mt-3 font-bold">{{ $journal->topic }}</h3><p class="mt-1 text-sm text-slate-600">{{ $journal->notes ?: 'Tidak ada catatan tambahan.' }}</p><div class="mt-3 flex justify-between border-t pt-3 text-xs text-slate-500"><span>Guru: {{ $journal->user->name }}</span><span><strong class="text-emerald-600">{{ $journal->present_count }} hadir</strong> · <strong class="text-rose-600">{{ $journal->absent_count }} tidak hadir</strong></span></div></article>@empty<div class="rounded-2xl border border-dashed p-10 text-center text-sm text-slate-500">Belum ada jurnal mengajar.</div>@endforelse</div>
    </div>
</section>
@endsection
