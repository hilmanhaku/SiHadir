@extends('layouts.app')
@section('title', 'Riwayat Kehadiran')
@section('content')
<section class="flex flex-wrap items-end justify-between gap-3">
    <div><h2 class="text-xl font-extrabold">Riwayat kehadiran</h2><p class="mt-1 text-sm text-slate-500">Catatan absensi yang tersimpan di database.</p></div>
    <a href="{{ route('attendance.create') }}" class="no-print rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700"><i class="fa-solid fa-qrcode mr-1"></i>Input kehadiran</a>
</section>
<form method="get" class="no-print grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-4">
    <input type="date" name="date" value="{{ request('date') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
    <select name="classroom_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Semua kelas</option>@foreach($classrooms as $classroom)<option value="{{ $classroom->id }}" @selected(request('classroom_id') == $classroom->id)>{{ $classroom->name }}</option>@endforeach</select>
    <select name="status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Semua status</option>@foreach(['hadir','terlambat','izin','sakit','alpa'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>@endforeach</select>
    <div class="flex gap-2"><input name="q" value="{{ request('q') }}" placeholder="Nama / NIS" class="min-w-0 flex-1 rounded-xl border border-slate-200 px-3 py-2 text-sm"><button class="rounded-xl bg-slate-900 px-4 text-sm font-semibold text-white">Filter</button></div>
</form>
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="overflow-x-auto"><table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Tanggal / waktu</th><th class="px-4 py-3">Siswa</th><th class="px-4 py-3">Kelas / mapel</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Metode</th><th class="px-4 py-3">Lokasi / bukti</th>@if(auth()->user()->isAdmin())<th class="no-print px-4 py-3">Aksi</th>@endif</tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($attendances as $record)
            <tr>
                <td class="whitespace-nowrap px-4 py-3">{{ $record->attendance_date->format('d/m/Y') }}<div class="text-xs text-slate-400">{{ $record->recorded_at ? substr($record->recorded_at,0,5).' WIB' : '-' }}</div></td>
                <td class="px-4 py-3 font-semibold">{{ $record->student->name }}<div class="text-xs font-normal text-slate-400">NIS {{ $record->student->nis }}</div></td>
                <td class="px-4 py-3">{{ $record->student->classroom->name }}<div class="max-w-56 truncate text-xs text-slate-500">{{ $record->subject->name }}</div></td>
                <td class="px-4 py-3"><x-status-badge :status="$record->status" />@if($record->note)<div class="mt-1 max-w-48 truncate text-xs text-slate-400">{{ $record->note }}</div>@endif</td>
                <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold">{{ $record->method === 'qr' ? 'QR' : ($record->method === 'self' ? 'Mandiri' : 'Manual') }}</span></td>
                <td class="px-4 py-3">
                    @if($record->latitude !== null && $record->longitude !== null)
                        <a href="https://www.google.com/maps?q={{ $record->latitude }},{{ $record->longitude }}" target="_blank" rel="noopener" class="block text-xs font-semibold text-blue-600">Lihat lokasi</a>
                        <span class="text-[10px] text-slate-400">Akurasi ±{{ $record->location_accuracy ?? '?' }} m</span>
                    @endif
                    @if($record->evidence_path)<a href="{{ Storage::disk('public')->url($record->evidence_path) }}" target="_blank" rel="noopener" class="block text-xs font-semibold text-blue-600">Lihat berkas</a>@elseif($record->latitude === null)<span class="text-slate-300">-</span>@endif
                </td>
                @if(auth()->user()->isAdmin())<td class="no-print px-4 py-3"><form method="post" action="{{ route('attendance.destroy', $record) }}" onsubmit="return confirm('Hapus catatan kehadiran ini?')">@csrf @method('delete')<button class="text-rose-600 hover:text-rose-800"><i class="fa-solid fa-trash"></i></button></form></td>@endif
            </tr>
        @empty<tr><td colspan="7" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada catatan kehadiran untuk filter ini.</td></tr>@endforelse
        </tbody>
    </table></div>
</section>
<div class="no-print">{{ $attendances->links() }}</div>
@endsection
