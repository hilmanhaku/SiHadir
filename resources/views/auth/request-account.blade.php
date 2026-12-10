@extends('layouts.app')
@section('title', 'Registrasi')
@section('content')
<div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-slate-100 via-blue-50 to-slate-200 p-4">
    <div class="w-full max-w-lg rounded-3xl border border-slate-200 bg-white p-7 shadow-xl">
        <a href="{{ route('login') }}" class="text-xs font-semibold text-blue-700"><i class="fa-solid fa-arrow-left mr-1"></i>Kembali ke login</a>
        <h1 class="mt-4 text-2xl font-extrabold">Registrasi Akun Siswa</h1>
        <p class="mt-1 text-sm text-slate-500">Lengkapi data berikut. Akun akan aktif setelah divalidasi dan disetujui administrator.</p>
        @if($errors->any())
            <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc pl-4">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form method="post" action="{{ route('register.store') }}" class="mt-5 space-y-4">
            @csrf
            <label class="block text-sm font-semibold">Nama lengkap<input name="name" value="{{ old('name') }}" required maxlength="255" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"></label>
            <label class="block text-sm font-semibold">Alamat email<input type="email" name="email" value="{{ old('email') }}" required maxlength="255" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"></label>
            <label class="block text-sm font-semibold">NIS<input name="nis" value="{{ old('nis') }}" required maxlength="30" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"></label>
            <label class="block text-sm font-semibold">Kata sandi<input type="password" name="password" required minlength="8" autocomplete="new-password" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"></label>
            <label class="block text-sm font-semibold">Ulangi kata sandi<input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"></label>
            <label class="block text-sm font-semibold">Catatan (opsional)<textarea name="note" rows="3" maxlength="1000" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">{{ old('note') }}</textarea></label>
            <button class="w-full rounded-xl bg-blue-600 py-3 text-sm font-bold text-white">Kirim registrasi</button>
        </form>
    </div>
</div>
@endsection
