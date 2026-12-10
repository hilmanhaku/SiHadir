@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('content')
<section class="grid gap-5 lg:grid-cols-3">
    <div class="h-fit rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="mb-4 text-lg font-extrabold">Tambah akun</h2>
        <form method="post" action="{{ route('users.store') }}" class="space-y-3">@csrf
            <label class="block text-sm font-medium">Nama<input name="name" required class="mt-1 w-full rounded-xl border px-3 py-2"></label>
            <label class="block text-sm font-medium">Email<input type="email" name="email" required class="mt-1 w-full rounded-xl border px-3 py-2"></label>
            <label class="block text-sm font-medium">Role<select name="role" class="mt-1 w-full rounded-xl border px-3 py-2"><option value="guru">Guru</option><option value="admin">Admin</option></select></label>
            <label class="block text-sm font-medium">Kata sandi sementara<input type="password" name="password" minlength="8" required class="mt-1 w-full rounded-xl border px-3 py-2"></label>
            <button class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-bold text-white">Buat akun</button>
        </form>
    </div>
    <div class="space-y-3 lg:col-span-2">
        @foreach($users as $user)
        <details class="rounded-2xl border border-slate-200 bg-white p-4">
            <summary class="flex cursor-pointer list-none items-center justify-between"><div class="font-bold">{{ $user->name }} <span class="ml-2 rounded-full bg-slate-100 px-2 py-1 text-[10px] uppercase">{{ $user->role }}</span><div class="mt-1 text-xs font-normal text-slate-500">{{ $user->email }}</div></div><i class="fa-solid fa-pen text-sm text-slate-400"></i></summary>
            <form method="post" action="{{ route('users.update', $user) }}" class="mt-4 grid gap-3 border-t pt-4 sm:grid-cols-2">@csrf @method('put')
                <input name="name" value="{{ $user->name }}" required class="rounded-xl border px-3 py-2 text-sm"><input name="email" type="email" value="{{ $user->email }}" required class="rounded-xl border px-3 py-2 text-sm">
                <select name="role" class="rounded-xl border px-3 py-2 text-sm"><option value="guru" @selected($user->role === 'guru')>Guru</option><option value="admin" @selected($user->role === 'admin')>Admin</option></select>
                <input type="password" name="password" minlength="8" placeholder="Kata sandi baru (opsional)" class="rounded-xl border px-3 py-2 text-sm">
                <button class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white">Simpan perubahan</button>
                @if(!$user->is(auth()->user()))<button form="delete-user-{{ $user->id }}" class="rounded-xl border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-600">Hapus akun</button>@endif
            </form>
            @if(!$user->is(auth()->user()))<form id="delete-user-{{ $user->id }}" method="post" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini?')">@csrf @method('delete')</form>@endif
        </details>
        @endforeach
    </div>
</section>
@endsection
