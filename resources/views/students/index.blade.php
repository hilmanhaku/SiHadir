@extends('layouts.app')
@section('title', 'Data Siswa')
@section('content')
<section class="flex flex-wrap items-center justify-between gap-3">
    <div><h2 class="text-xl font-extrabold">Data siswa & kokarde QR</h2><p class="mt-1 text-sm text-slate-500">Token QR dibuat otomatis dan tersimpan bersama data siswa.</p></div>
    <div class="flex gap-2">
        <form method="post" action="{{ route('students.import') }}" enctype="multipart/form-data" class="no-print flex gap-2">@csrf<input type="file" name="file" accept=".csv,.txt,.xlsx" required class="max-w-44 text-xs"><button class="rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-700"><i class="fa-solid fa-file-import mr-1"></i>Impor CSV/Excel</button></form>
        <button onclick="window.print()" class="no-print rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold hover:bg-slate-50"><i class="fa-solid fa-print mr-2"></i>Cetak kartu</button>
        @if(auth()->user()->isAdmin())<a href="{{ route('students.create') }}" class="no-print rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-blue-700"><i class="fa-solid fa-plus mr-1"></i>Tambah siswa</a>@endif
    </div>
</section>
<form method="get" class="no-print grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-3">
    <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIS..." class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
    <select name="classroom_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Semua kelas</option>@foreach($classrooms as $classroom)<option value="{{ $classroom->id }}" @selected(request('classroom_id') == $classroom->id)>{{ $classroom->name }}</option>@endforeach</select>
    <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Terapkan filter</button>
</form>
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="overflow-x-auto"><table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Nama siswa</th><th class="px-4 py-3">NIS / Token</th><th class="px-4 py-3">Kelas</th><th class="px-4 py-3">Wali</th>@if(auth()->user()->isAdmin())<th class="no-print px-4 py-3 text-right">Aksi</th>@endif</tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($students as $student)
            <tr class="align-top">
                <td class="px-4 py-3"><div class="flex items-center gap-3"><img src="{{ $student->photo_path ? Storage::disk('public')->url($student->photo_path) : 'https://ui-avatars.com/api/?name='.urlencode($student->name).'&background=DBEAFE&color=1D4ED8' }}" alt="" class="h-10 w-10 rounded-xl object-cover"><div><div class="font-bold">{{ $student->name }}</div><div class="text-xs text-slate-400">{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }} · {{ $student->guardian_phone ?: 'No. wali belum diisi' }}</div></div></div></td>
                <td class="px-4 py-3"><div class="font-mono text-xs font-semibold">{{ $student->nis }}</div><div class="mt-1 max-w-48 break-all font-mono text-[10px] text-blue-600">{{ $student->qr_token }}</div></td>
                <td class="px-4 py-3">{{ $student->classroom->name }}</td>
                <td class="px-4 py-3">
                    <div class="qr-code mb-1" data-qr="{{ $student->qr_token }}"></div><span class="text-[10px] text-slate-500">Kokarde QR</span>
                </td>
                @if(auth()->user()->isAdmin())
                <td class="no-print px-4 py-3 text-right">
                    <a href="{{ route('students.edit', $student) }}" class="rounded-lg px-2 py-1 text-blue-600 hover:bg-blue-50"><i class="fa-solid fa-pen"></i></a>
                    <form method="post" action="{{ route('students.destroy', $student) }}" class="inline" onsubmit="return confirm('Hapus data siswa ini? Riwayat kehadirannya ikut terhapus.')">@csrf @method('delete')<button class="rounded-lg px-2 py-1 text-rose-600 hover:bg-rose-50"><i class="fa-solid fa-trash"></i></button></form>
                </td>@endif
            </tr>
        @empty<tr><td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">Data siswa belum tersedia.</td></tr>@endforelse
        </tbody>
    </table></div>
</section>
<div class="no-print">{{ $students->links() }}</div>
<style>@media print { .qr-code { display:block !important; } .qr-code canvas { width:80px!important;height:80px!important; } tr { break-inside:avoid; } }</style>
@endsection
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>document.querySelectorAll('.qr-code').forEach(el => new QRCode(el,{text:el.dataset.qr,width:76,height:76,correctLevel:QRCode.CorrectLevel.M}));</script>
@endpush
