@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<section class="rounded-2xl bg-gradient-to-r from-slate-950 via-blue-950 to-blue-800 p-6 text-white shadow">
    <p class="mb-2 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs text-blue-100"><span class="h-2 w-2 rounded-full bg-emerald-400"></span>SiHadir aktif · {{ now()->translatedFormat('l, d F Y') }}</p>
    <h2 class="text-2xl font-extrabold">Halo, {{ auth()->user()->name }}!</h2>
    <p class="mt-1 max-w-2xl text-sm text-blue-100">Catat kehadiran secara manual atau pindai QR kokarde siswa. Semua data tersimpan di database.</p>
    <a href="{{ route('attendance.create') }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-bold hover:bg-emerald-600"><i class="fa-solid fa-qrcode"></i> Mulai absensi</a>
</section>
<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([
        ['Siswa terdaftar', $studentCount, 'fa-user-graduate', 'blue'],
        ['Rombel kelas', $classroomCount, 'fa-school', 'indigo'],
        ['Catatan hari ini', $todayCount, 'fa-clipboard-check', 'emerald'],
        ['Hadir hari ini', $counts->get('hadir', 0), 'fa-user-check', 'teal'],
    ] as [$label, $count, $icon, $color])
        <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-{{ $color }}-50 text-xl text-{{ $color }}-600"><i class="fa-solid {{ $icon }}"></i></div>
            <div><p class="text-xs text-slate-500">{{ $label }}</p><p class="text-2xl font-extrabold text-slate-900">{{ $count }}</p></div>
        </div>
    @endforeach
</section>
<section class="grid gap-5 lg:grid-cols-5">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 lg:col-span-3">
        <h3 class="font-bold">Tren kehadiran 7 hari terakhir</h3>
        <div class="mt-4 h-64"><canvas id="attendanceChart"></canvas></div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 lg:col-span-2">
        <div class="mb-4 flex items-center justify-between"><h3 class="font-bold">Ringkasan status hari ini</h3><span class="text-xs text-slate-400">{{ $todayCount }} catatan</span></div>
        <div class="space-y-3">
            @foreach(['hadir'=>'emerald','izin'=>'amber','sakit'=>'sky','alpa'=>'rose'] as $status=>$color)
                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3"><span class="font-medium capitalize text-slate-700">{{ $status }}</span><span class="rounded-full bg-{{ $color }}-100 px-3 py-1 text-sm font-bold text-{{ $color }}-700">{{ $counts->get($status, 0) }}</span></div>
            @endforeach
        </div>
    </div>
</section>
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4"><h3 class="font-bold">Kehadiran terbaru hari ini</h3><a href="{{ route('attendance.index', ['date'=>now()->toDateString()]) }}" class="text-xs font-semibold text-blue-600">Lihat riwayat</a></div>
    @if($recent->isEmpty())<p class="p-6 text-sm text-slate-500">Belum ada data kehadiran hari ini.</p>
    @else
    <div class="overflow-x-auto"><table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Siswa</th><th class="px-5 py-3">Kelas</th><th class="px-5 py-3">Mapel</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Waktu</th></tr></thead>
        <tbody class="divide-y divide-slate-100">@foreach($recent as $record)
            <tr><td class="px-5 py-3 font-semibold">{{ $record->student->name }} <span class="text-xs font-normal text-slate-400">{{ $record->student->nis }}</span></td><td class="px-5 py-3">{{ $record->student->classroom->name }}</td><td class="px-5 py-3">{{ $record->subject->name }}</td><td class="px-5 py-3"><x-status-badge :status="$record->status" /></td><td class="px-5 py-3">{{ substr($record->recorded_at, 0, 5) }}</td></tr>
        @endforeach</tbody>
    </table></div>@endif
</section>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('attendanceChart'), {
    type: 'bar',
    data: { labels: @json($trend->pluck('label')), datasets: [
        {label:'Hadir',data:@json($trend->pluck('hadir')),backgroundColor:'#10b981',borderRadius:5},
        {label:'Izin',data:@json($trend->pluck('izin')),backgroundColor:'#f59e0b',borderRadius:5},
        {label:'Sakit',data:@json($trend->pluck('sakit')),backgroundColor:'#0ea5e9',borderRadius:5},
        {label:'Alpa',data:@json($trend->pluck('alpa')),backgroundColor:'#ef4444',borderRadius:5}
    ]},
    options:{responsive:true,maintainAspectRatio:false,scales:{x:{stacked:true,grid:{display:false}},y:{stacked:true,beginAtZero:true,ticks:{precision:0}}}}
});
</script>
@endpush
