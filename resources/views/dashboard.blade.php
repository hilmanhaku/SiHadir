@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php
    $isAdmin = auth()->user()->isAdmin();
    $academicYear = now()->month >= 7
        ? now()->year . '/' . (now()->year + 1)
        : (now()->year - 1) . '/' . now()->year;
@endphp

<!-- Hero Header -->
<section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-indigo-950 to-indigo-800 p-6 text-white shadow-xl shadow-indigo-950/15 sm:p-7">
    <div class="pointer-events-none absolute -right-12 -top-16 h-64 w-64 rounded-full bg-cyan-400/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-20 left-1/3 h-56 w-56 rounded-full bg-indigo-500/25 blur-3xl"></div>

    <div class="relative z-10 flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
        <div class="space-y-2.5">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100 backdrop-blur-sm">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                    {{ now()->translatedFormat('l, d F Y') }}
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-cyan-300/25 bg-cyan-400/15 px-3 py-1 text-xs font-bold text-cyan-100">
                    <i class="fa-solid {{ $isAdmin ? 'fa-shield-halved' : 'fa-chalkboard-user' }}"></i>
                    {{ $isAdmin ? 'Panel Administrator' : 'Portal Guru & Pengajar' }}
                </span>
            </div>

            <div>
                <h2 class="font-heading text-2xl font-extrabold tracking-tight sm:text-3xl">
                    Halo, {{ auth()->user()->name }}!
                </h2>
                <p class="mt-1 max-w-2xl text-xs leading-relaxed text-indigo-100/85 sm:text-sm">
                    @if($isAdmin)
                        Pantau kehadiran siswa secara real-time, kelola jadwal sekolah, dan tinjau siswa yang membutuhkan perhatian khusus.
                    @else
                        Kelola sesi presensi kelas, lengkapi jurnal mengajar harian, dan periksa tugas siswa dalam satu ringkasan cepat.
                    @endif
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if($isAdmin)
                <a href="{{ route('users.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/20 sm:text-sm">
                    <i class="fa-solid fa-users-gear"></i>
                    <span>Pengguna</span>
                    @if($pendingAccountRequestsCount > 0)
                        <span class="rounded-full bg-amber-400 px-2 py-0.5 text-[11px] font-extrabold text-slate-950">{{ $pendingAccountRequestsCount }}</span>
                    @endif
                </a>
                <a href="{{ route('students.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/20 sm:text-sm">
                    <i class="fa-solid fa-id-card"></i>
                    <span>Cetak Kokarde</span>
                </a>
            @else
                <a href="{{ route('journals.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/20 sm:text-sm">
                    <i class="fa-solid fa-book-journal-whills"></i>
                    <span>Jurnal Mengajar</span>
                </a>
                <a href="{{ route('assignments.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/20 sm:text-sm">
                    <i class="fa-solid fa-list-check"></i>
                    <span>Tugas Online</span>
                    @if($ungradedSubmissionsCount > 0)
                        <span class="rounded-full bg-amber-400 px-2 py-0.5 text-[11px] font-extrabold text-slate-950">{{ $ungradedSubmissionsCount }}</span>
                    @endif
                </a>
            @endif
            <a href="{{ route('attendance.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 px-5 py-2.5 text-xs font-bold text-white shadow-lg shadow-emerald-950/30 transition hover:-translate-y-0.5 hover:from-emerald-400 hover:to-teal-400 sm:text-sm">
                <i class="fa-solid fa-qrcode"></i>
                <span>Buka Scanner QR</span>
            </a>
        </div>
    </div>
</section>

