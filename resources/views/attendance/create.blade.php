@extends('layouts.app')
@section('title', 'Scan & Input Kehadiran')
@section('content')
<section class="rounded-2xl border border-slate-200 bg-white p-5">
    <div class="mb-4"><h2 class="text-lg font-extrabold">Pencatatan kehadiran kelas</h2><p class="mt-1 text-sm text-slate-500">Pilih kelas, mata pelajaran, dan tanggal sebelum memindai atau mengatur status.</p></div>
    <form method="get" class="grid gap-3 sm:grid-cols-3">
        <label class="text-xs font-semibold text-slate-600">Kelas<select name="classroom_id" onchange="this.form.submit()" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">@foreach($classrooms as $classroom)<option value="{{ $classroom->id }}" @selected($classroomId == $classroom->id)>{{ $classroom->name }}</option>@endforeach</select></label>
        <label class="text-xs font-semibold text-slate-600">Mata pelajaran<select name="subject_id" onchange="this.form.submit()" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">@foreach($subjects as $subject)<option value="{{ $subject->id }}" @selected($subjectId == $subject->id)>{{ $subject->code }} · {{ $subject->name }}</option>@endforeach</select></label>
        <label class="text-xs font-semibold text-slate-600">Tanggal<input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"></label>
    </form>
    @if($schedule)
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">
            <span><i class="fa-solid fa-clock mr-2"></i>Sesi {{ substr($schedule->start_time,0,5) }}–{{ substr($schedule->end_time,0,5) }} · Batas tepat waktu <strong>{{ substr($schedule->late_after,0,5) }}</strong></span>
            <span class="text-xs">Pemindaian melewati batas otomatis berstatus Terlambat.</span>
        </div>
    @endif
</section>
@if($classrooms->isEmpty() || $subjects->isEmpty())
    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">Tambahkan setidaknya satu kelas, mata pelajaran, dan siswa sebelum mulai mencatat absensi.</div>
@else
<section class="grid gap-5 lg:grid-cols-2">
    <div class="rounded-2xl bg-slate-950 p-5 text-white">
        <div class="flex flex-wrap items-center justify-between gap-3"><div><h3 class="font-bold">Pemindai QR kokarde</h3><p class="mt-1 text-xs text-slate-400">Pilih webcam, DroidCam, atau OBS Virtual Camera.</p></div><button id="camera-toggle" type="button" class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-bold hover:bg-emerald-700"><i class="fa-solid fa-camera mr-1"></i>Nyalakan kamera</button></div>
        <div class="mt-4 flex flex-col gap-2 sm:flex-row">
            <select id="camera-select" aria-label="Pilih perangkat kamera" class="min-w-0 flex-1 rounded-xl border border-slate-700 bg-slate-900 px-3 py-2.5 text-sm text-white">
                <option value="">Muat daftar kamera dahulu</option>
            </select>
            <button id="camera-refresh" type="button" class="rounded-xl border border-slate-600 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-slate-800"><i class="fa-solid fa-rotate mr-1"></i>Muat kamera</button>
        </div>
        <div id="qr-reader" class="mx-auto mt-4 hidden max-w-md overflow-hidden rounded-xl"></div>
        <div class="mt-4 border-t border-white/10 pt-4">
            <form id="token-form" class="flex gap-2"><input id="token-input" autocomplete="off" placeholder="Ketik / pindai token QR atau NIS" class="min-w-0 flex-1 rounded-xl border border-slate-700 bg-slate-900 px-3 py-2.5 text-sm text-white placeholder:text-slate-500"><input id="scan-time" type="time" value="{{ now()->format('H:i') }}" class="w-28 rounded-xl border border-slate-700 bg-slate-900 px-2 py-2.5 text-sm text-white" title="Simulasi jam scan"><button class="rounded-xl bg-emerald-600 px-4 text-sm font-bold">Catat hadir</button></form>
            <p id="scan-message" role="status" class="mt-3 min-h-5 text-sm text-emerald-300"></p>
        </div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <h3 class="font-bold">Petunjuk</h3>
        <ul class="mt-3 space-y-2 text-sm text-slate-600"><li><i class="fa-solid fa-check mr-2 text-emerald-600"></i>Pemindaian QR langsung menyimpan status hadir.</li><li><i class="fa-solid fa-check mr-2 text-emerald-600"></i>NIS juga dapat digunakan jika kamera tidak tersedia.</li><li><i class="fa-solid fa-check mr-2 text-emerald-600"></i>Satu catatan per siswa, mapel, dan tanggal; pemindaian berulang tidak menggandakan data.</li></ul>
        <div id="attendance-count" class="mt-5 rounded-xl bg-slate-50 p-3 text-sm text-slate-600">Jumlah siswa: <strong>{{ $students->count() }}</strong></div>
    </div>
