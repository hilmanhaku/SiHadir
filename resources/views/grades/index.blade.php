@extends('layouts.app')
@section('title', 'Penilaian Hasil Belajar')
@section('content')
<section class="flex flex-wrap items-center justify-between gap-3">
    <div><h2 class="text-xl font-extrabold">Penilaian hasil belajar</h2><p class="mt-1 text-sm text-slate-500">Nilai akhir dihitung otomatis: 30% harian + 30% tugas + 40% ujian.</p></div>
    @if($filters['classroom_id'] && $filters['subject_id'])
        <a href="{{ route('grades.report', $filters) }}" target="_blank" class="rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white"><i class="fa-solid fa-file-pdf mr-2"></i>Cetak laporan PDF</a>
    @endif
</section>
<form method="get" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-5">
    <select name="classroom_id" required class="rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Pilih kelas</option>@foreach($classrooms as $classroom)<option value="{{ $classroom->id }}" @selected(($filters['classroom_id'] ?? '') == $classroom->id)>{{ $classroom->name }}</option>@endforeach</select>
    <select name="subject_id" required class="rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Pilih mapel</option>@foreach($subjects as $subject)<option value="{{ $subject->id }}" @selected(($filters['subject_id'] ?? '') == $subject->id)>{{ $subject->name }}</option>@endforeach</select>
    <select name="semester" class="rounded-xl border border-slate-200 px-3 py-2 text-sm"><option @selected($filters['semester'] === 'Ganjil')>Ganjil</option><option @selected($filters['semester'] === 'Genap')>Genap</option></select>
    <input name="academic_year" value="{{ $filters['academic_year'] }}" pattern="\d{4}/\d{4}" required class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
    <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Tampilkan</button>
</form>
@if($filters['classroom_id'] && $filters['subject_id'])
<form method="post" action="{{ route('grades.store') }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @csrf
    <input type="hidden" name="classroom_id" value="{{ $filters['classroom_id'] }}">
    <input type="hidden" name="subject_id" value="{{ $filters['subject_id'] }}">
    <input type="hidden" name="semester" value="{{ $filters['semester'] }}">
    <input type="hidden" name="academic_year" value="{{ $filters['academic_year'] }}">
    <div class="overflow-x-auto"><table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Siswa</th><th class="px-4 py-3">Harian</th><th class="px-4 py-3">Tugas</th><th class="px-4 py-3">Ujian</th><th class="px-4 py-3">Nilai akhir</th><th class="px-4 py-3">Predikat</th><th class="px-4 py-3">Catatan</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
        @foreach($students as $index => $student)
            @php($grade = $student->grades->first())
            <tr>
                <td class="px-4 py-3 font-semibold">{{ $student->name }}<input type="hidden" name="records[{{ $index }}][student_id]" value="{{ $student->id }}"><div class="text-xs font-normal text-slate-400">{{ $student->nis }}</div></td>
                @foreach(['daily_score' => 'Harian', 'assignment_score' => 'Tugas', 'exam_score' => 'Ujian'] as $field => $label)
                    <td class="px-4 py-3"><input type="number" name="records[{{ $index }}][{{ $field }}]" value="{{ old("records.$index.$field", $grade?->$field) }}" min="0" max="100" step="0.01" required class="grade-input w-24 rounded-lg border border-slate-200 px-2 py-2"></td>
                @endforeach
                <td class="px-4 py-3"><span class="final-score font-bold text-blue-700">-</span></td>
                <td class="px-4 py-3"><span class="predicate rounded-full bg-slate-100 px-2 py-1 text-xs font-bold">-</span></td>
                <td class="px-4 py-3"><input name="records[{{ $index }}][notes]" value="{{ old("records.$index.notes", $grade?->notes) }}" maxlength="1000" class="w-48 rounded-lg border border-slate-200 px-2 py-2"></td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
    <div class="flex justify-end border-t p-4"><button class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-bold text-white">Simpan semua nilai</button></div>
</form>
@else
<div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">Pilih kelas, mata pelajaran, semester, dan tahun pelajaran untuk mulai menginput nilai.</div>
@endif
@endsection
@push('scripts')
<script>
document.querySelectorAll('tbody tr').forEach(row => {
    const inputs = [...row.querySelectorAll('.grade-input')];
    const update = () => {
        const values = inputs.map(input => Number(input.value || 0));
        const finalScore = (values[0] * .3) + (values[1] * .3) + (values[2] * .4);
        row.querySelector('.final-score').textContent = inputs.every(input => input.value !== '') ? finalScore.toFixed(2) : '-';
        row.querySelector('.predicate').textContent = !inputs.every(input => input.value !== '') ? '-' : finalScore >= 90 ? 'A' : finalScore >= 80 ? 'B' : finalScore >= 70 ? 'C' : 'D';
    };
    inputs.forEach(input => input.addEventListener('input', update));
    update();
});
</script>
@endpush
