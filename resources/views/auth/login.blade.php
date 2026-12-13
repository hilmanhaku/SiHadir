@extends('layouts.app')
@section('title', 'Masuk')
@push('head')
<style>
    .login-grid-pattern {
        background-image:
            linear-gradient(to right, rgba(255, 255, 255, 0.07) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(255, 255, 255, 0.07) 1px, transparent 1px);
        background-size: 28px 28px;
    }
    @keyframes floatSoft {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-5px); }
    }
    .animate-float-soft {
        animation: floatSoft 5s ease-in-out infinite;
    }
</style>
@endpush
@section('content')
<div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-slate-950 p-4 sm:p-6 lg:p-8">
    <div class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-indigo-600/25 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-cyan-500/20 blur-3xl"></div>

    <div class="relative grid w-full max-w-5xl grid-cols-1 overflow-hidden rounded-3xl border border-white/10 bg-white shadow-2xl shadow-black/40 lg:grid-cols-12">
        <!-- Panel Branding & Informasi SiHadir -->
        <section class="relative flex flex-col justify-between overflow-hidden bg-gradient-to-br from-indigo-700 via-indigo-600 to-cyan-500 p-7 text-white sm:p-9 lg:col-span-5">
            <div class="login-grid-pattern pointer-events-none absolute inset-0"></div>
            <div class="pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-cyan-300/20 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-indigo-950/35 blur-2xl"></div>

            <div class="relative z-10">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-white/25 bg-white/15 text-xl shadow-lg backdrop-blur-md">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>
                        <div>
                            <h2 class="font-heading text-xl font-extrabold tracking-tight leading-none">SiHadir</h2>
                            <p class="mt-1 text-xs text-indigo-100/90">Sistem Informasi Kehadiran Siswa</p>
                        </div>
                    </div>
                    <span class="hidden shrink-0 whitespace-nowrap rounded-full border border-white/20 bg-white/15 px-3 py-1 text-xs font-semibold backdrop-blur-sm sm:inline-flex">
                        Portal Sekolah
                    </span>
                </div>

                <div class="mt-8 lg:mt-10">
                    <h1 class="font-heading text-2xl font-extrabold leading-snug tracking-tight sm:text-3xl">
                        Presensi siswa cepat, akurat, &amp; terpantau real-time.
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-indigo-100/90">
                        Kelola absensi QR harian, rekap keterlambatan, dan laporan akademik sekolah dalam satu platform terpadu.
                    </p>
                </div>
            </div>

            <div class="relative z-10 mt-8 hidden sm:block">
                <div class="animate-float-soft rounded-2xl border border-white/20 bg-white/10 p-4 shadow-xl backdrop-blur-md">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl border border-emerald-300/30 bg-emerald-400/20 text-emerald-200">
                                <i class="fa-solid fa-check text-sm"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-white">Scan QR Aktif</p>
                                <p class="text-xs text-indigo-100/80">Sinkronisasi otomatis wali kelas</p>
                            </div>
                        </div>
                        <span class="rounded-lg bg-white/15 px-2.5 py-1 text-xs font-bold tracking-wide">Real-time</span>
                    </div>
                    <div class="mt-3 grid grid-cols-3 gap-2 border-t border-white/15 pt-3 text-center">
                        <div class="rounded-xl bg-white/10 px-2 py-2">
                            <p class="text-xs font-bold">QR Instan</p>
                            <p class="text-[11px] text-indigo-100/80">&lt; 1 detik</p>
                        </div>
                        <div class="rounded-xl bg-white/10 px-2 py-2">
                            <p class="text-xs font-bold">Rekap</p>
                            <p class="text-[11px] text-indigo-100/80">Otomatis</p>
                        </div>
                        <div class="rounded-xl bg-white/10 px-2 py-2">
                            <p class="text-xs font-bold">Akses</p>
                            <p class="text-[11px] text-indigo-100/80">Multi-peran</p>
                        </div>
                    </div>
                </div>
            </div>

            <p class="relative z-10 mt-6 hidden text-xs text-indigo-100/75 lg:block">
                &copy; {{ date('Y') }} SiHadir &bull; Smart Attendance System
            </p>
        </section>

        <!-- Panel Form Login -->
        <section class="flex flex-col justify-center bg-white p-7 sm:p-10 lg:col-span-7 lg:p-12">
            <div class="mx-auto w-full max-w-md">
                <div class="mb-7">
                    <h2 class="font-heading text-2xl font-extrabold tracking-tight text-slate-900">Masuk ke Akun Anda</h2>
                    <p class="mt-1.5 text-sm text-slate-500">
                        Masukkan alamat email dan kata sandi untuk mengakses sistem.
                    </p>
                </div>

                @if(session('success'))
                    <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                        <i class="fa-solid fa-circle-check mt-0.5 text-emerald-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                        <div class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-exclamation mt-0.5 text-rose-600"></i>
                            <ul class="list-disc space-y-0.5 pl-4">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form id="login-form" method="post" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="login-email" class="mb-1.5 block text-sm font-semibold text-slate-700">Alamat email</label>
                        <div class="relative flex items-center">
                            <span class="pointer-events-none absolute left-3.5 text-slate-400">
                                <i class="fa-regular fa-envelope text-sm"></i>
                            </span>
                            <input
                                id="login-email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@sihadir.sch.id"
                                required
                                autofocus
                                autocomplete="username"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3 pl-10 pr-4 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/15"
                            >
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-2">
                            <label for="login-password" class="block text-sm font-semibold text-slate-700">Kata sandi</label>
                            <a href="{{ route('password-reset-request.create') }}" class="text-xs font-semibold text-indigo-600 transition hover:text-indigo-700 hover:underline">
                                Lupa kata sandi?
                            </a>
                        </div>
                        <div class="relative flex items-center">
                            <span class="pointer-events-none absolute left-3.5 text-slate-400">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </span>
                            <input
                                id="login-password"
                                type="password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                required
                                autocomplete="current-password"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3 pl-10 pr-12 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/15"
                            >
                            <button
                                type="button"
                                id="toggle-login-password"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 transition hover:text-indigo-600 focus:outline-none"
                            >
                                <i class="fa-solid fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember" class="inline-flex cursor-pointer select-none items-center gap-2.5 text-sm text-slate-600 hover:text-slate-800">
                            <input
                                id="remember"
                                type="checkbox"
                                name="remember"
                                value="1"
                                @checked(old('remember'))
                                class="h-4 w-4 rounded border-slate-300 text-indigo-600 accent-indigo-600 focus:ring-indigo-500"
                            >
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <button
                        id="login-submit-btn"
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-blue-600 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-500/25 transition hover:-translate-y-0.5 hover:from-indigo-700 hover:to-blue-700 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-75"
                    >
                        <span id="login-submit-label">Masuk</span>
                        <i id="login-submit-icon" class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </form>

                <div class="mt-7 border-t border-slate-100 pt-6 text-center">
                    <p class="text-sm text-slate-500">
                        Belum memiliki akun sekolah?
                        <a href="{{ route('register.create') }}" class="ml-1 font-semibold text-indigo-600 transition hover:text-indigo-700 hover:underline">
                            Daftar sekarang
                        </a>
                    </p>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
@push('scripts')
<script>
const passwordInput = document.getElementById('login-password');
const passwordToggle = document.getElementById('toggle-login-password');
const loginForm = document.getElementById('login-form');
const submitBtn = document.getElementById('login-submit-btn');
const submitLabel = document.getElementById('login-submit-label');
const submitIcon = document.getElementById('login-submit-icon');

if (passwordToggle && passwordInput) {
    passwordToggle.addEventListener('click', () => {
        const isHidden = passwordInput.type === 'password';
        passwordInput.type = isHidden ? 'text' : 'password';
        passwordToggle.setAttribute('aria-pressed', String(isHidden));
        passwordToggle.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        passwordToggle.innerHTML = `<i class="fa-solid fa-${isHidden ? 'eye-slash' : 'eye'} text-sm"></i>`;
    });
}

if (loginForm && submitBtn) {
    loginForm.addEventListener('submit', () => {
        submitBtn.disabled = true;
        if (submitLabel) submitLabel.textContent = 'Memproses...';
        if (submitIcon) submitIcon.className = 'fa-solid fa-circle-notch fa-spin text-xs';
    });
}
</script>
@endpush
