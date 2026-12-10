@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-slate-950 p-4">
    <div class="absolute -left-24 -top-24 h-72 w-72 rounded-full bg-indigo-500/30 blur-3xl"></div>
    <div class="absolute -bottom-24 -right-24 h-80 w-80 rounded-full bg-cyan-400/20 blur-3xl"></div>
    <div class="relative w-full max-w-md overflow-hidden rounded-[2rem] border border-white/10 bg-white/95 shadow-2xl shadow-black/30 backdrop-blur-xl">
        <div class="relative overflow-hidden bg-gradient-to-br from-indigo-700 via-indigo-600 to-cyan-500 p-8 text-center text-white">
            <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full border border-white/15"></div>
            <div class="absolute -bottom-16 -left-8 h-36 w-36 rounded-full border border-white/10"></div>
            <div class="relative mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 text-2xl shadow-inner ring-1 ring-white/20"><i class="fa-solid fa-qrcode"></i></div>
            <h1 class="relative text-3xl font-extrabold tracking-tight">SiHadir</h1><p class="relative mt-1 text-sm text-indigo-100">Sistem Informasi Kehadiran Siswa</p>
        </div>
        @if(session('success'))
            <div class="mx-7 mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mx-7 mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc pl-4">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form method="post" action="{{ route('login.store') }}" class="space-y-4 p-7">
            @csrf
            <label class="block text-sm font-semibold">Alamat email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 font-normal outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </label>
            <label class="block text-sm font-semibold">Kata sandi
                <div class="relative mt-1.5">
                    <input id="login-password" type="password" name="password" required autocomplete="current-password" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 pr-12 font-normal outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <button type="button" id="toggle-login-password" aria-label="Tampilkan kata sandi" aria-pressed="false" class="absolute inset-y-0 right-0 px-4 text-slate-500 hover:text-blue-700"><i class="fa-solid fa-eye"></i></button>
                </div>
            </label>
            <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> Ingat saya</label>
            @error('email')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
            <button class="w-full rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-500 py-3 font-bold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:from-indigo-700 hover:to-indigo-600">Masuk <i class="fa-solid fa-arrow-right ml-1"></i></button>
            <div class="grid gap-2 border-t border-slate-100 pt-4 text-center text-xs sm:grid-cols-2">
                <a href="{{ route('register.create') }}" class="rounded-lg px-3 py-2 font-semibold text-indigo-700 hover:bg-indigo-50">Registrasi</a>
                <a href="{{ route('password-reset-request.create') }}" class="rounded-lg px-3 py-2 font-semibold text-indigo-700 hover:bg-indigo-50">Request reset password</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
const passwordInput = document.getElementById('login-password');
const passwordToggle = document.getElementById('toggle-login-password');

passwordToggle.addEventListener('click', () => {
    const isHidden = passwordInput.type === 'password';
    passwordInput.type = isHidden ? 'text' : 'password';
    passwordToggle.setAttribute('aria-pressed', String(isHidden));
    passwordToggle.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    passwordToggle.innerHTML = `<i class="fa-solid fa-${isHidden ? 'eye-slash' : 'eye'}"></i>`;
});
</script>
@endpush
