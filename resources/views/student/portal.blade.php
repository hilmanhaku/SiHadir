@extends('layouts.app')
@section('title', 'Portal Siswa')
@section('content')
<section class="rounded-2xl bg-gradient-to-r from-blue-950 to-blue-700 p-6 text-white">
    <div class="flex flex-wrap items-center justify-between gap-4"><div><p class="text-xs text-blue-200">Portal siswa</p><h2 class="mt-1 text-2xl font-extrabold">Halo, {{ $student->name }}!</h2><p class="mt-1 text-sm text-blue-100">{{ $student->nis }} · {{ $student->classroom->name }}</p></div><div class="flex flex-wrap gap-2"><a href="{{ route('student.e-learning') }}" class="rounded-xl bg-indigo-500 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-600"><i class="fa-solid fa-book-bookmark mr-2"></i>E-Learning</a><a href="{{ route('student.report-card') }}" class="rounded-xl border border-white/30 bg-white/10 px-4 py-2.5 text-sm font-bold text-white"><i class="fa-solid fa-graduation-cap mr-2"></i>Lihat Rapor</a><a href="{{ route('student.qr') }}" class="rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-blue-700"><i class="fa-solid fa-qrcode mr-2"></i>Tampilkan QR Absen</a><a href="{{ route('student.attendance') }}" class="rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-600"><i class="fa-solid fa-user-check mr-2"></i>Absen Manual</a></div></div>
</section>
<section class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
    <h3 class="font-bold"><i class="fa-solid fa-bullhorn mr-2 text-amber-500"></i>Pengumuman Sekolah &amp; Berita</h3>
    <div class="mt-3 grid gap-3 md:grid-cols-2">@forelse($announcements as $announcement)<article class="rounded-xl bg-white p-4">@if($announcement->image_path)<img src="{{ Storage::disk('public')->url($announcement->image_path) }}" alt="{{ $announcement->title }}" class="mb-3 max-h-72 w-full rounded-xl object-contain">@endif<h4 class="font-bold">{{ $announcement->title }}</h4><p class="mt-1 text-sm text-slate-600">{{ $announcement->content }}</p>@if($announcement->link)<a href="{{ $announcement->link }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex text-xs font-bold text-blue-700"><i class="fa-solid fa-arrow-up-right-from-square mr-1"></i>Baca berita selengkapnya</a>@endif<p class="mt-2 text-[10px] text-slate-400">{{ $announcement->published_at->translatedFormat('d M Y H:i') }}</p></article>@empty<p class="text-sm text-slate-500">Belum ada pengumuman atau berita aktif.</p>@endforelse</div>
</section>
<section class="grid gap-4 sm:grid-cols-4">
    @foreach(['hadir' => ['Hadir', 'emerald'], 'izin' => ['Izin', 'amber'], 'sakit' => ['Sakit', 'sky'], 'alpa' => ['Alpa', 'rose']] as $status => [$label, $color])
        <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs font-medium text-slate-500">{{ $label }}</p><p class="mt-1 text-2xl font-extrabold text-{{ $color }}-600">{{ $attendanceSummary->get($status, 0) }}</p></div>
    @endforeach
</section>
<section class="grid gap-5 lg:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 lg:col-span-2">
        <h3 class="font-bold">Grafik Kehadiran 7 Hari Terakhir</h3>
        <p class="mt-1 text-xs text-slate-500">Riwayat kehadiran pribadi Anda per hari.</p>
        <div class="mt-4 h-64"><canvas id="studentAttendanceChart"></canvas></div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <h3 class="font-bold">Komposisi Kehadiran 30 Hari</h3>
        <p class="mt-1 text-xs text-slate-500">Persentase status kehadiran Anda.</p>
        <div class="relative mt-4 h-48">
            <canvas id="studentAttendanceCompositionChart"></canvas>
            <div class="pointer-events-none absolute inset-0 flex items-center justify-center text-center">
                <div><p class="font-heading text-xl font-extrabold text-slate-900">{{ $attendanceCompositionPercentages->get('hadir') }}%</p><p class="text-[10px] font-bold uppercase text-slate-400">Rata-rata Hadir</p></div>
            </div>
        </div>
        <div class="mt-3 grid grid-cols-2 gap-2 border-t border-slate-100 pt-3 text-xs">
            @foreach(['hadir' => 'emerald', 'izin' => 'amber', 'sakit' => 'sky', 'alpa' => 'rose'] as $status => $color)
                <div class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-{{ $color }}-500"></span><span class="capitalize">{{ $status }}</span> ({{ $attendanceCompositionPercentages->get($status) }}%)</div>
            @endforeach
        </div>
    </div>
</section>
<section class="rounded-2xl border border-slate-200 bg-white p-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="font-bold">Jadwal Pelajaran Hari Ini</h3>
            <p class="mt-1 text-xs text-slate-500">{{ now()->translatedFormat('l, d F Y') }} · {{ $student->classroom->name }}</p>
        </div>
        <a href="{{ route('student.e-learning') }}" class="text-xs font-bold text-blue-700">Lihat jadwal lengkap</a>
    </div>
    <div class="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
        @forelse($todaySchedules as $schedule)
            <article class="rounded-xl border border-slate-100 p-4">
                <p class="font-bold">{{ $schedule->subject->name }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }} · {{ $schedule->room ?: 'Ruangan belum ditentukan' }}</p>
                <p class="mt-1 text-xs text-slate-400">{{ $schedule->user?->name ?: 'Guru belum ditentukan' }}</p>
            </article>
        @empty
            <p class="col-span-full rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">Tidak ada jadwal pelajaran hari ini.</p>
        @endforelse
    </div>
