@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-slate-100 via-blue-50 to-slate-200 p-4">
    <div class="w-full max-w-md overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl">
        <div class="bg-gradient-to-r from-blue-800 to-blue-600 p-8 text-center text-white">
            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 text-2xl"><i class="fa-solid fa-qrcode"></i></div>
            <h1 class="text-2xl font-extrabold">SiHadir</h1><p class="mt-1 text-sm text-blue-100">Sistem Informasi Kehadiran Siswa</p>
        </div>
        <form method="post" action="{{ route('login.store') }}" class="space-y-4 p-7">
            @csrf
            <label class="block text-sm font-semibold">Alamat email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 font-normal outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </label>
            <label class="block text-sm font-semibold">Kata sandi
                <input type="password" name="password" required autocomplete="current-password" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 font-normal outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </label>
            <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> Ingat saya</label>
            @error('email')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
            <button class="w-full rounded-xl bg-blue-600 py-3 font-bold text-white hover:bg-blue-700">Masuk <i class="fa-solid fa-arrow-right ml-1"></i></button>
            <p class="text-center text-xs text-slate-400">Gunakan akun yang terdaftar oleh administrator.</p>
        </form>
    </div>
</div>
@endsection
