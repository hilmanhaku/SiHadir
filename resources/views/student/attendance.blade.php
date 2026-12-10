@extends('layouts.app')
@section('title', 'Absen Manual')
@section('content')
<section class="rounded-2xl bg-gradient-to-r from-blue-950 to-blue-700 p-6 text-white">
    <p class="text-xs text-blue-200">Portal siswa</p>
    <h2 class="mt-1 text-2xl font-extrabold">Absen Manual</h2>
    <p class="mt-1 text-sm text-blue-100">{{ $student->name }} · {{ $student->nis }} · {{ $student->classroom->name }}</p>
</section>

<section class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
    <h3 class="font-bold">Isi absensi siswa</h3>
    <p class="mt-1 text-xs text-slate-500">Absensi mandiri hanya dapat dicatat satu kali per mata pelajaran.</p>

    <form id="student-attendance-form" method="post" action="{{ route('student.attendance.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
        @csrf
        <label class="block text-sm font-semibold text-slate-700">Mata pelajaran
            <select name="subject_id" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                <option value="">Pilih mata pelajaran</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>{{ $subject->name }}</option>
                @endforeach
            </select>
        </label>

        <label class="block text-sm font-semibold text-slate-700">Tanggal
            <input type="date" name="attendance_date" value="{{ old('attendance_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
        </label>

        <fieldset>
            <legend class="mb-2 text-sm font-semibold text-slate-700">Status kehadiran</legend>
            <div class="grid grid-cols-3 gap-2">
                @foreach(['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit'] as $value => $label)
                    <label class="cursor-pointer rounded-xl border border-slate-200 px-2 py-3 text-center text-sm font-semibold has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50 has-[:checked]:text-blue-700">
                        <input type="radio" name="status" value="{{ $value }}" class="sr-only" @checked(old('status', 'hadir') === $value)> {{ $label }}
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div id="present-fields" class="space-y-4">
            <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                <p id="location-status" class="text-sm text-blue-700">Lokasi belum didapatkan.</p>
                <button type="button" id="get-location" class="mt-2 text-sm font-bold text-blue-700">
                    <i class="fa-solid fa-location-crosshairs mr-1"></i>Dapatkan lokasi saat ini
                </button>
                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
                <input type="hidden" name="location_accuracy" id="location_accuracy" value="{{ old('location_accuracy') }}">
                <div id="location-map-container" class="mt-3 hidden overflow-hidden rounded-xl border border-blue-200 bg-white">
                    <iframe
                        id="location-map"
                        title="Peta lokasi absen"
                        class="h-64 w-full"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>

            <div class="space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-700">Foto saat absen</p>
                        <p id="camera-status" class="mt-1 text-xs text-slate-500">Kamera akan terbuka untuk mengambil foto realtime.</p>
                    </div>
                    <button type="button" id="open-camera" class="rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700">
                        <i class="fa-solid fa-camera mr-1"></i>Buka kamera
                    </button>
                </div>
                <div id="camera-container" class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-slate-950">
                    <video id="attendance-camera" autoplay muted playsinline class="aspect-video w-full object-cover"></video>
                    <canvas id="attendance-photo-canvas" class="hidden"></canvas>
                    <div class="flex items-center justify-between gap-3 p-3">
                        <button type="button" id="switch-camera" class="rounded-lg bg-white/10 px-3 py-2 text-xs font-bold text-white"><i class="fa-solid fa-camera-rotate mr-1"></i>Ganti kamera</button>
                        <button type="button" id="take-photo" class="rounded-full bg-white p-3 text-xl text-slate-900 shadow-lg" aria-label="Ambil foto"><i class="fa-solid fa-camera"></i></button>
                        <button type="button" id="close-camera" class="rounded-lg bg-white/10 px-3 py-2 text-xs font-bold text-white"><i class="fa-solid fa-xmark mr-1"></i>Tutup</button>
                    </div>
                </div>
                <div id="photo-preview-container" class="hidden overflow-hidden rounded-2xl border border-slate-200">
                    <img id="photo-preview" alt="Foto saat absen" class="aspect-video w-full object-cover">
                    <div class="flex justify-between gap-3 p-3">
                        <p class="text-xs text-emerald-700"><i class="fa-solid fa-circle-check mr-1"></i>Foto berhasil diambil.</p>
                        <button type="button" id="retake-photo" class="text-xs font-bold text-blue-700"><i class="fa-solid fa-camera mr-1"></i>Ambil ulang</button>
                    </div>
                </div>
                <input type="file" name="photo" id="attendance-photo" accept="image/jpeg" required class="hidden">
            </div>
        </div>

        <div id="leave-fields" class="hidden space-y-4">
            <label class="block text-sm font-semibold text-slate-700">Surat izin/sakit
                <input type="file" name="evidence" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 block w-full text-sm text-slate-500 file:mr-2 file:rounded-lg file:border-0 file:bg-amber-50 file:px-3 file:py-2 file:font-semibold file:text-amber-700">
                <span class="mt-1 block text-xs font-normal text-slate-400">Format JPG, PNG, atau PDF, maksimal 4 MB.</span>
            </label>

            <label class="block text-sm font-semibold text-slate-700">Alasan
                <textarea name="note" rows="4" maxlength="1000" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" placeholder="Tuliskan alasan izin atau sakit">{{ old('note') }}</textarea>
            </label>
        </div>

        <button class="w-full rounded-xl bg-emerald-600 py-3 text-sm font-bold text-white">
            <i class="fa-solid fa-user-check mr-2"></i>Kirim absensi
        </button>
    </form>
