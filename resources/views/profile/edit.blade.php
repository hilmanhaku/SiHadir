@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
<section class="rounded-2xl bg-gradient-to-r from-indigo-700 via-indigo-600 to-cyan-500 p-6 text-white">
    <p class="text-xs text-indigo-100">Pengaturan akun</p>
    <h2 class="mt-1 text-2xl font-extrabold">Profil Saya</h2>
    <p class="mt-1 text-sm text-indigo-100">Kelola foto profil, email, dan kata sandi akun Anda.</p>
</section>

<section class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('put')

        <div class="flex flex-wrap items-center gap-5 border-b border-slate-100 pb-6">
            @if($user->profile_photo_path)
                <img id="profile-photo-preview" src="{{ Storage::disk('public')->url($user->profile_photo_path) }}" alt="Foto profil" class="h-24 w-24 rounded-2xl object-cover ring-4 ring-indigo-50">
            @else
                <div id="profile-photo-preview" class="flex h-24 w-24 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-cyan-400 text-2xl font-bold text-white ring-4 ring-indigo-50">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
            @endif
            <div>
                <h3 class="font-bold">{{ $user->name }}</h3>
                <p class="mt-1 text-xs text-slate-500">{{ ucfirst($user->role) }}@if($user->student) · {{ $user->student->nis }} · {{ $user->student->classroom->name }}@endif</p>
                <label class="mt-3 inline-flex cursor-pointer rounded-xl bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-700">
                    <i class="fa-solid fa-camera mr-2"></i>Pilih foto profil
                    <input id="profile-photo-input" type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" class="hidden">
                </label>
                <p class="mt-2 text-[10px] text-slate-400">Format 1:1 · JPG, PNG, atau WebP maksimal 4 MB. Foto siswa juga digunakan pada kokarde.</p>
                <input type="hidden" name="cropped_photo" id="cropped-photo">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <label class="block text-sm font-semibold text-slate-700 sm:col-span-2">Alamat email
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
            </label>
            <div class="sm:col-span-2">
                <h3 class="font-bold">Ubah kata sandi</h3>
                <p class="mt-1 text-xs text-slate-500">Kosongkan bagian ini jika tidak ingin mengubah kata sandi.</p>
            </div>
            <label class="block text-sm font-semibold text-slate-700 sm:col-span-2">Kata sandi saat ini
                <input type="password" name="current_password" autocomplete="current-password" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
            </label>
            <label class="block text-sm font-semibold text-slate-700">Kata sandi baru
                <input type="password" name="password" minlength="8" autocomplete="new-password" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
            </label>
            <label class="block text-sm font-semibold text-slate-700">Ulangi kata sandi baru
                <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
            </label>
        </div>

        <button class="w-full rounded-xl bg-indigo-600 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-100 hover:bg-indigo-700">
            <i class="fa-solid fa-floppy-disk mr-2"></i>Simpan perubahan
        </button>
    </form>
</section>
@endsection

<dialog id="profile-photo-editor" class="max-h-[90vh] w-[min(96vw,640px)] rounded-2xl bg-white p-0 shadow-xl backdrop:bg-slate-950/70">
    <div class="border-b border-slate-200 px-5 py-4">
        <h3 class="font-bold text-slate-900">Atur foto profil</h3>
        <p class="mt-1 text-xs text-slate-500">Geser untuk menentukan posisi wajah, lalu gunakan zoom atau putar.</p>
    </div>
    <div class="flex items-center justify-center bg-slate-950">
        <canvas id="profile-photo-canvas" class="aspect-square w-full max-h-[480px] touch-none cursor-move"></canvas>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-5 py-4">
        <div class="flex gap-2">
            <button type="button" id="profile-zoom-out" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold"><i class="fa-solid fa-magnifying-glass-minus"></i></button>
            <button type="button" id="profile-zoom-in" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold"><i class="fa-solid fa-magnifying-glass-plus"></i></button>
            <button type="button" id="profile-rotate-left" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold"><i class="fa-solid fa-rotate-left"></i></button>
            <button type="button" id="profile-rotate-right" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold"><i class="fa-solid fa-rotate-right"></i></button>
            <button type="button" id="profile-reset" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold">Reset</button>
        </div>
        <div class="flex gap-2">
            <button type="button" id="profile-cancel" class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-bold">Batal</button>
            <button type="button" id="profile-apply" class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-bold text-white">Gunakan foto</button>
        </div>
    </div>
</dialog>

@push('scripts')
<script>
const profilePhotoInput = document.getElementById('profile-photo-input');
const profilePhotoPreview = document.getElementById('profile-photo-preview');
const croppedPhotoInput = document.getElementById('cropped-photo');
const photoEditor = document.getElementById('profile-photo-editor');
const photoCanvas = document.getElementById('profile-photo-canvas');
const photoContext = photoCanvas.getContext('2d');
let sourceImage = null;
let sourceUrl = null;
let zoom = 1;
let rotation = 0;
let offsetX = 0;
let offsetY = 0;
let dragStart = null;

