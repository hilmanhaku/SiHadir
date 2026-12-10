@extends('layouts.app')
@section('title', 'Jadwal & Pengumuman Berita')
@section('content')
<section class="grid gap-5 lg:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-bold">Tambah jadwal pelajaran</h2>
        <form method="post" action="{{ route('schedules.store') }}" class="mt-4 space-y-3">@csrf
            <select name="classroom_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Pilih kelas</option>@foreach($classrooms as $classroom)<option value="{{ $classroom->id }}">{{ $classroom->name }}</option>@endforeach</select>
            <select name="subject_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Pilih mata pelajaran</option>@foreach($subjects as $subject)<option value="{{ $subject->id }}">{{ $subject->name }}</option>@endforeach</select>
            <select name="user_id" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"><option value="">Guru pengampu</option>@foreach($teachers as $teacher)<option value="{{ $teacher->id }}">{{ $teacher->name }}</option>@endforeach</select>
            <select name="day_of_week" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">@foreach(['1'=>'Senin','2'=>'Selasa','3'=>'Rabu','4'=>'Kamis','5'=>'Jumat','6'=>'Sabtu','7'=>'Minggu'] as $day => $label)<option value="{{ $day }}">{{ $label }}</option>@endforeach</select>
            <div class="grid grid-cols-3 gap-2"><label class="text-xs">Mulai<input type="time" name="start_time" required class="mt-1 w-full rounded-lg border px-2 py-2"></label><label class="text-xs">Selesai<input type="time" name="end_time" required class="mt-1 w-full rounded-lg border px-2 py-2"></label><label class="text-xs">Batas tepat waktu<input type="time" name="late_after" required class="mt-1 w-full rounded-lg border px-2 py-2"></label></div>
            <input name="room" maxlength="100" placeholder="Ruang / Laboratorium" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
            <button class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-bold text-white">Tambah jadwal</button>
        </form>
    </div>
    <div class="space-y-5 lg:col-span-2">
        <form method="get" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-3">
            <select name="classroom_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">@foreach($classrooms as $classroom)<option value="{{ $classroom->id }}" @selected($filters['classroom_id'] == $classroom->id)>{{ $classroom->name }}</option>@endforeach</select>
            <select name="day_of_week" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">@foreach(['1'=>'Senin','2'=>'Selasa','3'=>'Rabu','4'=>'Kamis','5'=>'Jumat','6'=>'Sabtu','7'=>'Minggu'] as $day => $label)<option value="{{ $day }}" @selected($filters['day_of_week'] == $day)>{{ $label }}</option>@endforeach</select>
            <button class="rounded-xl bg-slate-900 px-4 text-sm font-semibold text-white">Tampilkan</button>
        </form>
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="border-b px-5 py-4"><h2 class="font-bold">Jadwal pelajaran</h2></div>
            <div class="divide-y">@forelse($schedules as $schedule)<div class="flex flex-wrap items-center justify-between gap-3 p-5"><div><p class="font-bold">{{ $schedule->subject->name }}</p><p class="text-xs text-slate-500">{{ substr($schedule->start_time,0,5) }}–{{ substr($schedule->end_time,0,5) }} · {{ $schedule->room ?: 'Ruangan belum ditentukan' }} · Batas tepat waktu {{ substr($schedule->late_after,0,5) }}</p><p class="mt-1 text-xs text-slate-500">{{ $schedule->classroom->name }} · {{ $schedule->user?->name ?: 'Guru belum ditentukan' }}</p></div><div class="flex gap-2"><a href="{{ route('attendance.create', ['classroom_id'=>$schedule->classroom_id,'subject_id'=>$schedule->subject_id]) }}" class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-bold text-white"><i class="fa-solid fa-qrcode mr-1"></i>Mulai sesi QR</a><form method="post" action="{{ route('schedules.destroy', $schedule) }}" onsubmit="return confirm('Hapus jadwal ini?')">@csrf @method('delete')<button class="rounded-lg bg-rose-50 px-3 py-2 text-xs text-rose-600"><i class="fa-solid fa-trash"></i></button></form></div></div>@empty<div class="p-8 text-center text-sm text-slate-500">Belum ada jadwal pada hari ini.</div>@endforelse</div>
        </div>
    </div>
