@extends('layouts.app')
@section('title', 'Mata Pelajaran')
@section('content')
<section class="grid gap-5 lg:grid-cols-3">
    <div class="h-fit rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="mb-4 text-lg font-extrabold">Tambah mata pelajaran</h2>
        <form method="post" action="{{ route('subjects.store') }}" class="space-y-3">@csrf
            <label class="block text-sm font-medium">Kode<input name="code" required class="mt-1 w-full rounded-xl border px-3 py-2"></label>
            <label class="block text-sm font-medium">Nama mata pelajaran<input name="name" required class="mt-1 w-full rounded-xl border px-3 py-2"></label>
            <label class="block text-sm font-medium">Jam pelajaran per minggu<input type="number" min="0" max="40" name="weekly_hours" value="4" required class="mt-1 w-full rounded-xl border px-3 py-2"></label>
            <button class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-bold text-white">Simpan mapel</button>
        </form>
    </div>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white lg:col-span-2">
        <table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Mata pelajaran</th><th class="px-4 py-3">Jam/minggu</th><th class="px-4 py-3">Aksi</th></tr></thead>
        <tbody class="divide-y divide-slate-100">@forelse($subjects as $subject)
            <tr><td class="px-4 py-3 font-mono font-bold text-blue-700">{{ $subject->code }}</td><td class="px-4 py-3 font-semibold">{{ $subject->name }}</td><td class="px-4 py-3">{{ $subject->weekly_hours }} JP</td><td class="whitespace-nowrap px-4 py-3">
                <details class="inline"><summary class="cursor-pointer rounded-lg px-2 py-1 text-blue-600 hover:bg-blue-50"><i class="fa-solid fa-pen"></i></summary><form method="post" action="{{ route('subjects.update', $subject) }}" class="fixed inset-0 z-30 flex items-center justify-center bg-slate-950/50 p-4">@csrf @method('put')<div class="w-full max-w-md space-y-3 rounded-2xl bg-white p-6 shadow-xl"><h3 class="font-bold">Ubah mata pelajaran</h3><input name="code" value="{{ $subject->code }}" required class="w-full rounded-xl border px-3 py-2"><input name="name" value="{{ $subject->name }}" required class="w-full rounded-xl border px-3 py-2"><input type="number" min="0" max="40" name="weekly_hours" value="{{ $subject->weekly_hours }}" required class="w-full rounded-xl border px-3 py-2"><div class="flex justify-end gap-2"><button type="button" onclick="this.closest('details').removeAttribute('open')" class="rounded-xl border px-4 py-2">Batal</button><button class="rounded-xl bg-blue-600 px-4 py-2 font-bold text-white">Simpan</button></div></div></form></details>
                <form method="post" action="{{ route('subjects.destroy', $subject) }}" class="inline" onsubmit="return confirm('Hapus mata pelajaran ini? Mapel yang sudah dipakai tidak dapat dihapus.')">@csrf @method('delete')<button class="rounded-lg px-2 py-1 text-rose-600 hover:bg-rose-50"><i class="fa-solid fa-trash"></i></button></form>
            </td></tr>
        @empty<tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">Belum ada mata pelajaran.</td></tr>@endforelse</tbody></table>
    </div>
</section>
@endsection