</section>
<form method="post" action="{{ route('attendance.store') }}" enctype="multipart/form-data" class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @csrf<input type="hidden" name="classroom_id" value="{{ $classroomId }}"><input type="hidden" name="subject_id" value="{{ $subjectId }}"><input type="hidden" name="attendance_date" value="{{ $date }}">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50 px-5 py-4"><div><h3 class="font-bold">Daftar status siswa</h3><p class="text-xs text-slate-500">{{ $students->count() }} siswa · Status awal yang belum tercatat adalah Alpa</p></div><button type="button" onclick="document.querySelectorAll('.status-select').forEach(el => el.value='hadir')" class="no-print rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold">Atur semua hadir</button></div>
    <div class="overflow-x-auto"><table class="w-full text-left text-sm">
        <thead class="bg-white text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Siswa</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Keterangan</th><th class="px-4 py-3">Lampiran izin/sakit</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($students as $index => $student)
            @php($current = $student->attendances->first())
            <tr><td class="whitespace-nowrap px-4 py-3 font-semibold">{{ $student->name }}<div class="text-xs font-normal text-slate-400">{{ $student->nis }}</div></td>
                <td class="px-4 py-3"><input type="hidden" name="records[{{ $index }}][student_id]" value="{{ $student->id }}"><select name="records[{{ $index }}][status]" class="status-select rounded-lg border border-slate-200 px-2 py-2 text-sm">                @foreach(['hadir','terlambat','izin','sakit','alpa'] as $status)<option value="{{ $status }}" @selected(old("records.$index.status", $current?->status ?? 'alpa') === $status)>{{ ucfirst($status) }}</option>@endforeach</select><input type="hidden" name="records[{{ $index }}][method]" value="{{ old("records.$index.method", $current?->method ?? 'manual') }}"></td>
                <td class="px-4 py-3"><input name="records[{{ $index }}][note]" value="{{ old("records.$index.note", $current?->note) }}" maxlength="1000" placeholder="Opsional" class="w-40 rounded-lg border border-slate-200 px-2 py-2 text-sm"></td>
                <td class="px-4 py-3"><input type="file" name="evidence[{{ $student->id }}]" accept=".jpg,.jpeg,.png,.pdf" class="max-w-44 text-xs text-slate-500"></td>
            </tr>
        @empty<tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada siswa pada kelas ini.</td></tr>@endforelse
        </tbody>
    </table></div>
    @if($students->isNotEmpty())<div class="flex justify-end border-t border-slate-100 p-4"><button class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-blue-700"><i class="fa-solid fa-floppy-disk mr-2"></i>Simpan semua status</button></div>@endif