<!-- KPI Summary Cards (Above the Fold) -->
<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @if($isAdmin)
        @php
            $kpis = [
                [
                    'label' => 'Total Siswa Aktif',
                    'value' => $studentCount,
                    'badge' => null,
                    'detail' => $teacherCount . ' guru & wali terdaftar',
                    'icon' => 'fa-user-graduate',
                    'iconWrap' => 'bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100',
                    'detailClass' => 'text-slate-500',
                    'route' => route('students.index'),
                ],
                [
                    'label' => 'Total Rombel Kelas',
                    'value' => $classroomCount,
                    'badge' => null,
                    'detail' => 'Tahun Ajaran ' . $academicYear,
                    'icon' => 'fa-school',
                    'iconWrap' => 'bg-sky-50 text-sky-600 ring-1 ring-sky-100',
                    'detailClass' => 'text-slate-500',
                    'route' => route('classrooms.index'),
                ],
                [
                    'label' => 'Hadir Hari Ini',
                    'value' => $todayPresent,
                    'badge' => $todayAttendancePercentage . '%',
                    'detail' => $qrTodayCount . ' tercatat via Scan QR Kokarde',
                    'icon' => 'fa-user-check',
                    'iconWrap' => 'bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100',
                    'detailClass' => 'text-emerald-600',
                    'route' => route('attendance.index', ['date' => now()->toDateString()]),
                ],
                [
                    'label' => 'Belum / Tidak Hadir',
                    'value' => max($studentCount - $todayPresent, 0),
                    'badge' => null,
                    'detail' => $counts->get('izin', 0) . ' Izin · ' . $counts->get('sakit', 0) . ' Sakit · ' . $counts->get('alpa', 0) . ' Alpa',
                    'icon' => 'fa-user-xmark',
                    'iconWrap' => 'bg-rose-50 text-rose-600 ring-1 ring-rose-100',
                    'detailClass' => 'text-rose-600',
                    'route' => route('reports.index'),
                ],
            ];
        @endphp
    @else
        @php
            $kpis = [
                [
                    'label' => 'Jadwal Mengajar Hari Ini',
                    'value' => $teacherSchedulesTodayCount,
                    'badge' => $schedules->count() . ' total',
                    'detail' => $teacherSchedulesTodayCount > 0 ? 'Sesi kelas Anda hari ini' : 'Menampilkan jadwal sekolah hari ini',
                    'icon' => 'fa-calendar-day',
                    'iconWrap' => 'bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100',
                    'detailClass' => 'text-indigo-600',
                    'route' => route('schedules.index'),
                ],
                [
                    'label' => 'Hadir Hari Ini',
                    'value' => $todayPresent,
                    'badge' => $todayAttendancePercentage . '%',
                    'detail' => $qrTodayCount . ' tercatat via Scan QR',
                    'icon' => 'fa-user-check',
                    'iconWrap' => 'bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100',
                    'detailClass' => 'text-emerald-600',
                    'route' => route('attendance.index', ['date' => now()->toDateString()]),
                ],
                [
                    'label' => 'Tugas Belum Dinilai',
                    'value' => $ungradedSubmissionsCount,
                    'badge' => null,
                    'detail' => $ungradedSubmissionsCount > 0 ? 'Menunggu pemeriksaan guru' : 'Semua tugas sudah dinilai',
                    'icon' => 'fa-list-check',
                    'iconWrap' => 'bg-amber-50 text-amber-600 ring-1 ring-amber-100',
                    'detailClass' => $ungradedSubmissionsCount > 0 ? 'text-amber-600' : 'text-emerald-600',
                    'route' => route('assignments.index'),
                ],
                [
                    'label' => 'Jurnal Bulan Ini',
                    'value' => $teacherJournalThisMonthCount,
                    'badge' => null,
                    'detail' => now()->translatedFormat('F Y'),
                    'icon' => 'fa-book-journal-whills',
                    'iconWrap' => 'bg-sky-50 text-sky-600 ring-1 ring-sky-100',
                    'detailClass' => 'text-slate-500',
                    'route' => route('journals.index'),
                ],
            ];
        @endphp
    @endif

    @foreach($kpis as $kpi)
        <a href="{{ $kpi['route'] }}" class="group flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 transition duration-200 hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-lg transition group-hover:scale-105 {{ $kpi['iconWrap'] }}">
                <i class="fa-solid {{ $kpi['icon'] }}"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="truncate text-xs font-semibold text-slate-500">{{ $kpi['label'] }}</p>
                <div class="mt-0.5 flex items-baseline gap-2">
                    <span class="font-heading text-2xl font-extrabold text-slate-900">{{ $kpi['value'] }}</span>
                    @if($kpi['badge'])
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-600">{{ $kpi['badge'] }}</span>
                    @endif
                </div>
                <p class="mt-0.5 truncate text-[11px] font-medium {{ $kpi['detailClass'] }}">{{ $kpi['detail'] }}</p>
            </div>
        </a>
    @endforeach
</section>

