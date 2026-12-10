<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SiHadir') · SiHadir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --brand: #4f46e5;
            --brand-dark: #3730a3;
            --brand-soft: #eef2ff;
            --surface: #ffffff;
            --canvas: #f4f7fb;
        }
        body { font-family: Inter, sans-serif; background: var(--canvas); }
        h1, h2, h3, h4, .font-heading { font-family: "Plus Jakarta Sans", sans-serif; }
        .app-background {
            background:
                radial-gradient(circle at 92% 4%, rgba(99, 102, 241, .10), transparent 24rem),
                radial-gradient(circle at 18% 96%, rgba(14, 165, 233, .08), transparent 28rem),
                var(--canvas);
        }
        .app-sidebar {
            background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.96));
            box-shadow: 8px 0 30px rgba(15, 23, 42, .04);
        }
        .app-nav-link {
            transition: transform .18s ease, background-color .18s ease, color .18s ease, box-shadow .18s ease;
        }
        .app-nav-link:hover { transform: translateX(2px); }
        .app-nav-link.active {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            box-shadow: 0 8px 18px rgba(79, 70, 229, .22);
        }
        .app-content > section:not(.bg-gradient-to-r):not(.bg-gradient-to-br) {
            box-shadow: 0 10px 30px rgba(15, 23, 42, .045);
        }
        .app-content > section[class*="border"] { border-color: rgba(226, 232, 240, .9); }
        .app-header { box-shadow: 0 4px 20px rgba(15, 23, 42, .035); }
        .scrollbar-subtle { scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; }
        @media (min-width: 900px) {
            .app-sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                display: flex;
                width: 18rem;
                flex-direction: column;
            }
            .app-sidebar .sidebar-heading,
            .app-sidebar .sidebar-footer {
                display: block;
            }
            .app-sidebar nav {
                display: block;
                min-height: 0;
                flex: 1;
                overflow-y: auto;
                padding: .75rem;
            }
            .app-sidebar nav a {
                margin-bottom: .25rem;
            }
            .app-main {
                padding-left: 18rem;
            }
        }
        @media (max-width: 1023px) {
            .app-sidebar { box-shadow: 0 8px 24px rgba(15, 23, 42, .06); }
            .app-nav-link:hover { transform: none; }
        }
        @media print { .no-print { display: none !important; } body { background: white !important; } main { padding: 0 !important; } }
    </style>
    @stack('head')