</form>
@endif
@endsection
@push('scripts')
@if($classrooms->isNotEmpty() && $subjects->isNotEmpty())
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
@php($lateAfter = $schedule ? substr($schedule->late_after, 0, 5) : null)
@php($scanOptions = ['classroom_id' => $classroomId, 'subject_id' => $subjectId, 'attendance_date' => $date, 'late_after' => $lateAfter])
const scanUrl = @json(route('attendance.scan'));
const scanOptions = @json($scanOptions);
const scanMessage = document.getElementById('scan-message');
const cameraSelect = document.getElementById('camera-select');
const cameraToggle = document.getElementById('camera-toggle');
let qrScanner = null;
let scanBusy = false;
async function submitScan(token) {
    if (scanBusy || !token.trim()) return;
    scanBusy = true;
    scanMessage.className = 'mt-3 min-h-5 text-sm text-slate-300';
    scanMessage.textContent = 'Memeriksa kode...';
    try {
        const response = await fetch(scanUrl, {
            method: 'POST',
            headers: {'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
            body: JSON.stringify({...scanOptions, token:token.trim(), scan_time:document.getElementById('scan-time').value})
        });
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || Object.values(data.errors || {}).flat().join(' ') || 'Pemindaian gagal.');
        scanMessage.className = `mt-3 min-h-5 text-sm ${data.duplicate ? 'text-amber-300' : 'text-emerald-300'}`;
        scanMessage.textContent = data.message;
        if (!data.duplicate) setTimeout(() => window.location.reload(), 900);
    } catch (error) {
        scanMessage.className = 'mt-3 min-h-5 text-sm text-rose-300';
        scanMessage.textContent = error.message;
    } finally { scanBusy = false; }
}
document.getElementById('token-form').addEventListener('submit', event => {
    event.preventDefault();
    const input = document.getElementById('token-input');
    submitScan(input.value);
    input.select();
});
async function loadCameras() {
    if (!window.Html5Qrcode) {
        throw new Error('Library pemindai QR tidak dapat dimuat.');
    }
    const cameras = await Html5Qrcode.getCameras();
    if (!cameras.length) {
        throw new Error('Tidak ada kamera terdeteksi. Hubungkan DroidCam atau nyalakan OBS Virtual Camera, lalu coba lagi.');
    }
    const selectedId = cameraSelect.value;
    cameraSelect.innerHTML = '<option value="">Pilih perangkat kamera</option>';
    cameras.forEach((camera, index) => {
        const option = document.createElement('option');
        option.value = camera.id;
        option.textContent = camera.label || `Kamera ${index + 1}`;
        cameraSelect.appendChild(option);
    });
    const preferred = cameras.find(camera => /droidcam|obs virtual camera/i.test(camera.label));
    cameraSelect.value = cameras.some(camera => camera.id === selectedId)
        ? selectedId
        : preferred?.id || (cameras.length === 1 ? cameras[0].id : '');
    scanMessage.className = 'mt-3 min-h-5 text-sm text-emerald-300';
    scanMessage.textContent = `${cameras.length} kamera terdeteksi. Pilih perangkat yang ingin digunakan.`;
}
async function stopCamera() {
    if (qrScanner) {
        await qrScanner.stop();
        qrScanner.clear();
        qrScanner = null;
        document.getElementById('qr-reader').classList.add('hidden');
    }
    cameraToggle.innerHTML = '<i class="fa-solid fa-camera mr-1"></i>Nyalakan kamera';
}
async function startCamera() {
    if (!window.Html5Qrcode) {
        scanMessage.textContent = 'Library pemindai QR tidak dapat dimuat. Gunakan input token/NIS.';
        scanMessage.className = 'mt-3 min-h-5 text-sm text-rose-300';
        return;
    }
    if (!cameraSelect.value) {
        scanMessage.textContent = 'Muat daftar kamera, lalu pilih DroidCam, OBS Virtual Camera, atau webcam lain.';
        scanMessage.className = 'mt-3 min-h-5 text-sm text-amber-300';
        return;
    }
    try {
        document.getElementById('qr-reader').classList.remove('hidden');
        const scanner = new Html5Qrcode('qr-reader');
        await scanner.start(cameraSelect.value, {fps:10,qrbox:{width:230,height:230}}, text => submitScan(text), () => {});
        qrScanner = scanner;
        cameraToggle.innerHTML = '<i class="fa-solid fa-video-slash mr-1"></i>Matikan kamera';
        scanMessage.className = 'mt-3 min-h-5 text-sm text-emerald-300';
        scanMessage.textContent = `Kamera aktif: ${cameraSelect.selectedOptions[0].textContent}`;
    } catch (error) {
        document.getElementById('qr-reader').classList.add('hidden');
        scanMessage.textContent = error.message || 'Kamera tidak dapat diakses. Periksa izin browser atau masukkan token secara manual.';
        scanMessage.className = 'mt-3 min-h-5 text-sm text-rose-300';
    }
}
document.getElementById('camera-refresh').addEventListener('click', async () => {
    try {
        await loadCameras();
    } catch (error) {
        scanMessage.className = 'mt-3 min-h-5 text-sm text-rose-300';
        scanMessage.textContent = `${error.message} Pastikan situs memakai localhost/HTTPS dan izin kamera diaktifkan.`;
    }
});
cameraToggle.addEventListener('click', async () => {
    if (qrScanner) {
        await stopCamera();
        return;
    }
    await startCamera();
});
cameraSelect.addEventListener('change', async () => {
    if (!qrScanner) return;
    await stopCamera();
    if (cameraSelect.value) await startCamera();
});
window.addEventListener('pagehide', () => { if (qrScanner) qrScanner.stop().catch(() => {}); });
</script>
@endif
@endpush