<!-- Analytics Charts -->
<section class="grid gap-5 lg:grid-cols-12">
    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6 lg:col-span-8">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="font-heading text-base font-bold text-slate-900">Grafik Tren Kehadiran 7 Hari Terakhir</h3>
                <p class="text-xs text-slate-500">Perbandingan status Hadir, Izin, Sakit, dan Alpa per hari</p>
            </div>
            <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-slate-50 px-3 py-1.5 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-50">
                <span>Buka Laporan</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>
        <div class="mt-4 h-64"><canvas id="attendanceChart"></canvas></div>
    </div>

    <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6 lg:col-span-4">
        <div>
            <h3 class="font-heading text-base font-bold text-slate-900">Komposisi 30 Hari</h3>
            <p class="text-xs text-slate-500">Persentase keseluruhan status kehadiran</p>
        </div>
        <div class="relative my-3 flex h-48 items-center justify-center">
            <canvas id="compositionChart"></canvas>
            <div class="pointer-events-none absolute text-center">
                <span class="block font-heading text-2xl font-extrabold text-slate-900">{{ $compositionPercentages->get('hadir') }}%</span>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Rata-rata Hadir</span>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-2 border-t border-slate-100 pt-3 text-xs">
            @foreach([
                'hadir' => 'bg-emerald-500',
                'izin' => 'bg-amber-500',
                'sakit' => 'bg-sky-500',
                'alpa' => 'bg-rose-500',
            ] as $status => $dotClass)
                <div class="flex items-center justify-between rounded-lg bg-slate-50 px-2.5 py-1.5">
                    <span class="flex items-center gap-1.5 font-medium text-slate-600">
                        <span class="h-2.5 w-2.5 rounded-full {{ $dotClass }}"></span>
                        <span class="capitalize">{{ $status }}</span>
                    </span>
                    <span class="font-bold text-slate-800">{{ $compositionPercentages->get($status) }}%</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Operational Row: Jadwal Hari Ini + Pengumuman & Aksi Cepat -->