function dimensions() {
    const radians = rotation * Math.PI / 180;
    return {
        width: Math.abs(sourceImage.naturalWidth * Math.cos(radians)) + Math.abs(sourceImage.naturalHeight * Math.sin(radians)),
        height: Math.abs(sourceImage.naturalWidth * Math.sin(radians)) + Math.abs(sourceImage.naturalHeight * Math.cos(radians)),
    };
}

function drawPhoto(targetCanvas, targetContext, width, height, offsetScale) {
    if (!sourceImage) {
        return;
    }
    targetContext.clearRect(0, 0, width, height);
    targetContext.fillStyle = '#020617';
    targetContext.fillRect(0, 0, width, height);
    const rotated = dimensions();
    const scale = Math.max(width / rotated.width, height / rotated.height) * zoom;
    targetContext.save();
    targetContext.translate(width / 2 + offsetX * offsetScale, height / 2 + offsetY * offsetScale);
    targetContext.rotate(rotation * Math.PI / 180);
    targetContext.scale(scale, scale);
    targetContext.drawImage(sourceImage, -sourceImage.naturalWidth / 2, -sourceImage.naturalHeight / 2);
    targetContext.restore();
}

function renderPhoto() {
    const rect = photoCanvas.getBoundingClientRect();
    const ratio = window.devicePixelRatio || 1;
    photoCanvas.width = Math.max(1, Math.round(rect.width * ratio));
    photoCanvas.height = Math.max(1, Math.round(rect.height * ratio));
    drawPhoto(photoCanvas, photoContext, photoCanvas.width, photoCanvas.height, ratio);
}

function resetPhoto() {
    zoom = 1;
    rotation = 0;
    offsetX = 0;
    offsetY = 0;
    renderPhoto();
}

profilePhotoInput.addEventListener('change', () => {
    const [file] = profilePhotoInput.files;
    if (!file) {
        return;
    }

    if (sourceUrl) {
        URL.revokeObjectURL(sourceUrl);
    }
    sourceUrl = URL.createObjectURL(file);
    sourceImage = new Image();
    sourceImage.onload = () => {
        photoEditor.showModal();
        requestAnimationFrame(resetPhoto);
    };
    sourceImage.src = sourceUrl;
});

photoCanvas.addEventListener('pointerdown', (event) => {
    photoCanvas.setPointerCapture(event.pointerId);
    dragStart = { x: event.clientX, y: event.clientY, offsetX, offsetY };
});
photoCanvas.addEventListener('pointermove', (event) => {
    if (!dragStart) return;
    offsetX = dragStart.offsetX + event.clientX - dragStart.x;
    offsetY = dragStart.offsetY + event.clientY - dragStart.y;
    renderPhoto();
});
photoCanvas.addEventListener('pointerup', () => { dragStart = null; });
photoCanvas.addEventListener('pointercancel', () => { dragStart = null; });
photoCanvas.addEventListener('wheel', (event) => {
    event.preventDefault();
    zoom = Math.min(3, Math.max(1, zoom + (event.deltaY < 0 ? 0.1 : -0.1)));
    renderPhoto();
}, { passive: false });

document.getElementById('profile-zoom-in').addEventListener('click', () => { zoom = Math.min(3, zoom + 0.1); renderPhoto(); });
document.getElementById('profile-zoom-out').addEventListener('click', () => { zoom = Math.max(1, zoom - 0.1); renderPhoto(); });
document.getElementById('profile-rotate-left').addEventListener('click', () => { rotation -= 90; offsetX = 0; offsetY = 0; renderPhoto(); });
document.getElementById('profile-rotate-right').addEventListener('click', () => { rotation += 90; offsetX = 0; offsetY = 0; renderPhoto(); });
document.getElementById('profile-reset').addEventListener('click', resetPhoto);
document.getElementById('profile-cancel').addEventListener('click', () => {
    profilePhotoInput.value = '';
    croppedPhotoInput.value = '';
    photoEditor.close();
});
document.getElementById('profile-apply').addEventListener('click', () => {
    const outputCanvas = document.createElement('canvas');
    outputCanvas.width = 800;
    outputCanvas.height = 800;
    const outputContext = outputCanvas.getContext('2d');
    const oldRect = photoCanvas.getBoundingClientRect();
    drawPhoto(outputCanvas, outputContext, 800, 800, 800 / oldRect.width);
    croppedPhotoInput.value = outputCanvas.toDataURL('image/jpeg', 0.9);

    const previewUrl = croppedPhotoInput.value;
    if (profilePhotoPreview.tagName === 'IMG') {
        profilePhotoPreview.src = previewUrl;
    } else {
        const image = document.createElement('img');
        image.id = 'profile-photo-preview';
        image.alt = 'Foto profil';
        image.src = previewUrl;
        image.className = 'h-24 w-24 rounded-2xl object-cover ring-4 ring-indigo-50';
        profilePhotoPreview.replaceWith(image);
    }
    photoEditor.close();
});
photoEditor.addEventListener('cancel', (event) => {
    event.preventDefault();
    profilePhotoInput.value = '';
    croppedPhotoInput.value = '';
    photoEditor.close();
});
window.addEventListener('resize', () => {
    if (photoEditor.open) renderPhoto();
});
</script>
@endpush