</section>
@endsection

@push('scripts')
<script>
const attendanceForm = document.getElementById('student-attendance-form');
const statusInputs = attendanceForm.querySelectorAll('input[name="status"]');
const presentFields = document.getElementById('present-fields');
const leaveFields = document.getElementById('leave-fields');
const locationStatus = document.getElementById('location-status');
const locationButton = document.getElementById('get-location');
const photoInput = attendanceForm.querySelector('input[name="photo"]');
const evidenceInput = attendanceForm.querySelector('input[name="evidence"]');
const noteInput = attendanceForm.querySelector('textarea[name="note"]');
const locationMapContainer = document.getElementById('location-map-container');
const locationMap = document.getElementById('location-map');
const cameraContainer = document.getElementById('camera-container');
const cameraStatus = document.getElementById('camera-status');
const cameraVideo = document.getElementById('attendance-camera');
const photoCanvas = document.getElementById('attendance-photo-canvas');
const photoPreviewContainer = document.getElementById('photo-preview-container');
const photoPreview = document.getElementById('photo-preview');
const openCameraButton = document.getElementById('open-camera');
const switchCameraButton = document.getElementById('switch-camera');
const closeCameraButton = document.getElementById('close-camera');
const takePhotoButton = document.getElementById('take-photo');
const retakePhotoButton = document.getElementById('retake-photo');
let cameraStream = null;
let facingMode = 'environment';

function stopCamera() {
    cameraStream?.getTracks().forEach((track) => track.stop());
    cameraStream = null;
    cameraVideo.srcObject = null;
    cameraContainer.classList.add('hidden');
}

async function openCamera() {
    if (!navigator.mediaDevices?.getUserMedia) {
        cameraStatus.textContent = 'Browser ini tidak mendukung akses kamera.';
        return;
    }

    stopCamera();
    cameraStatus.textContent = 'Membuka kamera...';
    openCameraButton.disabled = true;

    try {
        cameraStream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: { ideal: facingMode }, width: { ideal: 1280 }, height: { ideal: 720 } },
            audio: false,
        });
        cameraVideo.srcObject = cameraStream;
        cameraContainer.classList.remove('hidden');
        photoPreviewContainer.classList.add('hidden');
        cameraStatus.textContent = 'Kamera aktif. Posisikan wajah dan ambil foto.';
    } catch (error) {
        cameraStatus.textContent = error.name === 'NotAllowedError'
            ? 'Izin kamera ditolak. Aktifkan kamera untuk mengambil foto absen.'
            : 'Kamera tidak dapat dibuka. Pastikan kamera tersedia dan coba lagi.';
    } finally {
        openCameraButton.disabled = false;
    }
}

