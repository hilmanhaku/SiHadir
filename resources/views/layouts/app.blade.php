<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SiHadir') · SiHadir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: Inter, sans-serif; }
        @media print { .no-print { display: none !important; } body { background: white !important; } main { padding: 0 !important; } }
    </style>
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
@auth
<div class="min-h-screen lg:flex">
    <aside class="no-print bg-slate-950 text-white lg:fixed lg:inset-y-0 lg:w-64">
        <div class="flex h-16 items-center gap-3 border-b border-white/10 px-6">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600"><i class="fa-solid fa-qrcode"></i></span>
            <div><div class="font-extrabold tracking-tight">SiHadir</div><div class="text-[10px] text-slate-400">Kehadiran siswa berbasis QR</div></div>
        </div>
        <nav class="flex items-center gap-1 overflow-x-auto p-2 text-xs lg:block lg:space-y-1 lg:overflow-visible lg:p-3 lg:text-sm">
            @php($menus = [
                ['dashboard', 'dashboard', 'Gauge', 'fa-chart-pie'],
                ['attendance.create', 'attendance/create', 'Scan & input absen', 'fa-qrcode'],
                ['attendance.index', 'attendance*', 'Riwayat kehadiran', 'fa-clock-rotate-left'],
                ['reports.index', 'reports*', 'Rekap laporan', 'fa-file-lines'],
                ['students.index', 'students*', 'Data siswa', 'fa-user-graduate'],
            ])
            @foreach($menus as [$route, $pattern, $label, $icon])
                <a href="{{ route($route) }}" class="flex flex-none items-center gap-2 whitespace-nowrap rounded-xl px-3 py-2.5 lg:gap-3 {{ request()->is($pattern) ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i class="fa-solid {{ $icon }} w-4 text-center"></i><span>{{ $label }}</span>
                </a>
            @endforeach
            @if(auth()->user()->isAdmin())
                <div class="hidden px-3 pb-1 pt-4 text-[10px] font-bold uppercase tracking-widest text-slate-500 lg:block">Administrasi</div>
                @foreach([
                    ['classrooms.index', 'classrooms*', 'Data kelas', 'fa-school'],
                    ['subjects.index', 'subjects*', 'Mata pelajaran', 'fa-book-open'],
                    ['users.index', 'users*', 'Pengguna', 'fa-users-gear'],
                ] as [$route, $pattern, $label, $icon])
                    <a href="{{ route($route) }}" class="flex flex-none items-center gap-2 whitespace-nowrap rounded-xl px-3 py-2.5 lg:gap-3 {{ request()->is($pattern) ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid {{ $icon }} w-4 text-center"></i><span>{{ $label }}</span>
                    </a>
                @endforeach
            @endif
        </nav>
        <div class="hidden border-t border-white/10 p-4 lg:absolute lg:inset-x-0 lg:bottom-0 lg:block">
            <div class="mb-3 truncate text-sm font-semibold">{{ auth()->user()->name }} <span class="ml-1 text-[10px] uppercase text-blue-300">{{ auth()->user()->role }}</span></div>
            <form method="post" action="{{ route('logout') }}">@csrf
                <button class="w-full rounded-xl border border-white/10 px-3 py-2 text-left text-xs text-slate-300 hover:bg-white/10"><i class="fa-solid fa-arrow-right-from-bracket mr-2"></i>Keluar</button>
            </form>
        </div>
    </aside>
    <div class="min-w-0 flex-1 lg:pl-64">
        <header class="no-print sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white/95 px-4 sm:px-7">
            <div><p class="text-[10px] font-semibold uppercase tracking-widest text-blue-600">Sistem Informasi Kehadiran</p><h1 class="font-bold text-slate-900">@yield('title', 'Dashboard')</h1></div>
            <div class="flex items-center gap-3">
                <div class="hidden items-center gap-2 text-xs text-slate-500 sm:flex"><i class="fa-regular fa-calendar"></i>{{ now()->translatedFormat('l, d F Y') }}</div>
                <form method="post" action="{{ route('logout') }}" class="lg:hidden">@csrf<button title="Keluar" class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600"><i class="fa-solid fa-arrow-right-from-bracket"></i></button></form>
            </div>
        </header>
        <main class="mx-auto max-w-7xl space-y-5 p-4 sm:p-7">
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
