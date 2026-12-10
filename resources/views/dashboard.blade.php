@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<section class="flex flex-col justify-between gap-5 rounded-2xl bg-gradient-to-r from-slate-950 via-blue-950 to-blue-800 p-5 text-white shadow-md sm:p-6 lg:flex-row lg:items-center">
    <div>
        <p class="mb-2 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-blue-100"><span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>{{ now()->translatedFormat('l, d F Y') }} · Sistem QR Kokarde Aktif</p>
        <h2 class="font-heading text-xl font-extrabold sm:text-2xl">Halo, {{ auth()->user()->name }}!</h2>
        <p class="mt-1 max-w-2xl text-xs text-blue-100 sm:text-sm">Pindai kokarde QR siswa saat masuk kelas untuk pencatatan kehadiran otomatis secara real-time.</p>
    </div>
    <div class="flex flex-wrap gap-2.5">
        <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold hover:bg-white/20 sm:text-sm"><i class="fa-solid fa-id-card"></i>Cetak Kokarde</a>
        <a href="{{ route('attendance.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 py-2.5 text-xs font-bold shadow-md hover:bg-emerald-600 sm:text-sm"><i class="fa-solid fa-qrcode"></i>Buka Scanner QR</a>
    </div>
</section>
<section class="grid gap-5 lg:grid-cols-2">
    <div class="rounded-2xl border border-amber-200 bg-white p-5">
        <div class="flex items-center gap-2"><i class="fa-solid fa-bullhorn text-amber-500"></i><h3 class="font-bold">Pengumuman Sekolah &amp; Berita</h3></div>
        <div class="mt-4 space-y-3">@forelse($announcements as $announcement)<article class="rounded-xl bg-amber-50/60 p-4">@if($announcement->image_path)<img src="{{ Storage::disk('public')->url($announcement->image_path) }}" alt="{{ $announcement->title }}" class="mb-3 max-h-72 w-full rounded-xl object-contain">@endif<h4 class="font-bold">{{ $announcement->title }}</h4><p class="mt-1 text-xs text-slate-600">{{ $announcement->content }}</p>@if($announcement->link)<a href="{{ $announcement->link }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex text-xs font-bold text-blue-700"><i class="fa-solid fa-arrow-up-right-from-square mr-1"></i>Baca berita selengkapnya</a>@endif<p class="mt-2 text-[10px] text-slate-400">{{ $announcement->published_at->translatedFormat('d M Y H:i') }} · {{ $announcement->user->name }}</p></article>@empty<p class="text-sm text-slate-500">Belum ada pengumuman aktif.</p>@endforelse</div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between"><h3 class="font-bold">Jadwal Pelajaran Hari Ini</h3><a href="{{ route('schedules.index') }}" class="text-xs font-semibold text-blue-600">Kelola jadwal</a></div>
        <div class="mt-4 space-y-3">@forelse($schedules as $schedule)<div class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 p-3"><div><p class="text-xs font-bold text-slate-800">{{ $schedule->subject->name }}</p><p class="text-[11px] text-slate-500">{{ substr($schedule->start_time,0,5) }}–{{ substr($schedule->end_time,0,5) }} · {{ $schedule->classroom->name }} · {{ $schedule->room ?: 'Ruangan belum ditentukan' }}</p></div><a href="{{ route('attendance.create', ['classroom_id'=>$schedule->classroom_id,'subject_id'=>$schedule->subject_id]) }}" class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700"><i class="fa-solid fa-qrcode mr-1"></i>Mulai Sesi</a></div>@empty<p class="text-sm text-slate-500">Tidak ada jadwal hari ini.</p>@endforelse</div>
    </div>
</section>
<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([
        ['Total Siswa Aktif', $studentCount, 'fa-user-graduate', 'blue', '100% Terdaftar QR', 'text-emerald-600'],
        ['Total Rombel Kelas', $classroomCount, 'fa-school', 'indigo', 'TA 2026/2027', 'text-slate-400'],
        ['Hadir Hari Ini', $todayPresent, 'fa-user-check', 'emerald', $qrTodayCount.' via Scan QR Kokarde', 'text-emerald-600'],
        ['Tidak Hadir Hari Ini', max($studentCount - $todayPresent, 0), 'fa-user-xmark', 'rose', ($counts->get('izin', 0).' Izin · '.$counts->get('sakit', 0).' Sakit · '.$counts->get('alpa', 0).' Alpa'), 'text-slate-500'],
    ] as [$label, $count, $icon, $color, $detail, $detailColor])
        <div class="flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-{{ $color }}-50 text-xl text-{{ $color }}-600"><i class="fa-solid {{ $icon }}"></i></div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-500">{{ $label }}</p>
                <p class="mt-0.5 font-heading text-2xl font-extrabold text-slate-900">{{ $count }}@if($loop->index === 2)<span class="ml-1 text-xs font-normal text-slate-400">({{ $todayAttendancePercentage }}%)</span>@endif</p>
                <p class="mt-0.5 truncate text-[11px] font-medium {{ $detailColor }}">{{ $detail }}</p>
            </div>
        </div>
    @endforeach
