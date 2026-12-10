@extends('layouts.app')
@section('title', 'QR Absen Saya')
@section('content')
<section class="no-print flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="text-xl font-extrabold">Kokarde QR Absen</h2>
        <p class="mt-1 text-sm text-slate-500">Sisi belakang dan depan ditampilkan berdampingan pada satu halaman PDF.</p>
    </div>
    <button onclick="window.print()" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-blue-700">
        <i class="fa-solid fa-print mr-2"></i>Cetak Kokarde
    </button>
</section>

<div id="print-area" class="mx-auto flex max-w-5xl flex-wrap justify-center gap-8">
    <section class="kokarde-page kokarde-back">
        <div class="kokarde-pattern kokarde-pattern-top"></div>
        <div class="kokarde-pattern kokarde-pattern-bottom"></div>
        <div class="kokarde-brand">
            <span class="kokarde-mark"><i class="fa-solid fa-qrcode"></i></span>
            <div>
                <p>SMK N 1 SIMPATI</p>
                <span>SiHadir · Kokarde QR Absen</span>
            </div>
        </div>
        <div class="kokarde-back-content">
            <p class="kokarde-eyebrow">SCAN UNTUK ABSEN</p>
            <h2>QR ABSEN SISWA</h2>
            <div id="student-qr" data-qr="{{ $student->qr_token }}" class="student-qr"></div>
            <p class="kokarde-instruction">Pindai QR ini pada perangkat guru untuk mencatat kehadiran.</p>
            <div class="kokarde-token">{{ $student->nis }}</div>
        </div>
        <p class="kokarde-page-label">SISI BELAKANG</p>
    </section>

    <section class="kokarde-page kokarde-front">
        <div class="kokarde-pattern kokarde-pattern-top"></div>
        <div class="kokarde-pattern kokarde-pattern-bottom"></div>
        <div class="kokarde-brand">
            <span class="kokarde-mark"><i class="fa-solid fa-graduation-cap"></i></span>
            <div>
                <p>SMK N 1 SIMPATI</p>
                <span>Kartu Identitas Siswa</span>
            </div>
        </div>
        <div class="kokarde-front-layout">
            <div class="kokarde-photo-frame">
                <img
                    src="{{ $student->user?->profile_photo_path ? Storage::disk('public')->url($student->user->profile_photo_path) : ($student->photo_path ? Storage::disk('public')->url($student->photo_path) : 'https://ui-avatars.com/api/?name='.urlencode($student->name).'&background=DBEAFE&color=1D4ED8&size=512') }}"
                    alt="Foto {{ $student->name }}"
                    class="kokarde-photo"
                >
            </div>
            <div class="kokarde-identity">
                <p class="kokarde-eyebrow">KARTU IDENTITAS SISWA</p>
                <h2>{{ strtoupper($student->name) }}</h2>
                <div class="kokarde-identity-line"></div>
                <dl>
                    <div><dt>NIS</dt><dd>{{ $student->nis }}</dd></div>
                    <div><dt>Kelas</dt><dd>{{ $student->classroom->name }}</dd></div>
                    <div><dt>Jenis Kelamin</dt><dd>{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd></div>
                </dl>
            </div>
        </div>
        <p class="kokarde-page-label">SISI DEPAN</p>
    </section>
</div>
@endsection

@push('head')
<style>
    .kokarde-page {
        position: relative;
        width: 65mm;
        height: 102mm;
        min-height: 102mm;
        overflow: hidden;
        border: 1px solid #dbe5f2;
        border-radius: 5mm;
        background: #fff;
        box-shadow: 0 24px 60px rgba(15, 23, 42, .12);
        color: #082b63;
    }
    .kokarde-page::after {
        content: "";
        position: absolute;
        inset: 2mm;
        border: 1px solid rgba(8, 43, 99, .12);
        border-radius: 3mm;
        pointer-events: none;
    }
    .kokarde-brand {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 2mm;
        padding: 5mm 5mm 0;
    }
    .kokarde-mark {
        display: flex;
        width: 8mm;
        height: 8mm;
        align-items: center;
        justify-content: center;
        border-radius: 3mm;
        background: linear-gradient(135deg, #1d4ed8, #0891b2);
        color: #fff;
        font-size: 12px;
        box-shadow: 0 10px 24px rgba(37, 99, 235, .24);
    }
    .kokarde-brand p {
        font-family: "Plus Jakarta Sans", sans-serif;
        font-size: 7px;
        font-weight: 800;
        letter-spacing: .08em;
    }
    .kokarde-brand span:not(.kokarde-mark) {
        display: block;
        margin-top: 2px;
        color: #64748b;
        font-size: 4.5px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }
    .kokarde-pattern {
        position: absolute;
        width: 42mm;
        height: 30mm;
        opacity: .09;
        background: repeating-linear-gradient(135deg, #083b87 0 12px, transparent 12px 26px);
        transform: rotate(-8deg);
    }
    .kokarde-pattern-top { right: -13mm; top: -12mm; }
    .kokarde-pattern-bottom { left: -15mm; bottom: -14mm; transform: rotate(172deg); }
    .kokarde-back-content {
        position: relative;
        z-index: 2;
        display: flex;
        min-height: 85mm;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 4mm 5mm 8mm;
        text-align: center;
    }
    .kokarde-eyebrow {
        color: #2563eb;
        font-size: 5px;
        font-weight: 800;
        letter-spacing: .18em;
    }
    .kokarde-back-content h2 {
        margin-top: 1mm;
        font-family: "Plus Jakarta Sans", sans-serif;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .06em;
    }
    .student-qr {
        display: flex;
        width: 38mm;
        height: 38mm;
        margin: 5mm auto 3mm;
        align-items: center;
        justify-content: center;
        border: 2mm solid #fff;
        border-radius: 3mm;
        background: #fff;
        box-shadow: 0 18px 45px rgba(8, 43, 99, .16), 0 0 0 2px #dbeafe;
    }
    .student-qr canvas,
    .student-qr img {
        width: 100% !important;
        height: 100% !important;
    }
    .kokarde-instruction {
        max-width: 55mm;
        color: #64748b;
        font-size: 5px;
    }
    .kokarde-token {
        margin-top: 3mm;
        border-radius: 2mm;
        background: #eff6ff;
        padding: 1.2mm 3mm;
        color: #1d4ed8;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 5px;
        font-weight: 800;
        letter-spacing: .16em;
    }
    .kokarde-front-layout {
        position: relative;
        z-index: 2;
        display: grid;
        min-height: 84mm;
        grid-template-columns: 1fr;
        align-items: center;
        gap: 4mm;
        padding: 4mm 6mm 8mm;
    }
    .kokarde-photo-frame {
        position: relative;
        height: 42mm;
        overflow: hidden;
        border: 2mm solid #fff;
        border-radius: 3mm;
        background: #e2e8f0;
        box-shadow: 0 22px 50px rgba(8, 43, 99, .18), 0 0 0 3px #bfdbfe;
    }
    .kokarde-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
    }
    .kokarde-identity h2 {
        margin-top: 1mm;
        font-family: "Plus Jakarta Sans", sans-serif;
        font-size: 12px;
        font-weight: 800;
        line-height: 1.05;
    }
    .kokarde-identity-line {
        width: 12mm;
        height: 1mm;
        margin: 2mm 0;
        border-radius: 99px;
        background: linear-gradient(90deg, #1d4ed8, #06b6d4);
    }
    .kokarde-identity dl {
        display: grid;
        gap: 1mm;
    }
    .kokarde-identity dl div {
        border-bottom: 1px solid #dbeafe;
        padding-bottom: 1mm;
    }
    .kokarde-identity dt {
        color: #64748b;
        font-size: 4px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }
    .kokarde-identity dd {
        margin-top: .5mm;
        font-size: 6px;
        font-weight: 800;
    }
    .kokarde-page-label {
        position: absolute;
        right: 4mm;
        bottom: 3mm;
        z-index: 2;
        color: #94a3b8;
        font-size: 4px;
        font-weight: 800;
        letter-spacing: .18em;
    }
    @media (max-width: 640px) {
        .kokarde-page { width: 65mm; height: 102mm; min-height: 102mm; }
        .kokarde-brand { padding: 5mm 5mm 0; }
        .kokarde-back-content { min-height: 85mm; padding: 4mm 5mm 8mm; }
        .student-qr { width: 38mm; height: 38mm; }
        .kokarde-front-layout { grid-template-columns: 1fr; gap: 4mm; padding: 4mm 6mm 8mm; }
        .kokarde-photo-frame { height: 42mm; }
        .kokarde-identity h2 { font-size: 12px; }
    }
    @media print {
        @page { size: A4 portrait; margin: 10mm; }
        body { background: #fff !important; }
        .no-print, aside, header, main > *:not(#print-area) { display: none !important; }
        main { padding: 0 !important; }
        #print-area {
            max-width: none !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 4mm !important;
        }
        .kokarde-page {
            width: 65mm;
            height: 102mm;
            min-height: 102mm;
            break-after: auto;
            border: 0;
            border-radius: 0;
            box-shadow: none;
        }
        .kokarde-back-content { min-height: 85mm; }
        .kokarde-front-layout { min-height: 84mm; }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
const qr = document.getElementById('student-qr');
new QRCode(qr, {
    text: qr.dataset.qr,
    width: 236,
    height: 236,
    correctLevel: QRCode.CorrectLevel.M
});
</script>
@endpush
