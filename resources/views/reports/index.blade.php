@extends('layouts.app')
@section('title', 'Rekap Kehadiran')
@section('content')
<section class="no-print flex flex-wrap items-center justify-between gap-3"><div><h2 class="text-xl font-extrabold">Rekapitulasi kehadiran</h2><p class="mt-1 text-sm text-slate-500">Filter laporan berdasarkan kelas, mata pelajaran, dan periode.</p></div><button onclick="window.print()" class="rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-rose-700"><i class="fa-solid fa-print mr-2"></i>Cetak / Simpan PDF</button></section>
<form method="get" class="no-print grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-4">
    <select name="classroom_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Semua kelas</option>@foreach($classrooms as $classroom)<option value="{{ $classroom->id }}" @selected(($filters['classroom_id'] ?? '') == $classroom->id)>{{ $classroom->name }}</option>@endforeach</select>
    <select name="subject_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Semua mapel</option>@foreach($subjects as $subject)<option value="{{ $subject->id }}" @selected(($filters['subject_id'] ?? '') == $subject->id)>{{ $subject->name }}</option>@endforeach</select>
    <input type="month" name="month" value="{{ $filters['month'] }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
    <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Tampilkan rekap</button>
</form>
<section id="report" class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="border-b border-slate-200 p-6 text-center"><h2 class="text-lg font-extrabold uppercase">Laporan Rekapitulasi Kehadiran Siswa</h2><p class="mt-1 text-sm font-semibold">SiHadir · Periode {{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $filters['month'])->translatedFormat('F Y') }}</p><p class="text-xs text-slate-500">{{ !empty($filters['classroom_id']) ? $classrooms->firstWhere('id', $filters['classroom_id'])?->name : 'Semua kelas' }} · {{ !empty($filters['subject_id']) ? $subjects->firstWhere('id', $filters['subject_id'])?->name : 'Semua mata pelajaran' }}</p></div>
    <div class="overflow-x-auto"><table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">No</th><th class="px-4 py-3">NIS</th><th class="px-4 py-3">Nama siswa</th><th class="px-4 py-3">Kelas</th><th class="px-4 py-3 text-center">Hadir</th><th class="px-4 py-3 text-center">Terlambat</th><th class="px-4 py-3 text-center">Izin</th><th class="px-4 py-3 text-center">Sakit</th><th class="px-4 py-3 text-center">Alpa</th><th class="px-4 py-3 text-center">% hadir</th></tr></thead>
        <tbody class="divide-y divide-slate-100">@forelse($students as $index => $student)
            @php($rowCounts = $student->attendance_counts)
            @php($total = array_sum($rowCounts))
            @php($percentage = $total ? round(($rowCounts['hadir'] + $rowCounts['terlambat']) / $total * 100) : 0)
            <tr><td class="px-4 py-3">{{ $index + 1 }}</td><td class="px-4 py-3 font-mono">{{ $student->nis }}</td><td class="px-4 py-3 font-semibold">{{ $student->name }}</td><td class="px-4 py-3">{{ $student->classroom->name }}</td><td class="px-4 py-3 text-center font-bold text-emerald-700">{{ $rowCounts['hadir'] }}</td><td class="px-4 py-3 text-center font-bold text-amber-700">{{ $rowCounts['terlambat'] }}</td><td class="px-4 py-3 text-center text-amber-700">{{ $rowCounts['izin'] }}</td><td class="px-4 py-3 text-center text-sky-700">{{ $rowCounts['sakit'] }}</td><td class="px-4 py-3 text-center text-rose-700">{{ $rowCounts['alpa'] }}</td><td class="px-4 py-3 text-center font-bold">{{ $total ? "$percentage%" : '-' }}</td></tr>
        @empty<tr><td colspan="10" class="px-4 py-10 text-center text-slate-500">Data siswa belum tersedia untuk rekap ini.</td></tr>@endforelse</tbody>
    </table></div>
    <div class="hidden justify-end p-8 text-center text-sm sm:flex"><div>{{ now()->translatedFormat('d F Y') }}<p class="mb-16">Administrator / Guru</p><p class="font-bold underline">{{ auth()->user()->name }}</p></div></div>
</section>
@endsection