function takePhoto() {
    if (!cameraStream || cameraVideo.readyState < 2) {
        cameraStatus.textContent = 'Kamera belum siap. Tunggu beberapa saat.';
        return;
    }

    photoCanvas.width = cameraVideo.videoWidth;
    photoCanvas.height = cameraVideo.videoHeight;
    const context = photoCanvas.getContext('2d');
    context.drawImage(cameraVideo, 0, 0, photoCanvas.width, photoCanvas.height);
    photoCanvas.toBlob((blob) => {
        if (!blob) {
            cameraStatus.textContent = 'Foto gagal dibuat. Coba ambil ulang.';
            return;
        }

        const photoFile = new File([blob], `absen-${Date.now()}.jpg`, { type: 'image/jpeg' });
        const transfer = new DataTransfer();
        transfer.items.add(photoFile);
        photoInput.files = transfer.files;
        photoPreview.src = URL.createObjectURL(blob);
        photoPreviewContainer.classList.remove('hidden');
        cameraStatus.textContent = 'Foto berhasil diambil. Anda dapat mengambil ulang.';
        stopCamera();
    }, 'image/jpeg', 0.9);
}

function showLocationMap(latitude, longitude) {
    if (!latitude || !longitude) {
        return;
    }

    locationMap.src = `https://www.google.com/maps?q=${encodeURIComponent(latitude)},${encodeURIComponent(longitude)}&z=17&output=embed`;
    locationMapContainer.classList.remove('hidden');
}

function syncAttendanceFields() {
    const isPresent = attendanceForm.querySelector('input[name="status"]:checked').value === 'hadir';
    presentFields.classList.toggle('hidden', !isPresent);
    leaveFields.classList.toggle('hidden', isPresent);
    photoInput.required = isPresent;
    evidenceInput.required = !isPresent;
    noteInput.required = !isPresent;
    if (!isPresent) {
        stopCamera();
    } else if (!cameraStream && photoInput.files.length === 0) {
        openCamera();
    }
}

statusInputs.forEach((input) => input.addEventListener('change', syncAttendanceFields));
openCameraButton.addEventListener('click', openCamera);
switchCameraButton.addEventListener('click', () => {
    facingMode = facingMode === 'environment' ? 'user' : 'environment';
    openCamera();
});
closeCameraButton.addEventListener('click', () => {
    stopCamera();
    cameraStatus.textContent = 'Kamera ditutup.';
});
takePhotoButton.addEventListener('click', takePhoto);
retakePhotoButton.addEventListener('click', openCamera);
locationButton.addEventListener('click', () => {
    if (!navigator.geolocation) {
        locationStatus.textContent = 'Browser ini tidak mendukung lokasi.';
        return;
    }

    locationStatus.textContent = 'Mengambil lokasi...';
    locationButton.disabled = true;
    navigator.geolocation.getCurrentPosition((position) => {
        document.getElementById('latitude').value = position.coords.latitude;
        document.getElementById('longitude').value = position.coords.longitude;
        document.getElementById('location_accuracy').value = Math.round(position.coords.accuracy);
        locationStatus.textContent = `Lokasi didapatkan (akurasi ±${Math.round(position.coords.accuracy)} meter).`;
        showLocationMap(position.coords.latitude, position.coords.longitude);
        locationButton.disabled = false;
    }, (error) => {
        locationStatus.textContent = error.code === error.PERMISSION_DENIED
            ? 'Izin lokasi ditolak. Aktifkan lokasi untuk melakukan absen hadir.'
            : 'Lokasi gagal didapatkan. Coba lagi.';
        locationButton.disabled = false;
    }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
});

attendanceForm.addEventListener('submit', (event) => {
    const isPresent = attendanceForm.querySelector('input[name="status"]:checked').value === 'hadir';
    if (isPresent && photoInput.files.length === 0) {
        event.preventDefault();
        cameraStatus.textContent = 'Ambil foto menggunakan kamera sebelum mengirim absen.';
        return;
    }
    if (isPresent && !document.getElementById('latitude').value) {
        event.preventDefault();
        locationStatus.textContent = 'Dapatkan lokasi sebelum mengirim absen hadir.';
    }
});

syncAttendanceFields();
showLocationMap(document.getElementById('latitude').value, document.getElementById('longitude').value);
window.addEventListener('pagehide', stopCamera);
</script>
@endpush
