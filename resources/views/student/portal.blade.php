@extends('layouts.app')
@section('title', 'Portal Siswa')
@section('content')
@php
    $pendingTasks = $pendingTasksCount ?? 0;
@endphp

<!-- Student Hero Header -->
<section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-indigo-950 to-cyan-800 p-6 text-white shadow-xl shadow-indigo-950/15 sm:p-7">
    <div class="pointer-events-none absolute -right-14 -top-16 h-64 w-64 rounded-full bg-cyan-400/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-20 left-1/4 h-56 w-56 rounded-full bg-indigo-500/25 blur-3xl"></div>

    <div class="relative z-10 flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
        <div class="flex items-start gap-4">
            <div class="hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/15 font-heading text-lg font-extrabold text-white shadow-lg backdrop-blur-md sm:flex">
                {{ strtoupper(substr($student->name, 0, 2)) }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold text-cyan-100">
                        <i class="fa-solid fa-user-graduate"></i>
                        Portal Siswa
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100">
                        {{ $student->classroom->name }}
                    </span>
                </div>
                <h2 class="mt-2 font-heading text-2xl font-extrabold tracking-tight sm:text-3xl">
                    Halo, {{ $student->name }}!
                </h2>
                <p class="mt-1 text-xs text-indigo-100/85 sm:text-sm">
                    NIS {{ $student->nis }} &bull; {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('student.e-learning') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/20 sm:text-sm">
                <i class="fa-solid fa-book-bookmark"></i>
                <span>E-Learning</span>
                @if($pendingTasks > 0)
                    <span class="rounded-full bg-amber-400 px-2 py-0.5 text-[11px] font-extrabold text-slate-950">{{ $pendingTasks }}</span>
                @endif
            </a>
            <a href="{{ route('student.report-card') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/20 sm:text-sm">
                <i class="fa-solid fa-graduation-cap"></i>
                <span>Lihat Rapor</span>
            </a>
            <a href="{{ route('student.qr') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-indigo-700 shadow-md transition hover:-translate-y-0.5 hover:bg-indigo-50 sm:text-sm">
                <i class="fa-solid fa-qrcode"></i>
                <span>Tampilkan QR</span>
            </a>
            <a href="{{ route('student.attendance') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-emerald-950/30 transition hover:-translate-y-0.5 hover:from-emerald-400 hover:to-teal-400 sm:text-sm">
                <i class="fa-solid fa-user-check"></i>
                <span>Absen Mandiri</span>
            </a>
        </div>
    </div>
</section>

<!-- Student KPI Cards (Above the Fold) -->
<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([
        [
            'label' => 'Hadir',
            'value' => $attendanceSummary->get('hadir', 0),
            'pct' => $attendanceCompositionPercentages->get('hadir'),
            'icon' => 'fa-circle-check',
            'iconWrap' => 'bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100',
            'valColor' => 'text-emerald-600',
        ],
        [
            'label' => 'Izin',
            'value' => $attendanceSummary->get('izin', 0),
            'pct' => $attendanceCompositionPercentages->get('izin'),
            'icon' => 'fa-file-signature',
            'iconWrap' => 'bg-amber-50 text-amber-600 ring-1 ring-amber-100',
            'valColor' => 'text-amber-600',
        ],
        [
            'label' => 'Sakit',
            'value' => $attendanceSummary->get('sakit', 0),
            'pct' => $attendanceCompositionPercentages->get('sakit'),
            'icon' => 'fa-notes-medical',
            'iconWrap' => 'bg-sky-50 text-sky-600 ring-1 ring-sky-100',
            'valColor' => 'text-sky-600',
        ],
        [
            'label' => 'Alpa',
            'value' => $attendanceSummary->get('alpa', 0),
            'pct' => $attendanceCompositionPercentages->get('alpa'),
            'icon' => 'fa-circle-xmark',
            'iconWrap' => 'bg-rose-50 text-rose-600 ring-1 ring-rose-100',
            'valColor' => 'text-rose-600',
        ],
    ] as $stat)
        <div class="flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-5">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-lg {{ $stat['iconWrap'] }}">
                <i class="fa-solid {{ $stat['icon'] }}"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-semibold text-slate-500">{{ $stat['label'] }}</p>
                <div class="mt-0.5 flex items-baseline gap-2">
                    <span class="font-heading text-2xl font-extrabold {{ $stat['valColor'] }}">{{ $stat['value'] }}</span>
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-600">{{ $stat['pct'] }}%</span>
                </div>
                <p class="mt-0.5 text-[11px] text-slate-400">Komposisi 30 hari terakhir</p>
            </div>
        </div>
    @endforeach
</section>

<!-- Tugas & Materi Terbaru (Langsung Tampil di Dashboard) -->
<section class="rounded-2xl border border-indigo-200/80 bg-white p-5 sm:p-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                <i class="fa-solid fa-book-open-reader"></i>
            </span>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="font-heading text-base font-bold text-slate-900">Tugas &amp; Materi Terbaru</h3>
                    @if($pendingTasks > 0)
                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">
                            {{ $pendingTasks }} Tugas Belum Dikumpul
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500">Materi dan tugas terbaru yang dipublikasikan untuk kelas {{ $student->classroom->name }}</p>
            </div>
        </div>
        <a href="{{ route('student.e-learning') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-50 px-3.5 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-100">
            <span>Buka E-Learning</span>
            <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
    </div>

    <div class="mt-4 grid gap-3.5 md:grid-cols-2 xl:grid-cols-3">
        @forelse($recentMaterials ?? [] as $material)
            @php
                $submission = ($materialSubmissions ?? collect())->get($material->id);
                $isTask = (bool) $material->accepts_submissions;
                $isOverdue = $isTask && !$submission && $material->submission_deadline && $material->submission_deadline->isPast();
            @endphp
            <article class="flex flex-col justify-between gap-3 rounded-2xl border {{ $isTask && !$submission ? 'border-amber-200 bg-amber-50/40' : 'border-slate-200/80 bg-slate-50/60' }} p-4 transition hover:border-indigo-200 hover:bg-white">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        @if($isTask && !$submission)
                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">
                                <i class="fa-solid fa-clock text-[10px]"></i>Tugas Baru
                            </span>
                        @elseif($isTask && $submission)
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">
                                <i class="fa-solid fa-circle-check text-[10px]"></i>Sudah Dikumpulkan
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-sky-100 px-2.5 py-0.5 text-[11px] font-bold text-sky-700">
                                <i class="fa-solid fa-file-lines text-[10px]"></i>Materi Baru
                            </span>
                        @endif

                        @if($isTask && $material->submission_deadline)
                            <span class="text-[11px] font-semibold {{ $isOverdue ? 'text-rose-600' : 'text-slate-500' }}">
                                Batas: {{ $material->submission_deadline->translatedFormat('d M H:i') }}
                            </span>
                        @else
                            <span class="text-[11px] text-slate-400">{{ $material->created_at?->diffForHumans() }}</span>
                        @endif
                    </div>

                    <h4 class="mt-2.5 font-heading text-sm font-bold text-slate-900 line-clamp-2">{{ $material->title }}</h4>
                    <p class="mt-1 text-xs text-slate-500">
                        <span class="font-semibold text-slate-700">{{ $material->subject->name }}</span>
                        @if($material->category)
                            &bull; {{ $material->category->name }}
                        @endif
                        @if($material->user)
                            &bull; {{ $material->user->name }}
                        @endif
                    </p>
                    @if($material->description)
                        <p class="mt-1.5 line-clamp-2 text-xs text-slate-600">{{ $material->description }}</p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-200/70 pt-3">
                    <div class="text-xs font-semibold">
                        @if($isTask && $submission)
                            @if($submission->score !== null)
                                <span class="text-emerald-700">Nilai: {{ $submission->score }}</span>
                            @else
                                <span class="text-emerald-600">Menunggu penilaian</span>
                            @endif
                        @elseif($isTask)
                            <span class="{{ $isOverdue ? 'text-rose-600' : 'text-amber-700' }}">
                                {{ $isOverdue ? 'Melewati batas waktu' : 'Belum dikumpulkan' }}
                            </span>
                        @else
                            <span class="text-slate-500">{{ strtoupper($material->file_type ?: 'Materi') }}</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-1.5">
                        @if($material->file_path)
                            <a href="{{ route('student.materials.download', $material) }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-700">
                                <i class="fa-solid fa-download text-[10px]"></i>
                                <span>Unduh</span>
                            </a>
                        @endif
                        @if($isTask && !$submission)
                            <a href="{{ route('student.e-learning') }}" class="inline-flex items-center gap-1 rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-indigo-700">
                                <span>Kerjakan</span>
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-200 p-8 text-center">
                <i class="fa-regular fa-folder-open text-2xl text-slate-300"></i>
                <p class="mt-2 text-sm text-slate-500">Belum ada materi atau tugas terbaru yang dipublikasikan.</p>
            </div>
        @endforelse
    </div>
</section>

<!-- Bento Row 1: Jadwal Pelajaran Hari Ini + Pengumuman -->
<section class="grid gap-5 lg:grid-cols-12">
    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6 lg:col-span-7">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <i class="fa-solid fa-calendar-day"></i>
                </span>
                <div>
                    <h3 class="font-heading text-base font-bold text-slate-900">Jadwal Pelajaran Hari Ini</h3>
                    <p class="text-xs text-slate-500">{{ now()->translatedFormat('l, d F Y') }} &bull; {{ $student->classroom->name }}</p>
                </div>
            </div>
            <a href="{{ route('student.e-learning') }}" class="text-xs font-bold text-indigo-600 hover:underline">Lihat jadwal lengkap</a>
        </div>

        <div class="mt-4 grid gap-3 sm:grid-cols-2">
            @forelse($todaySchedules as $schedule)
                <article class="rounded-xl border border-slate-100 bg-slate-50/60 p-4 transition hover:border-indigo-200 hover:bg-white">
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-lg bg-indigo-50 px-2.5 py-1 text-[11px] font-bold text-indigo-700">
                            {{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}
                        </span>
                        <span class="text-[11px] font-medium text-slate-400">{{ $schedule->room ?: 'Ruangan belum ditentukan' }}</span>
                    </div>
                    <p class="mt-2.5 font-heading text-sm font-bold text-slate-900">{{ $schedule->subject->name }}</p>
                    <p class="mt-1 text-xs text-slate-500">
                        <i class="fa-regular fa-user mr-1 text-slate-400"></i>{{ $schedule->user?->name ?: 'Guru belum ditentukan' }}
                    </p>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-200 p-8 text-center">
                    <i class="fa-regular fa-calendar-xmark text-2xl text-slate-300"></i>
                    <p class="mt-2 text-sm text-slate-500">Tidak ada jadwal pelajaran hari ini.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="rounded-2xl border border-amber-200/80 bg-white p-5 sm:p-6 lg:col-span-5">
        <div class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                <i class="fa-solid fa-bullhorn"></i>
            </span>
            <div>
                <h3 class="font-heading text-base font-bold text-slate-900">Pengumuman Sekolah &amp; Berita</h3>
                <p class="text-xs text-slate-500">Informasi penting untuk siswa</p>
            </div>
        </div>
        <div class="mt-4 space-y-3">
            @forelse($announcements as $announcement)
                <article class="overflow-hidden rounded-xl border border-amber-100 bg-amber-50/40 p-3.5">
                    @if($announcement->image_path)
                        <img src="{{ Storage::disk('public')->url($announcement->image_path) }}"
                             alt="{{ $announcement->title }}"
                             class="mb-3 h-40 w-full rounded-xl bg-slate-900/5 object-cover">
                    @endif
                    <h4 class="font-heading text-sm font-bold text-slate-900">{{ $announcement->title }}</h4>
                    <p class="mt-1 line-clamp-3 text-xs leading-relaxed text-slate-600">{{ $announcement->content }}</p>
                    <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                        <span class="text-slate-400">{{ $announcement->published_at->translatedFormat('d M Y H:i') }}</span>
                        @if($announcement->link)
                            <a href="{{ $announcement->link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-bold text-indigo-600 hover:underline">
                                <span>Baca selengkapnya</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            </a>
                        @endif
                    </div>
                </article>
            @empty
                <p class="rounded-xl border border-dashed border-amber-200 p-6 text-center text-sm text-slate-500">
                    Belum ada pengumuman atau berita aktif.
                </p>
            @endforelse
        </div>
    </div>
</section>

<!-- Bento Row 2: Grafik Kehadiran -->
<section class="grid gap-5 lg:grid-cols-12">
    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6 lg:col-span-8">
        <h3 class="font-heading text-base font-bold text-slate-900">Grafik Kehadiran 7 Hari Terakhir</h3>
        <p class="mt-0.5 text-xs text-slate-500">Riwayat kehadiran pribadi Anda per hari</p>
        <div class="mt-4 h-64"><canvas id="studentAttendanceChart"></canvas></div>
    </div>

    <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6 lg:col-span-4">
        <div>
            <h3 class="font-heading text-base font-bold text-slate-900">Komposisi Kehadiran 30 Hari</h3>
            <p class="mt-0.5 text-xs text-slate-500">Persentase status kehadiran Anda</p>
        </div>
        <div class="relative my-3 h-48">
            <canvas id="studentAttendanceCompositionChart"></canvas>
            <div class="pointer-events-none absolute inset-0 flex items-center justify-center text-center">
                <div>
                    <p class="font-heading text-2xl font-extrabold text-slate-900">{{ $attendanceCompositionPercentages->get('hadir') }}%</p>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Rata-rata Hadir</p>
                </div>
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
                    <span class="font-bold text-slate-800">{{ $attendanceCompositionPercentages->get($status) }}%</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Bento Row 3: Grafik Nilai -->
<section class="rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="font-heading text-base font-bold text-slate-900">Grafik Nilai Siswa</h3>
            <p class="mt-0.5 text-xs text-slate-500">Perbandingan nilai harian, tugas, ujian, dan nilai akhir per mata pelajaran</p>
        </div>
        <a href="{{ route('student.report-card') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-slate-50 px-3 py-1.5 text-xs font-bold text-indigo-600 transition hover:bg-indigo-50">
            <span>Lihat rapor lengkap</span>
            <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
    </div>
    @if($grades->isNotEmpty())
        <div class="mt-4 h-72"><canvas id="studentGradeChart"></canvas></div>
    @else
        <p class="mt-4 rounded-xl border border-dashed border-slate-200 p-8 text-center text-sm text-slate-500">Belum ada nilai untuk ditampilkan pada grafik.</p>
    @endif
</section>

<!-- Bento Row 4: Rekap Nilai & Rekap Kehadiran -->
<section class="grid gap-5 lg:grid-cols-12">
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white lg:col-span-7">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="font-heading text-base font-bold text-slate-900">Rekap Nilai Sendiri</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Mapel</th>
                        <th class="px-3 py-3">Semester</th>
                        <th class="px-3 py-3 text-center">Harian</th>
                        <th class="px-3 py-3 text-center">Tugas</th>
                        <th class="px-3 py-3 text-center">Ujian</th>
                        <th class="px-3 py-3 text-center">Akhir</th>
                        <th class="px-4 py-3 text-center">Predikat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($grades as $grade)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $grade->subject->name }}</td>
                            <td class="px-3 py-3 text-xs text-slate-500">{{ $grade->semester }} {{ $grade->academic_year }}</td>
                            <td class="px-3 py-3 text-center">{{ $grade->daily_score }}</td>
                            <td class="px-3 py-3 text-center">{{ $grade->assignment_score }}</td>
                            <td class="px-3 py-3 text-center">{{ $grade->exam_score }}</td>
                            <td class="px-3 py-3 text-center font-bold text-indigo-700">{{ $grade->final_score }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-bold text-indigo-700">{{ $grade->predicate }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada nilai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white lg:col-span-5">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="font-heading text-base font-bold text-slate-900">Rekap Kehadiran Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-3 py-3">Mapel</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($attendance as $record)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-2.5 text-xs font-medium text-slate-600">{{ $record->attendance_date }}</td>
                            <td class="px-3 py-2.5 font-medium text-slate-800">{{ $record->subject->name }}</td>
                            <td class="px-3 py-2.5"><x-status-badge :status="$record->status" /></td>
                            <td class="px-4 py-2.5 text-right font-mono text-xs text-slate-500">{{ substr($record->recorded_at ?? '-', 0, 5) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada riwayat kehadiran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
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
            { label: 'Hadir', data: @json($attendanceTrend->pluck('hadir')), backgroundColor: '#10b981', borderRadius: 6 },
            { label: 'Izin', data: @json($attendanceTrend->pluck('izin')), backgroundColor: '#f59e0b', borderRadius: 6 },
            { label: 'Sakit', data: @json($attendanceTrend->pluck('sakit')), backgroundColor: '#0ea5e9', borderRadius: 6 },
            { label: 'Alpa', data: @json($attendanceTrend->pluck('alpa')), backgroundColor: '#ef4444', borderRadius: 6 }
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
            { label: 'Harian', data: @json($grades->pluck('daily_score')), backgroundColor: '#3b82f6', borderRadius: 6 },
            { label: 'Tugas', data: @json($grades->pluck('assignment_score')), backgroundColor: '#8b5cf6', borderRadius: 6 },
            { label: 'Ujian', data: @json($grades->pluck('exam_score')), backgroundColor: '#f59e0b', borderRadius: 6 },
            { label: 'Nilai Akhir', data: @json($grades->pluck('final_score')), backgroundColor: '#10b981', borderRadius: 6 }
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