<section class="grid gap-5 lg:grid-cols-12">
    <!-- Jadwal Pelajaran Hari Ini -->
    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6 lg:col-span-7">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <i class="fa-solid fa-clock"></i>
                </span>
                <div>
                    <h3 class="font-heading text-base font-bold text-slate-900">
                        {{ $isAdmin ? 'Jadwal Pelajaran Hari Ini' : 'Jadwal Mengajar & Kelas Hari Ini' }}
                    </h3>
                    <p class="text-xs text-slate-500">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>
            <a href="{{ route('schedules.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 hover:underline">
                Kelola jadwal
            </a>
        </div>

        <div class="mt-4 space-y-2.5">
            @forelse($schedules as $schedule)
                @php($isOwnSchedule = $schedule->user_id === auth()->id())
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border {{ $isOwnSchedule && !$isAdmin ? 'border-indigo-200 bg-indigo-50/40' : 'border-slate-100 bg-slate-50/50' }} p-3.5 transition hover:border-indigo-200 hover:bg-white">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="shrink-0 rounded-xl bg-white px-3 py-2 text-center shadow-sm ring-1 ring-slate-200/70">
                            <p class="text-xs font-extrabold text-indigo-700">{{ substr($schedule->start_time, 0, 5) }}</p>
                            <p class="text-[10px] font-medium text-slate-400">{{ substr($schedule->end_time, 0, 5) }}</p>
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="truncate text-sm font-bold text-slate-900">{{ $schedule->subject->name }}</p>
                                @if($isOwnSchedule && !$isAdmin)
                                    <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-[10px] font-bold text-indigo-700">Jadwal Anda</span>
                                @endif
                            </div>
                            <p class="mt-0.5 truncate text-xs text-slate-500">
                                <span class="font-semibold text-slate-700">{{ $schedule->classroom->name }}</span>
                                &bull; {{ $schedule->room ?: 'Ruangan belum ditentukan' }}
                                &bull; {{ $schedule->user?->name ?: 'Guru belum ditentukan' }}
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('attendance.create', ['classroom_id' => $schedule->classroom_id, 'subject_id' => $schedule->subject_id]) }}"
                       class="inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-emerald-50 px-3.5 py-2 text-xs font-bold text-emerald-700 transition hover:bg-emerald-600 hover:text-white">
                        <i class="fa-solid fa-qrcode"></i>
                        <span>Mulai Sesi</span>
                    </a>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-200 p-8 text-center">
                    <i class="fa-regular fa-calendar-xmark text-2xl text-slate-300"></i>
                    <p class="mt-2 text-sm font-medium text-slate-500">Tidak ada jadwal pelajaran hari ini.</p>
                </div>
            @endforelse
        </div>

        @if(!$isAdmin)
            <!-- Pintasan Cepat Khusus Guru -->
            <div class="mt-5 border-t border-slate-100 pt-4">
                <p class="mb-2.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Akses Cepat Pengajaran</p>
                <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                    <a href="{{ route('attendance.create') }}" class="flex items-center gap-2 rounded-xl border border-slate-200/80 bg-slate-50/70 px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                        <i class="fa-solid fa-user-check text-emerald-600"></i>
                        <span>Absen Kelas</span>
                    </a>
                    <a href="{{ route('grades.index') }}" class="flex items-center gap-2 rounded-xl border border-slate-200/80 bg-slate-50/70 px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                        <i class="fa-solid fa-chart-column text-indigo-600"></i>
                        <span>Input Nilai</span>
                    </a>
                    <a href="{{ route('materials.index') }}" class="flex items-center gap-2 rounded-xl border border-slate-200/80 bg-slate-50/70 px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                        <i class="fa-solid fa-book-bookmark text-sky-600"></i>
                        <span>Upload Materi</span>
                    </a>
                    <a href="{{ route('report-cards.index') }}" class="flex items-center gap-2 rounded-xl border border-slate-200/80 bg-slate-50/70 px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                        <i class="fa-solid fa-graduation-cap text-amber-600"></i>
                        <span>Rapor &amp; Leger</span>
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Pengumuman Sekolah & Berita (Ringkas & Rapi) -->
    <div class="rounded-2xl border border-amber-200/80 bg-white p-5 sm:p-6 lg:col-span-5">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                    <i class="fa-solid fa-bullhorn"></i>
                </span>
                <div>
                    <h3 class="font-heading text-base font-bold text-slate-900">Pengumuman &amp; Berita</h3>
                    <p class="text-xs text-slate-500">Informasi terbaru sekolah</p>
                </div>
            </div>
            <a href="{{ route('schedules.index') }}" class="text-xs font-semibold text-amber-700 hover:underline">Kelola</a>
        </div>

        <div class="mt-4 space-y-3">
            @forelse($announcements as $announcement)
                <article class="overflow-hidden rounded-xl border border-amber-100 bg-amber-50/40 p-3.5 transition hover:bg-amber-50/70">
                    @if($announcement->image_path)
                        <img src="{{ Storage::disk('public')->url($announcement->image_path) }}"
                             alt="{{ $announcement->title }}"
                             class="mb-3 h-40 w-full rounded-xl bg-slate-900/5 object-cover">
                    @endif
                    <h4 class="font-heading text-sm font-bold text-slate-900">{{ $announcement->title }}</h4>
                    <p class="mt-1 line-clamp-3 text-xs leading-relaxed text-slate-600">{{ $announcement->content }}</p>
                    <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                        <span class="text-slate-400">
                            {{ $announcement->published_at->translatedFormat('d M Y H:i') }} &bull; {{ $announcement->user?->name ?? 'Admin' }}
                        </span>
                        @if($announcement->link)
                            <a href="{{ $announcement->link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-bold text-indigo-600 hover:underline">
                                <span>Selengkapnya</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            </a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-amber-200 p-8 text-center">
                    <i class="fa-regular fa-newspaper text-2xl text-amber-300"></i>
                    <p class="mt-2 text-sm text-slate-500">Belum ada pengumuman aktif.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Peringatan Siswa Berisiko -->