</head>
<body class="app-background min-h-screen text-slate-800">
@auth
<div class="app-shell min-h-screen lg:flex">
    <aside class="app-sidebar no-print border-r border-slate-200/80 lg:fixed lg:inset-y-0 lg:flex lg:w-72 lg:flex-col">
        <div class="flex h-20 items-center gap-3 border-b border-slate-100 px-6">
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-600 via-indigo-500 to-cyan-400 text-white shadow-lg shadow-indigo-200"><i class="fa-solid fa-qrcode"></i></span>
            <div><div class="font-heading text-lg font-extrabold tracking-tight text-slate-900">SiHadir</div><div class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">Smart Attendance</div></div>
        </div>
        <div class="sidebar-heading hidden px-5 pt-5">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">{{ auth()->user()->isStudent() ? 'Menu Siswa' : 'Menu Utama' }}</p>
        </div>
        <nav class="scrollbar-subtle flex items-center gap-1 overflow-x-auto p-2 text-xs lg:min-h-0 lg:flex-1 lg:block lg:space-y-1 lg:overflow-y-auto lg:p-3 lg:text-sm">
            @php($menus = auth()->user()->isStudent() ? [
                ['student.portal', 'student', 'Portal siswa', 'fa-house'],
                ['student.qr', 'student/qr', 'Tampilkan QR absen', 'fa-qrcode'],
                ['student.attendance', 'student/attendance', 'Absen manual', 'fa-user-check'],
                ['student.e-learning', 'student/e-learning', 'E-Learning', 'fa-book-bookmark'],
                ['student.report-card', 'student/report-card', 'Rapor siswa', 'fa-graduation-cap'],
                ['profile.edit', 'profile', 'Profil saya', 'fa-user-gear'],
            ] : [
                ['dashboard', 'dashboard', 'Dashboard', 'fa-chart-pie'],
                ['attendance.create', 'attendance/create', 'Scan & input absen', 'fa-qrcode'],
                ['attendance.index', 'attendance*', 'Riwayat kehadiran', 'fa-clock-rotate-left'],
                ['reports.index', 'reports*', 'Rekap laporan', 'fa-file-lines'],
                ['grades.index', 'grades*', 'Penilaian hasil belajar', 'fa-chart-column'],
                ['materials.index', 'materials*', 'Materi pembelajaran', 'fa-book-bookmark'],
                ['assignments.index', 'assignments*', 'Tugas online', 'fa-list-check'],
                ['schedules.index', 'schedules*', 'Jadwal & pengumuman berita', 'fa-calendar-days'],
                ['journals.index', 'journals*', 'Jurnal mengajar', 'fa-book-journal-whills'],
                ['report-cards.index', 'report-cards*', 'Rapor & leger nilai', 'fa-graduation-cap'],
                ['students.index', 'students*', 'Data siswa', 'fa-user-graduate'],
                ['profile.edit', 'profile', 'Profil saya', 'fa-user-gear'],
            ])
            @foreach($menus as [$route, $pattern, $label, $icon])
                <a href="{{ route($route) }}" class="app-nav-link {{ request()->is($pattern) ? 'active text-white' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }} flex flex-none items-center gap-2 whitespace-nowrap rounded-xl px-3 py-3 lg:gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg {{ request()->is($pattern) ? 'bg-white/15' : 'bg-slate-100/80' }}"><i class="fa-solid {{ $icon }} text-center"></i></span><span class="font-semibold">{{ $label }}</span>
                </a>
            @endforeach
            @if(auth()->user()->isAdmin())
                <div class="hidden px-3 pb-1 pt-5 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400 lg:block">Administrasi</div>
                @foreach([
                    ['classrooms.index', 'classrooms*', 'Data kelas', 'fa-school'],
                    ['subjects.index', 'subjects*', 'Mata pelajaran', 'fa-book-open'],
                    ['users.index', 'users*', 'Pengguna', 'fa-users-gear'],
                ] as [$route, $pattern, $label, $icon])
                    <a href="{{ route($route) }}" class="app-nav-link {{ request()->is($pattern) ? 'active text-white' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }} flex flex-none items-center gap-2 whitespace-nowrap rounded-xl px-3 py-3 lg:gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg {{ request()->is($pattern) ? 'bg-white/15' : 'bg-slate-100/80' }}"><i class="fa-solid {{ $icon }} text-center"></i></span><span class="font-semibold">{{ $label }}</span>
                    </a>
                @endforeach
            @endif
        </nav>
        <div class="sidebar-footer hidden shrink-0 border-t border-slate-100 p-4">
            <div class="mb-3 flex items-center gap-3 rounded-2xl bg-slate-50 p-3">
                @if(auth()->user()->profile_photo_path)
                    <img src="{{ Storage::disk('public')->url(auth()->user()->profile_photo_path) }}" alt="Foto profil" class="h-10 w-10 shrink-0 rounded-xl object-cover">
                @else
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-cyan-400 text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                @endif
                <div class="min-w-0"><div class="truncate text-sm font-bold text-slate-800">{{ auth()->user()->name }}</div><div class="text-[10px] font-bold uppercase tracking-wider text-indigo-600">{{ auth()->user()->role }}</div></div>
            </div>
            <form method="post" action="{{ route('logout') }}">@csrf
                <button class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-left text-xs font-semibold text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"><i class="fa-solid fa-arrow-right-from-bracket mr-2"></i>Keluar</button>
            </form>
        </div>
    </aside>
    <div class="app-main min-w-0 flex-1 lg:pl-72">
        <header class="app-header no-print sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-200/70 bg-white/85 px-4 backdrop-blur-xl sm:px-7">
            <div><p class="text-[10px] font-bold uppercase tracking-[0.18em] text-indigo-600">Sistem Informasi Kehadiran</p><h1 class="mt-0.5 font-heading text-lg font-extrabold text-slate-900">@yield('title', 'Dashboard')</h1></div>
            <div class="flex items-center gap-3">
                @if(!auth()->user()->isStudent())
                    <a href="{{ route('attendance.create') }}" class="hidden items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-emerald-100 hover:-translate-y-0.5 sm:flex"><i class="fa-solid fa-qrcode"></i>Scan QR Absen</a>
                @else
                    <a href="{{ route('student.qr') }}" class="hidden items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-emerald-100 hover:-translate-y-0.5 sm:flex"><i class="fa-solid fa-qrcode"></i>Tampilkan QR Absen</a>
                @endif
                <div class="hidden h-8 w-px bg-slate-200 sm:block"></div>
                <div class="hidden items-center gap-2 text-xs text-slate-500 md:flex"><i class="fa-regular fa-calendar"></i>{{ now()->translatedFormat('l, d F Y') }}</div>
                <a href="{{ route('profile.edit') }}" title="Profil saya">
                    @if(auth()->user()->profile_photo_path)
                        <img src="{{ Storage::disk('public')->url(auth()->user()->profile_photo_path) }}" alt="Foto profil" class="h-10 w-10 rounded-xl object-cover shadow-md shadow-indigo-100">
                    @else
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-cyan-400 text-xs font-bold text-white shadow-md shadow-indigo-100">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                    @endif
                </a>
                <form method="post" action="{{ route('logout') }}" class="lg:hidden">@csrf<button title="Keluar" class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600"><i class="fa-solid fa-arrow-right-from-bracket"></i></button></form>
            </div>
        </header>
        <main class="app-content mx-auto max-w-[90rem] space-y-5 p-4 sm:p-7 lg:p-8">
            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="mb-1 font-bold">Mohon periksa kembali data berikut:</p>
                    <ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@else
    @yield('content')
@endauth
@stack('scripts')
</body>
</html>