</section>
<section class="grid gap-5 lg:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-bold">Buat Pengumuman Sekolah &amp; Berita</h2>
        <form method="post" action="{{ route('announcements.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3">@csrf
            <input name="title" required maxlength="255" placeholder="Judul pengumuman atau berita" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
            <textarea name="content" required maxlength="5000" rows="4" placeholder="Isi pengumuman atau berita" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"></textarea>
            <label class="block text-xs text-slate-500">Gambar (opsional)<input id="announcement-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-xs text-slate-500 file:mr-2 file:rounded-lg file:border-0 file:bg-amber-50 file:px-3 file:py-2 file:font-semibold file:text-amber-700"><span class="mt-1 block">JPG, PNG, atau WebP, maksimal 4 MB.</span></label>
            <div id="announcement-image-preview-container" class="hidden overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2">
                <img id="announcement-image-preview" alt="Pratinjau gambar pengumuman" class="max-h-72 w-full rounded-lg object-contain">
            </div>
            <input type="hidden" name="cropped_image" id="cropped-image">
            <label class="block text-xs text-slate-500">Tautan berita (opsional)<input type="url" name="link" maxlength="2048" placeholder="https://..." class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"></label>
            <div class="grid gap-2 sm:grid-cols-2"><label class="text-xs">Terbit<input type="datetime-local" name="published_at" value="{{ now()->format('Y-m-d\TH:i') }}" required class="mt-1 w-full rounded-lg border px-2 py-2"></label><label class="text-xs">Berakhir (opsional)<input type="datetime-local" name="expires_at" class="mt-1 w-full rounded-lg border px-2 py-2"></label></div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" checked> Publikasikan</label>
            <button class="rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-bold text-white">Terbitkan pengumuman &amp; berita</button>
        </form>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-bold">Daftar Pengumuman Sekolah &amp; Berita</h2>
        <div class="mt-4 space-y-3">@forelse($announcements as $announcement)<article class="rounded-xl border border-slate-100 p-4"><div class="flex justify-between gap-3"><div><h3 class="font-bold">{{ $announcement->title }}</h3><p class="mt-1 text-xs text-slate-500">{{ $announcement->published_at->translatedFormat('d M Y H:i') }} · {{ $announcement->user->name }}</p></div><form method="post" action="{{ route('announcements.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman atau berita ini?')">@csrf @method('delete')<button class="text-rose-500"><i class="fa-solid fa-trash"></i></button></form></div>@if($announcement->image_path)<img src="{{ Storage::disk('public')->url($announcement->image_path) }}" alt="{{ $announcement->title }}" class="mt-3 max-h-72 w-full rounded-xl object-contain">@endif<p class="mt-2 text-sm text-slate-600">{{ $announcement->content }}</p>@if($announcement->link)<a href="{{ $announcement->link }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex text-xs font-bold text-blue-700"><i class="fa-solid fa-arrow-up-right-from-square mr-1"></i>Buka tautan berita</a>@endif</article>@empty<p class="text-sm text-slate-500">Belum ada pengumuman atau berita.</p>@endforelse</div>
    </div>
</section>
<dialog id="announcement-crop-editor" class="max-h-[90vh] w-[min(96vw,720px)] rounded-2xl bg-white p-0 shadow-xl backdrop:bg-slate-950/70">
    <div class="border-b border-slate-200 px-5 py-4">
        <h3 class="font-bold text-slate-900">Potong gambar</h3>
        <p class="mt-1 text-xs text-slate-500">Geser gambar, gunakan zoom, atau putar untuk memilih area terbaik.</p>
    </div>
    <div class="flex items-center justify-center bg-slate-950">
        <canvas id="announcement-crop-canvas" class="aspect-video w-full max-h-[440px] touch-none cursor-move"></canvas>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-5 py-4">
        <div class="flex gap-2">
            <button type="button" id="crop-zoom-out" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold"><i class="fa-solid fa-magnifying-glass-minus"></i></button>
            <button type="button" id="crop-zoom-in" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold"><i class="fa-solid fa-magnifying-glass-plus"></i></button>
            <button type="button" id="crop-rotate-left" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold"><i class="fa-solid fa-rotate-left"></i></button>
            <button type="button" id="crop-rotate-right" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold"><i class="fa-solid fa-rotate-right"></i></button>
            <button type="button" id="crop-reset" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold">Reset</button>
        </div>
        <div class="flex gap-2">
            <button type="button" id="crop-cancel" class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-bold">Batal</button>
            <button type="button" id="crop-apply" class="rounded-lg bg-amber-500 px-4 py-2 text-xs font-bold text-white">Gunakan gambar</button>
        </div>
    </div>
</dialog>
@endsection
@push('scripts')
<script>
const announcementImageInput = document.getElementById('announcement-image');
const announcementImagePreviewContainer = document.getElementById('announcement-image-preview-container');
const announcementImagePreview = document.getElementById('announcement-image-preview');
const croppedImageInput = document.getElementById('cropped-image');
const cropEditor = document.getElementById('announcement-crop-editor');
const cropCanvas = document.getElementById('announcement-crop-canvas');
const cropContext = cropCanvas.getContext('2d');
let sourceImage = null;
let sourceUrl = null;
let zoom = 1;
let rotation = 0;
let offsetX = 0;
let offsetY = 0;
let dragStart = null;

function closeCropEditor() {
    cropEditor.close();
}

function rotatedDimensions(width, height) {
    const radians = rotation * Math.PI / 180;
    return {
        width: Math.abs(width * Math.cos(radians)) + Math.abs(height * Math.sin(radians)),
        height: Math.abs(width * Math.sin(radians)) + Math.abs(height * Math.cos(radians)),
    };
}