</section>
<section>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <h3 class="font-bold">Rekap kehadiran terbaru</h3>
        <div class="mt-4 overflow-x-auto"><table class="w-full text-left text-sm"><thead class="text-xs uppercase text-slate-500"><tr><th class="py-2">Tanggal</th><th class="py-2">Mapel</th><th class="py-2">Status</th><th class="py-2">Waktu</th></tr></thead><tbody class="divide-y">@forelse($attendance as $record)<tr><td class="py-2">{{ $record->attendance_date }}</td><td class="py-2">{{ $record->subject->name }}</td><td class="py-2"><x-status-badge :status="$record->status" /></td><td class="py-2">{{ substr($record->recorded_at ?? '-', 0, 5) }}</td></tr>@empty<tr><td colspan="4" class="py-8 text-center text-slate-500">Belum ada riwayat kehadiran.</td></tr>@endforelse</tbody></table></div>
    </div>
</section>
<section class="rounded-2xl border border-slate-200 bg-white p-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="font-bold">Grafik Nilai Siswa</h3>
            <p class="mt-1 text-xs text-slate-500">Perbandingan nilai harian, tugas, ujian, dan nilai akhir per mata pelajaran.</p>
        </div>
        <a href="{{ route('student.report-card') }}" class="text-xs font-bold text-blue-700">Lihat rapor lengkap</a>
    </div>
    @if($grades->isNotEmpty())
        <div class="mt-4 h-80"><canvas id="studentGradeChart"></canvas></div>
    @else
        <p class="mt-4 rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">Belum ada nilai untuk ditampilkan pada grafik.</p>
    @endif
</section>
<section class="rounded-2xl border border-slate-200 bg-white p-5">
    <h3 class="font-bold">Rekap nilai sendiri</h3>
    <div class="mt-4 overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-3 py-3">Mapel</th><th class="px-3 py-3">Semester</th><th class="px-3 py-3 text-center">Harian</th><th class="px-3 py-3 text-center">Tugas</th><th class="px-3 py-3 text-center">Ujian</th><th class="px-3 py-3 text-center">Nilai akhir</th><th class="px-3 py-3 text-center">Predikat</th></tr></thead><tbody class="divide-y">@forelse($grades as $grade)<tr><td class="px-3 py-3 font-semibold">{{ $grade->subject->name }}</td><td class="px-3 py-3">{{ $grade->semester }} {{ $grade->academic_year }}</td><td class="px-3 py-3 text-center">{{ $grade->daily_score }}</td><td class="px-3 py-3 text-center">{{ $grade->assignment_score }}</td><td class="px-3 py-3 text-center">{{ $grade->exam_score }}</td><td class="px-3 py-3 text-center font-bold">{{ $grade->final_score }}</td><td class="px-3 py-3 text-center font-bold">{{ $grade->predicate }}</td></tr>@empty<tr><td colspan="7" class="px-3 py-8 text-center text-slate-500">Belum ada nilai.</td></tr>@endforelse</tbody></table></div>
</section>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('studentAttendanceChart'), {
    type: 'bar',
    data: {
        labels: @json($attendanceTrend->pluck('label')),
        datasets: [
            { label: 'Hadir', data: @json($attendanceTrend->pluck('hadir')), backgroundColor: '#10b981', borderRadius: 5 },
            { label: 'Izin', data: @json($attendanceTrend->pluck('izin')), backgroundColor: '#f59e0b', borderRadius: 5 },
            { label: 'Sakit', data: @json($attendanceTrend->pluck('sakit')), backgroundColor: '#0ea5e9', borderRadius: 5 },
            { label: 'Alpa', data: @json($attendanceTrend->pluck('alpa')), backgroundColor: '#ef4444', borderRadius: 5 }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { intersect: false, mode: 'index' },
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, padding: 16 } } },
        scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } } }
    }
});
new Chart(document.getElementById('studentAttendanceCompositionChart'), {
    type: 'doughnut',
    data: {
        labels: ['Hadir', 'Izin', 'Sakit', 'Alpa'],
        datasets: [{ data: @json($attendanceCompositionChartData), backgroundColor: ['#10b981', '#f59e0b', '#0ea5e9', '#ef4444'], borderWidth: 0, hoverOffset: 4 }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '72%',
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: (context) => `${context.label}: ${context.parsed} catatan` } } }
    }
});
@if($grades->isNotEmpty())
new Chart(document.getElementById('studentGradeChart'), {
    type: 'bar',
    data: {
        labels: @json($grades->pluck('subject.name')),
        datasets: [
            { label: 'Harian', data: @json($grades->pluck('daily_score')), backgroundColor: '#3b82f6', borderRadius: 5 },
            { label: 'Tugas', data: @json($grades->pluck('assignment_score')), backgroundColor: '#8b5cf6', borderRadius: 5 },
            { label: 'Ujian', data: @json($grades->pluck('exam_score')), backgroundColor: '#f59e0b', borderRadius: 5 },
            { label: 'Nilai Akhir', data: @json($grades->pluck('final_score')), backgroundColor: '#10b981', borderRadius: 5 }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { intersect: false, mode: 'index' },
        plugins: {
            legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, padding: 16 } },
            tooltip: { callbacks: { label: (context) => `${context.dataset.label}: ${context.parsed.y}` } }
        },
        scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, suggestedMax: 100, ticks: { precision: 0 } }
        }
    }
});
@endif
</script>
@endpush
