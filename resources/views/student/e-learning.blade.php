@extends('layouts.app')
@section('title', 'E-Learning')
@section('content')
<section class="rounded-2xl bg-gradient-to-r from-blue-950 to-blue-700 p-6 text-white">
    <p class="text-xs text-blue-200">Portal siswa</p>
    <h2 class="mt-1 text-2xl font-extrabold">E-Learning</h2>
    <p class="mt-1 text-sm text-blue-100">{{ $student->name }} · {{ $student->nis }} · {{ $student->classroom->name }}</p>
</section>

<section class="rounded-2xl border border-slate-200 bg-white p-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="font-bold">Jadwal mata pelajaran</h3>
            <p class="mt-1 text-xs text-slate-500">Jadwal pelajaran untuk kelas {{ $student->classroom->name }}.</p>
        </div>
        <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-bold text-violet-700">{{ $schedules->flatten()->count() }} sesi</span>
    </div>

    <div class="mt-5 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
        @forelse($schedules as $day => $daySchedules)
            <article class="rounded-xl border border-slate-200 p-4">
                <h4 class="font-bold text-slate-800">{{ ['1' => 'Senin', '2' => 'Selasa', '3' => 'Rabu', '4' => 'Kamis', '5' => 'Jumat', '6' => 'Sabtu', '7' => 'Minggu'][$day] }}</h4>
                <div class="mt-3 divide-y">
                    @foreach($daySchedules as $schedule)
                        <div class="py-3 first:pt-0 last:pb-0">
                            <p class="text-sm font-semibold">{{ $schedule->subject->name }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }} · {{ $schedule->room ?: 'Ruangan belum ditentukan' }}</p>
                            <p class="mt-1 text-xs text-slate-400">{{ $schedule->user?->name ?: 'Guru belum ditentukan' }}</p>
                        </div>
                    @endforeach
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">Belum ada jadwal mata pelajaran untuk kelas Anda.</p>
        @endforelse
    </div>
</section>

<section class="rounded-2xl border border-slate-200 bg-white p-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="font-bold">Materi pembelajaran</h3>
            <p class="mt-1 text-xs text-slate-500">Unduh materi dan kumpulkan tugas yang tersedia untuk kelas Anda.</p>
        </div>
        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">{{ $materials->count() }} materi</span>
    </div>

    <div class="mt-5 grid gap-4 lg:grid-cols-2">
        @forelse($materials as $material)
            @php($submission = $submissions->get($material->id))
            <article class="rounded-2xl border border-slate-200 p-4">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <p class="text-xs font-semibold text-blue-600">{{ $material->subject->name }} · {{ $material->category->name }}</p>
                        <h4 class="mt-1 font-bold">{{ $material->title }}</h4>
                    </div>
                    @if($material->accepts_submissions)
                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold text-amber-700">TUGAS</span>
                    @endif
                </div>
                <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ $material->description ?: 'Tanpa deskripsi.' }}</p>

                <a href="{{ route('student.materials.download', $material) }}" class="mt-4 inline-flex rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700">
                    <i class="fa-solid fa-download mr-1"></i>Unduh {{ strtoupper($material->file_type) }}
                </a>

                @if($material->accepts_submissions)
                    @if($submission)
                        <div class="mt-4 rounded-xl border border-emerald-100 bg-emerald-50 p-3 text-xs text-emerald-800">
                            <p class="font-bold"><i class="fa-solid fa-circle-check mr-1"></i>Tugas sudah dikumpulkan</p>
                            <p class="mt-1">Dikirim {{ $submission->submitted_at->translatedFormat('d M Y H:i') }}@if($submission->score !== null) · Nilai {{ $submission->score }}@endif</p>
                            @if($submission->feedback)<p class="mt-1">Catatan: {{ $submission->feedback }}</p>@endif
                        </div>
                    @else
                        <details class="mt-4 rounded-xl bg-slate-50 p-3">
                            <summary class="cursor-pointer text-xs font-bold text-emerald-700">Kumpulkan tugas</summary>
                            <form method="post" action="{{ route('student.assignments.store', $material) }}" enctype="multipart/form-data" class="mt-3 space-y-2">
                                @csrf
                                <input type="url" name="link" placeholder="Tautan tugas (opsional)" class="w-full rounded-lg border px-2 py-2 text-xs">
                                <input type="file" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.jpg,.jpeg,.png" class="w-full text-xs">
                                <input name="notes" maxlength="2000" placeholder="Catatan" class="w-full rounded-lg border px-2 py-2 text-xs">
                                <div class="grid grid-cols-2 gap-2">
                                    <select name="semester" required class="rounded-lg border px-2 py-2 text-xs"><option>Ganjil</option><option>Genap</option></select>
                                    <input name="academic_year" value="2026/2027" pattern="\d{4}/\d{4}" required class="rounded-lg border px-2 py-2 text-xs">
                                </div>
                                <button class="w-full rounded-lg bg-emerald-600 py-2 text-xs font-bold text-white">Kirim tugas</button>
                            </form>
                            @if($material->submission_deadline)
                                <p class="mt-2 text-[10px] text-slate-500">Batas: {{ $material->submission_deadline->translatedFormat('d M Y H:i') }}</p>
                            @endif
                        </details>
                    @endif
                @endif
            </article>
        @empty
            <p class="col-span-full rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">Belum ada materi yang dipublikasikan untuk kelas Anda.</p>
        @endforelse
    </div>
</section>
@endsection