function drawCrop(canvas, context, outputWidth, outputHeight) {
    if (!sourceImage) {
        return;
    }

    context.clearRect(0, 0, outputWidth, outputHeight);
    context.fillStyle = '#020617';
    context.fillRect(0, 0, outputWidth, outputHeight);

    const previewScale = outputWidth / cropCanvas.clientWidth;
    const rotated = rotatedDimensions(sourceImage.naturalWidth, sourceImage.naturalHeight);
    const coverScale = Math.max(outputWidth / rotated.width, outputHeight / rotated.height) * zoom;
    context.save();
    context.translate(outputWidth / 2 + offsetX * previewScale, outputHeight / 2 + offsetY * previewScale);
    context.rotate(rotation * Math.PI / 180);
    context.scale(coverScale, coverScale);
    context.drawImage(sourceImage, -sourceImage.naturalWidth / 2, -sourceImage.naturalHeight / 2);
    context.restore();
}

function renderCrop() {
    const rect = cropCanvas.getBoundingClientRect();
    const ratio = window.devicePixelRatio || 1;
    cropCanvas.width = Math.max(1, Math.round(rect.width * ratio));
    cropCanvas.height = Math.max(1, Math.round(rect.height * ratio));
    drawCrop(cropCanvas, cropContext, cropCanvas.width, cropCanvas.height);
}

function resetCrop() {
    zoom = 1;
    rotation = 0;
    offsetX = 0;
    offsetY = 0;
    renderCrop();
}

announcementImageInput.addEventListener('change', () => {
    const [file] = announcementImageInput.files;
    if (!file) {
        announcementImagePreview.removeAttribute('src');
        announcementImagePreviewContainer.classList.add('hidden');
        croppedImageInput.value = '';
        return;
    }

    if (sourceUrl) {
        URL.revokeObjectURL(sourceUrl);
    }
    sourceUrl = URL.createObjectURL(file);
    sourceImage = new Image();
    sourceImage.onload = () => {
        cropEditor.showModal();
        requestAnimationFrame(resetCrop);
    };
    sourceImage.src = sourceUrl;
});

cropCanvas.addEventListener('pointerdown', (event) => {
    cropCanvas.setPointerCapture(event.pointerId);
    dragStart = { x: event.clientX, y: event.clientY, offsetX, offsetY };
});

cropCanvas.addEventListener('pointermove', (event) => {
    if (!dragStart) {
        return;
    }
    offsetX = dragStart.offsetX + event.clientX - dragStart.x;
    offsetY = dragStart.offsetY + event.clientY - dragStart.y;
    renderCrop();
});

cropCanvas.addEventListener('pointerup', () => {
    dragStart = null;
});

cropCanvas.addEventListener('pointercancel', () => {
    dragStart = null;
});

cropCanvas.addEventListener('wheel', (event) => {
    event.preventDefault();
    zoom = Math.min(3, Math.max(1, zoom + (event.deltaY < 0 ? 0.1 : -0.1)));
    renderCrop();
}, { passive: false });

document.getElementById('crop-rotate-left').addEventListener('click', () => {
    rotation -= 90;
    offsetX = 0;
    offsetY = 0;
    renderCrop();
});
document.getElementById('crop-rotate-right').addEventListener('click', () => {
    rotation += 90;
    offsetX = 0;
    offsetY = 0;
    renderCrop();
});
document.getElementById('crop-zoom-in').addEventListener('click', () => {
    zoom = Math.min(3, zoom + 0.1);
    renderCrop();
});
document.getElementById('crop-zoom-out').addEventListener('click', () => {
    zoom = Math.max(1, zoom - 0.1);
    renderCrop();
});
document.getElementById('crop-reset').addEventListener('click', resetCrop);
document.getElementById('crop-cancel').addEventListener('click', () => {
    announcementImageInput.value = '';
    croppedImageInput.value = '';
    closeCropEditor();
});
document.getElementById('crop-apply').addEventListener('click', () => {
    const outputCanvas = document.createElement('canvas');
    outputCanvas.width = 1200;
    outputCanvas.height = 675;
    const outputContext = outputCanvas.getContext('2d');
    drawCrop(outputCanvas, outputContext, outputCanvas.width, outputCanvas.height);
    croppedImageInput.value = outputCanvas.toDataURL('image/jpeg', 0.88);
    announcementImagePreview.src = croppedImageInput.value;
    announcementImagePreviewContainer.classList.remove('hidden');
    closeCropEditor();
});

cropEditor.addEventListener('cancel', (event) => {
    event.preventDefault();
    announcementImageInput.value = '';
    croppedImageInput.value = '';
    closeCropEditor();
});

window.addEventListener('resize', () => {
    if (cropEditor.open) {
        renderCrop();
    }
});
</script>
@endpush
