@extends('layouts.app')
@section('title', 'Laporan Hasil Belajar')
@section('content')
<section class="no-print flex justify-end"><button onclick="window.print()" class="rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white"><i class="fa-solid fa-print mr-2"></i>Cetak / Simpan PDF</button></section>
<section class="rounded-2xl border border-slate-200 bg-white p-6">
    <div class="border-b border-slate-200 pb-5 text-center"><h2 class="text-xl font-extrabold uppercase">Laporan Hasil Belajar Siswa</h2><p class="mt-1 text-sm font-semibold">{{ $classroom->name }} · {{ $subject->name }}</p><p class="text-xs text-slate-500">Semester {{ $filters['semester'] }} · Tahun Pelajaran {{ $filters['academic_year'] }}</p></div>
    <div class="mt-5 overflow-x-auto"><table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-3 py-3">No</th><th class="px-3 py-3">NIS</th><th class="px-3 py-3">Nama siswa</th><th class="px-3 py-3 text-center">Harian</th><th class="px-3 py-3 text-center">Tugas</th><th class="px-3 py-3 text-center">Ujian</th><th class="px-3 py-3 text-center">Nilai akhir</th><th class="px-3 py-3 text-center">Predikat</th></tr></thead>
        <tbody class="divide-y">@foreach($students as $index => $student)
            @php($grade = $student->grades->first())
            <tr><td class="px-3 py-3">{{ $index + 1 }}</td><td class="px-3 py-3 font-mono">{{ $student->nis }}</td><td class="px-3 py-3 font-semibold">{{ $student->name }}</td><td class="px-3 py-3 text-center">{{ $grade?->daily_score ?? '-' }}</td><td class="px-3 py-3 text-center">{{ $grade?->assignment_score ?? '-' }}</td><td class="px-3 py-3 text-center">{{ $grade?->exam_score ?? '-' }}</td><td class="px-3 py-3 text-center font-bold">{{ $grade?->final_score ?? '-' }}</td><td class="px-3 py-3 text-center font-bold">{{ $grade?->predicate ?? '-' }}</td></tr>
        @endforeach</tbody>
    </table></div>
    <div class="mt-10 flex justify-end text-sm"><div class="text-center">{{ now()->translatedFormat('d F Y') }}<p class="mb-16">Guru Mata Pelajaran</p><p class="font-bold underline">{{ auth()->user()->name }}</p></div></div>
</section>
@endsection