<section class="overflow-hidden rounded-2xl border border-rose-200/80 bg-white">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-rose-100 bg-rose-50/70 px-5 py-4">
        <div class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-100 text-rose-600">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </span>
            <div>
                <h3 class="font-heading text-sm font-bold text-rose-950 sm:text-base">Peringatan Siswa Berisiko</h3>
                <p class="text-xs text-rose-700">Kehadiran &lt; 75% atau alpa minimal 3 kali dalam 30 hari terakhir</p>
            </div>
        </div>
        <span class="rounded-full bg-rose-600 px-3 py-1 text-xs font-bold text-white">
            {{ $riskStudents->count() }} Siswa Perlu Perhatian
        </span>
    </div>
    @if($riskStudents->isEmpty())
        <p class="p-5 text-sm text-slate-500">
            <i class="fa-solid fa-circle-check mr-2 text-emerald-500"></i>Tidak ada siswa berisiko pada periode ini.
        </p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Siswa</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3 text-center">Jumlah Alpa</th>
                        <th class="px-4 py-3 text-center">% Kehadiran</th>
                        <th class="px-5 py-3 text-right">Tindakan Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($riskStudents as $risk)
                        @php($student = $risk['student'])
                        @php($phone = preg_replace('/\D/', '', (string) $student->guardian_phone))
                        @php($phone = str_starts_with($phone, '0') ? '62' . substr($phone, 1) : $phone)
                        @php($message = urlencode("Assalamualaikum Bapak/Ibu Wali dari {$student->name} ({$student->classroom->name}). Kami menginformasikan bahwa ananda tercatat alpa {$risk['alpa']} kali dengan persentase kehadiran {$risk['percentage']}%. Mohon konfirmasinya. Terima kasih."))
                        <tr class="hover:bg-rose-50/30">
                            <td class="px-5 py-3 font-semibold text-slate-900">
                                {{ $student->name }}
                                <span class="text-xs font-normal text-slate-400">({{ $student->nis }})</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ $student->classroom->name }}</span>
                            </td>
                            <td class="px-4 py-3 text-center font-bold text-rose-600">{{ $risk['alpa'] }}x Alpa</td>
                            <td class="px-4 py-3 text-center">
                                <span class="rounded-full bg-rose-100 px-2.5 py-1 text-xs font-bold text-rose-700">{{ $risk['percentage'] }}%</span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                @if($phone)
                                    <a href="https://wa.me/{{ $phone }}?text={{ $message }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>Hubungi Wali</span>
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">Nomor wali belum tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

<!-- Kehadiran Terbaru Hari Ini -->
<section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
        <div>
            <h3 class="font-heading text-base font-bold text-slate-900">Kehadiran Terbaru Hari Ini</h3>
            <p class="text-xs text-slate-500">Catatan presensi terakhir yang masuk hari ini</p>
        </div>
        <a href="{{ route('attendance.index', ['date' => now()->toDateString()]) }}" class="text-xs font-semibold text-indigo-600 hover:underline">
            Lihat semua riwayat
        </a>
    </div>
    @if($recent->isEmpty())
        <p class="p-6 text-sm text-slate-500">Belum ada data kehadiran hari ini.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Siswa</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Mata Pelajaran</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($recent as $record)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3 font-semibold text-slate-900">
                                {{ $record->student->name }}
                                <span class="text-xs font-normal text-slate-400">{{ $record->student->nis }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $record->student->classroom->name }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $record->subject->name }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$record->status" /></td>
                            <td class="px-5 py-3 text-right font-mono text-xs text-slate-500">{{ substr($record->recorded_at, 0, 5) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('attendanceChart'), {
    type: 'bar',
    data: {
        labels: @json($trend->pluck('label')),
        datasets: [
            { label: 'Hadir', data: @json($trend->pluck('hadir')), backgroundColor: '#10b981', borderRadius: 6 },
            { label: 'Izin', data: @json($trend->pluck('izin')), backgroundColor: '#f59e0b', borderRadius: 6 },
            { label: 'Sakit', data: @json($trend->pluck('sakit')), backgroundColor: '#0ea5e9', borderRadius: 6 },
            { label: 'Alpa', data: @json($trend->pluck('alpa')), backgroundColor: '#ef4444', borderRadius: 6 }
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
new Chart(document.getElementById('compositionChart'), {
    type: 'doughnut',
    data: {
        labels: ['Hadir', 'Izin', 'Sakit', 'Alpa'],
        datasets: [{ data: @json($compositionChartData), backgroundColor: ['#10b981', '#f59e0b', '#0ea5e9', '#ef4444'], borderWidth: 0, hoverOffset: 4 }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '72%',
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: (context) => `${context.label}: ${context.parsed} catatan` } } }
    }
});
</script>
@endpush