</section>
<section class="grid gap-5 lg:grid-cols-12">
    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm lg:col-span-8">
        <h3 class="font-heading font-bold text-slate-900">Grafik Tren Kehadiran 7 Hari Terakhir</h3>
        <p class="text-xs text-slate-500">Perbandingan status Hadir, Izin, Sakit, dan Alpa per hari</p>
        <div class="mt-4 h-64"><canvas id="attendanceChart"></canvas></div>
    </div>
    <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm lg:col-span-4">
        <div><h3 class="font-heading font-bold text-slate-900">Komposisi 30 Hari</h3><p class="text-xs text-slate-500">Persentase keseluruhan status</p></div>
        <div class="relative my-2 flex h-48 items-center justify-center">
            <canvas id="compositionChart"></canvas>
            <div class="pointer-events-none absolute text-center"><span class="block font-heading text-xl font-extrabold text-slate-900">{{ $compositionPercentages->get('hadir') }}%</span><span class="text-[10px] font-bold uppercase text-slate-400">Rata-rata Hadir</span></div>
        </div>
        <div class="grid grid-cols-2 gap-2 border-t border-slate-100 pt-3 text-xs">
            @foreach(['hadir'=>'emerald','izin'=>'amber','sakit'=>'sky','alpa'=>'rose'] as $status=>$color)
                <div class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-{{ $color }}-500"></span><span class="capitalize">{{ $status }}</span> ({{ $compositionPercentages->get($status) }}%)</div>
            @endforeach
        </div>
    </div>
</section>
<section class="overflow-hidden rounded-2xl border border-rose-200/80 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-rose-100 bg-rose-50/70 px-5 py-4">
        <div class="flex items-center gap-2.5"><span class="flex h-8 w-8 items-center justify-center rounded-xl bg-rose-100 text-rose-600"><i class="fa-solid fa-triangle-exclamation"></i></span><div><h3 class="font-heading text-sm font-bold text-rose-950 sm:text-base">Peringatan Siswa Berisiko</h3><p class="text-xs text-rose-700">Kehadiran &lt; 75% atau alpa 3 kali dalam 30 hari terakhir</p></div></div>
        <span class="rounded-full bg-rose-600 px-2.5 py-1 text-xs font-bold text-white">{{ $riskStudents->count() }} Siswa Perlu Perhatian</span>
    </div>
    @if($riskStudents->isEmpty())
        <p class="p-5 text-sm text-slate-500"><i class="fa-solid fa-circle-check mr-2 text-emerald-500"></i>Tidak ada siswa berisiko pada periode ini.</p>
    @else
    <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500"><tr><th class="px-4 py-3">Siswa</th><th class="px-4 py-3">Kelas</th><th class="px-4 py-3 text-center">Jumlah Alpa</th><th class="px-4 py-3 text-center">% Kehadiran</th><th class="px-4 py-3 text-right">Tindakan Cepat</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
        @foreach($riskStudents as $risk)
            @php($student = $risk['student'])
            @php($phone = preg_replace('/\D/', '', (string) $student->guardian_phone))
            @php($phone = str_starts_with($phone, '0') ? '62'.substr($phone, 1) : $phone)
            @php($message = urlencode("Assalamualaikum Bapak/Ibu Wali dari {$student->name} ({$student->classroom->name}). Kami menginformasikan bahwa ananda tercatat alpa {$risk['alpa']} kali dengan persentase kehadiran {$risk['percentage']}%. Mohon konfirmasinya. Terima kasih."))
            <tr class="hover:bg-rose-50/30"><td class="px-4 py-3 font-semibold text-slate-900">{{ $student->name }} <span class="text-xs font-normal text-slate-400">({{ $student->nis }})</span></td><td class="px-4 py-3"><span class="rounded bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700">{{ $student->classroom->name }}</span></td><td class="px-4 py-3 text-center font-bold text-rose-600">{{ $risk['alpa'] }}x Alpa</td><td class="px-4 py-3 text-center"><span class="rounded-full bg-rose-100 px-2.5 py-1 text-xs font-bold text-rose-700">{{ $risk['percentage'] }}%</span></td><td class="px-4 py-3 text-right">@if($phone)<a href="https://wa.me/{{ $phone }}?text={{ $message }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700"><i class="fa-brands fa-whatsapp text-sm"></i>Hubungi Wali</a>@else<span class="text-xs text-slate-400">Nomor wali belum tersedia</span>@endif</td></tr>
        @endforeach
        </tbody>
    </table></div>
    @endif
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
    options:{responsive:true,maintainAspectRatio:false,interaction:{intersect:false,mode:'index'},plugins:{legend:{position:'bottom',labels:{boxWidth:10,usePointStyle:true,padding:16}}},scales:{x:{stacked:true,grid:{display:false}},y:{stacked:true,beginAtZero:true,ticks:{precision:0}}}}
});
new Chart(document.getElementById('compositionChart'), {
    type:'doughnut',
    data:{labels:['Hadir','Izin','Sakit','Alpa'],datasets:[{data:@json($compositionChartData),backgroundColor:['#10b981','#f59e0b','#0ea5e9','#ef4444'],borderWidth:0,hoverOffset:4}]},
    options:{responsive:true,maintainAspectRatio:false,cutout:'72%',plugins:{legend:{display:false},tooltip:{callbacks:{label:(context)=>`${context.label}: ${context.parsed} catatan`}}}}
});
</script>
@endpush
