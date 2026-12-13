# SiHadir — Sistem Informasi Kehadiran & Akademik Siswa
https://haku.infinityfreeapp.com
![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)

<img src="sihadir2.png" alt="Tampilan SiHadir" width="1000" />

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)

**SiHadir** adalah platform aplikasi web berbasis **Laravel 10** yang dirancang untuk mendigitalisasi dan mengintegrasikan pencatatan kehadiran siswa, kartu kokarde QR Code, E-Learning, pengumpulan tugas, penilaian hasil belajar, jurnal mengajar guru, hingga pelaporan PDF otomatis di lingkungan sekolah.

---

## 📋 Identitas Proyek

| Keterangan | Detail |
| :--- | :--- |
| **Nama Aplikasi** | **SiHadir** (Sistem Informasi Kehadiran Siswa) |
| **Mata Kuliah** | Ujian Akhir Semester — Bahasa Pemrograman III (PHP/MySQL) |
| **Penyusun** | Hilman Hadi Kusuma (NIM: `2524123`) |
| **Program Studi / Fakultas** | PTIK / FTIK — UIN Sjech M. Djamil Djambek Bukittinggi |
| **Dosen Pengampu** | Ahmad Zaki, S.T., M.Kom. |
| **Tahun Ajaran** | 2026/2027 |

## InfinityFree deployment

InfinityFree does not reliably support Laravel's `public/storage` symbolic link. This project stores public uploads directly in `public/storage`, so upload the complete `public` folder including the `storage` directory and keep it writable.

The production `.env` should use:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.infinityfreeapp.com
FILESYSTEM_DISK=public
SESSION_SECURE_COOKIE=true
```

Do not rely on `php artisan storage:link` on InfinityFree. If existing uploads are stored in `storage/app/public`, copy those files into `public/storage` before deployment.

## Demo accounts

| Peran | Email / Username | Kata Sandi |
| :--- | :--- | :--- |
| Administrator | `admin@sihadir.sch.id` | `password123` |
| Guru | `haku@teach.sch.id` | `password123` |
| Siswa | `haku@student.sch.id` | `password123` |

Change these demo passwords before using the app beyond local development.

## 🎯 Tujuan & Latar Belakang

Pencatatan kehadiran secara manual menggunakan buku absen konvensional rentan terhadap kesalahan pencatatan, memakan waktu lama saat rekapitulasi akhir bulan/semester, serta menyulitkan guru maupun wali kelas dalam memantau tingkat kedisiplinan siswa.

**SiHadir** hadir untuk:
1. Mempermudah dan mempercepat pencatatan kehadiran melalui **Pemindaian Kokarde QR Code** maupun **Absensi Mandiri (GPS + Kamera Realtime)**.
2. Mengurangi penggunaan kertas dan meminimalkan potensi manipulasi kehadiran.
3. Menghubungkan data kehadiran dengan modul **E-Learning**, **Pengumpulan Tugas Online**, **Penilaian Hasil Belajar**, **Jurnal Mengajar**, dan **Rapor Semester** dalam satu portal terpadu.
4. Menyediakan rekapitulasi otomatis serta ekspor dokumen **PDF resmi ber-kop sekolah**.

---

## ✨ Fitur Utama Sistem

### 1. Multi-Role Authentication & Manajemen Akun
* **Administrator:** Mengelola data master (Kelas, Mata Pelajaran, Siswa, Guru), memvalidasi registrasi siswa baru, menangani permintaan reset password, menerbitkan pengumuman sekolah, serta mengontrol seluruh laporan.
* **Guru:** Memindai QR Code kokarde siswa, mengatur batas waktu sesi absensi (deteksi status *Terlambat* otomatis), mengelola materi & tugas online, menginput nilai per mata pelajaran, mengisi jurnal mengajar harian, dan mencetak laporan PDF.
* **Siswa (Portal Siswa):** Menampilkan & mencetak kokarde QR pribadi, melakukan absensi mandiri dengan validasi lokasi GPS & foto kamera realtime, mengunggah surat izin/sakit, mengunduh materi, mengumpulkan tugas online, serta melihat grafik kehadiran, transkrip nilai, dan rapor.

### 2. Dua Metode Presensi Terpadu
* **Metode A — Scan QR Code Kokarde (Cepat & Praktis):**
  * Setiap siswa memiliki kartu kokarde dua sisi (ukuran B1: `65 × 102 mm`) dengan token QR unik (`SHD-NIS`).
  * Guru memindai kartu siswa melalui kamera perangkat; sistem memvalidasi kelas, sesi waktu, mencegah duplikasi scan, dan mencatat status **Hadir** atau **Terlambat** secara instan.
* **Metode B — Absensi Mandiri / Manual (GPS, Kamera & Bukti Izin):**
  * Untuk kehadiran mandiri siswa, sistem merekam titik koordinat **Geolocation API (GPS)** dan foto wajah *realtime* melalui **Camera API**.
  * Untuk status **Izin** atau **Sakit**, siswa/guru dapat mengunggah lampiran surat keterangan (JPG/PNG/PDF) yang dapat dipratinjau langsung di aplikasi.

### 3. E-Learning, Penilaian & Rapor Akademik
* **Materi Pembelajaran & Tugas Online:** Guru mengunggah materi (Modul PDF, Slide, Jobsheet) per kelas & mata pelajaran, mengaktifkan pengumpulan tugas (tautan repository/Drive atau file), serta memberikan nilai dan umpan balik.
* **Penilaian Hasil Belajar Otomatis:** Input nilai **Tugas (30%)**, **UTS (30%)**, dan **UAS (40%)** per mata pelajaran dengan kalkulasi otomatis **Nilai Akhir**, **Predikat (A/B/C/D)**, dan status ketuntasan KKM.
* **Rapor & Leger Kelas:** Menggabungkan nilai seluruh mata pelajaran, rata-rata, peringkat kelas, serta rekap ketidakhadiran (`I/S/A`) dalam satu lembar rapor PDF.
* **Jurnal Mengajar Guru:** Berita acara pertemuan kelas harian yang otomatis menarik ringkasan kehadiran pada sesi tersebut.
* **Peringatan Siswa Berisiko & Notifikasi WhatsApp:** Penanda otomatis untuk siswa dengan kehadiran `< 75%` dilengkapi tautan langsung `wa.me` untuk menghubungi wali murid.

---

## 🗄️ Struktur Database & Relasi

Sistem dibangun di atas basis data relasional **MySQL / MariaDB** dengan tabel-tabel utama berikut:

* `users` — Data akun login (`admin`, `guru`, `siswa`) dan relasi ke profil siswa.
* `students` — Biodata siswa, NIS unik, `qr_token`, kelas, nomor HP wali, dan foto.
* `classrooms` — Data rombongan belajar, tingkat (`X/XI/XII`), tahun ajaran, dan wali kelas.
* `subjects` — Kode dan nama mata pelajaran serta beban jam mingguan.
* `attendances` — Catatan presensi per pertemuan (`hadir`, `terlambat`, `izin`, `sakit`, `alpa`), metode (`qr`, `manual`), timestamp, koordinat GPS (`latitude`, `longitude`), foto/surat bukti, dan indeks unik `(student_id, subject_id, attendance_date)`.
* `learning_materials` — Materi pembelajaran digital per kelas dan kategori.
* `assignment_submissions` — Pengumpulan tugas siswa beserta nilai dan umpan balik guru.
* `grades` — Rekap nilai harian, tugas, ujian, nilai akhir, dan predikat per siswa dan mata pelajaran.
* `class_schedules` — Jadwal pelajaran mingguan per kelas dan ruang.
* `announcements` — Papan pengumuman dan berita sekolah.
* `account_requests` — Antrean validasi registrasi siswa dan permintaan reset password.

### Alur Ringkas Sistem
```text
Pengguna (Admin / Guru / Siswa)
        │
        ▼
Autentikasi & Middleware Role (Laravel 10)
        │
        ├──► Modul Presensi (Scan QR Kokarde / GPS + Kamera / Surat Izin)
        ├──► Modul E-Learning (Materi Digital & Pengumpulan Tugas)
        ├──► Modul Akademik (Penilaian Mapel, Jurnal Mengajar, Rapor)
        │
        ▼
Validasi Form Request & Penyimpanan (MySQL + Storage Publik)
        │
        ▼
Dashboard Statistik (Chart.js) & Laporan Resmi PDF (DomPDF)
```

---

## 🛠️ Teknologi yang Digunakan

* **Backend Framework:** Laravel 10 (PHP 8.1+)
* **Database:** MySQL / MariaDB
* **Frontend & Styling:** Blade Template, Tailwind CSS / Bootstrap 5, Font Awesome 6
* **Visualisasi Data:** Chart.js (Grafik tren & komposisi kehadiran/nilai)
* **Fitur Perangkat & QR:** `html5-qrcode` / Camera API, Geolocation API, `simplesoftwareio/simple-qrcode`
* **Ekspor Dokumen:** `barryvdh/laravel-dompdf`

---

## 🚀 Panduan Instalasi Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek **SiHadir** di komputer lokal Anda:

1. **Clone Repositori**
   ```bash
   git clone https://github.com/username/sihadir-laravel.git
   cd sihadir-laravel
   ```

2. **Instal Dependensi Composer & NPM**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env` dan sesuaikan pengaturan koneksi database MySQL Anda:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Ubah bagian database pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_sihadir
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Migrasi Database & Seeder Data Awal**
   ```bash
   php artisan migrate --seed
   ```

5. **Buat Symbolic Link untuk Penyimpanan File (Foto, Bukti Izin, Materi)**
   ```bash
   php artisan storage:link
   ```

6. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

---

## 🔐 Akun Demo Pengujian

| Peran (Role) | Email / Username | Kata Sandi | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@sihadir.sch.id` | `password123` | Kelola seluruh data master, validasi akun, laporan lengkap |
| **Guru** | `hilmanhadikusuma154@gmail.com` | `Haku2524123` | Scan QR kokarde, input nilai, materi & tugas, jurnal, PDF |
| **Siswa** | `2524101` (Rafi Alfarizi) | `password123` | Cetak kokarde QR, absen mandiri, materi/tugas, rapor pribadi |

---

## 📄 Lisensi

Proyek ini dikembangkan untuk keperluan akademik pada mata kuliah **Bahasa Pemrograman III** — Program Studi Pendidikan Teknik Informatika dan Komputer (PTIK), FTIK UIN Sjech M. Djamil Djambek Bukittinggi.

© 2026 **SiHadir — Sistem Informasi Kehadiran Siswa**.


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiHadir Mobile — Aplikasi Kehadiran & E-Learning Siswa</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            900: '#0f172a',
                            800: '#1e293b',
                            700: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Sembunyikan scrollbar di dalam layar ponsel agar mirip aplikasi native */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Efek 3D Flip untuk Kokarde QR 2 Sisi */
        .perspective-1000 { perspective: 1000px; }
        .transform-style-3d { transform-style: preserve-3d; transition: transform 0.65s cubic-bezier(0.4, 0.2, 0.2, 1); }
        .backface-hidden { backface-visibility: hidden; -webkit-backface-visibility: hidden; }
        .rotate-y-180 { transform: rotateY(180deg); }

        /* Animasi scan laser pada kokarde */
        @keyframes pulseRing {
            0% { transform: scale(0.95); opacity: 0.8; }
            70% { transform: scale(1.06); opacity: 0; }
            100% { transform: scale(0.95); opacity: 0; }
        }
        .qr-pulse { animation: pulseRing 2s infinite; }

        /* Transisi layar mobile */
        .screen-fade { animation: fadeIn 0.25s ease-out; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-slate-900 min-h-screen flex flex-col lg:flex-row items-center justify-center p-0 sm:p-6 gap-8 font-sans text-slate-800 selection:bg-blue-100 selection:text-blue-900">

    <!-- ===================================================================== -->
    <!-- PANEL KIRI (HANYA DESKTOP): RINGKASAN RANCANGAN ARSITEKTUR MOBILE       -->
    <!-- ===================================================================== -->
    <aside class="hidden lg:flex flex-col max-w-md text-white space-y-5 p-6 rounded-3xl bg-slate-800/70 border border-slate-700/80 backdrop-blur-md shadow-2xl">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center text-slate-950 font-extrabold text-xl shadow-lg">
                <i class="fa-solid fa-mobile-screen-button"></i>
            </div>
            <div>
                <span class="px-2.5 py-0.5 rounded-full bg-cyan-500/20 text-cyan-300 text-[10px] font-bold uppercase tracking-wider border border-cyan-400/30">Prototipe Aplikasi Siswa</span>
                <h1 class="font-heading font-extrabold text-2xl tracking-tight mt-0.5">SiHadir Mobile</h1>
            </div>
        </div>

        <p class="text-xs text-slate-300 leading-relaxed">
            Aplikasi pendamping khusus <strong>Siswa</strong> yang terhubung langsung dengan server <strong>Laravel 10 SiHadir</strong> melalui REST API. Memudahkan presensi kokarde QR, absen mandiri berbasis GPS & kamera <em>realtime</em>, akses E-Learning, pengumpulan tugas, hingga pemantauan rapor.
        </p>

        <div class="space-y-2.5 text-xs">
            <div class="p-3.5 rounded-2xl bg-slate-900/80 border border-slate-700/70">
                <p class="font-bold text-cyan-400 mb-1"><i class="fa-solid fa-layer-group mr-1.5"></i> Arsitektur Sinkronisasi Web & Mobile</p>
                <p class="text-slate-400 text-[11px] leading-relaxed">Laravel Sanctum Auth • Endpoint <code class="text-blue-300">/api/v1/student/*</code> • Geolocation & Camera API • Push Notification Jadwal.</p>
            </div>
            <div class="p-3.5 rounded-2xl bg-slate-900/80 border border-slate-700/70">
                <p class="font-bold text-emerald-400 mb-1"><i class="fa-solid fa-hand-pointer mr-1.5"></i> Panduan Uji Interaktif di Bingkai HP</p>
                <ul class="text-slate-300 text-[11px] space-y-1 list-disc list-inside">
                    <li>Klik <strong>Masuk Demo Siswa</strong> pada layar login.</li>
                    <li>Di menu <strong>Absen & QR</strong>, ketuk kartu kokarde untuk membalik sisi depan/belakang atau klik <strong>Simulasi Dipindai Guru</strong>.</li>
                    <li>Coba deteksi <strong>GPS + Kamera Selfie</strong> pada tab Absen Mandiri.</li>
                    <li>Kumpulkan tugas di tab <strong>E-Learning</strong> & lihat <strong>Rapor PDF</strong>.</li>
                </ul>
            </div>
        </div>

        <div class="pt-2 border-t border-slate-700/80 flex items-center justify-between text-[11px] text-slate-400">
            <span>Hilman Hadi Kusuma (2524123)</span>
            <span>PTIK • UIN Bukittinggi</span>
        </div>
    </aside>

    <!-- ===================================================================== -->
    <!-- BINGKAI SMARTPHONE MODERN (390 x 844 PX DESKTOP / FULLSCREEN MOBILE)  -->
    <!-- ===================================================================== -->
    <div id="phone-frame" class="relative w-full sm:w-[390px] h-screen sm:h-[844px] bg-slate-50 sm:rounded-[48px] sm:border-[10px] sm:border-slate-800 shadow-[0_25px_70px_-15px_rgba(0,0,0,0.75)] overflow-hidden flex flex-col">

        <!-- STATUS BAR & DYNAMIC ISLAND -->
        <div id="status-bar" class="bg-navy-900 text-white px-6 pt-2.5 pb-2 flex items-center justify-between text-[11px] font-semibold shrink-0 z-30 select-none">
            <span id="status-clock">07:20</span>
            <!-- Dynamic Island -->
            <div class="w-24 h-5 bg-black rounded-full flex items-center justify-between px-2.5 border border-slate-800">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-slate-800 border border-slate-700"></span>
            </div>
            <div class="flex items-center gap-1.5 text-[10px]">
                <i class="fa-solid fa-signal"></i>
                <i class="fa-solid fa-wifi"></i>
                <i class="fa-solid fa-battery-three-quarters text-emerald-400"></i>
            </div>
        </div>

        <!-- ================================================================= -->
        <!-- 1. LAYAR AUTENTIKASI (LOGIN / REGISTRASI / LUPA PASSWORD)          -->
        <!-- ================================================================= -->
        <div id="auth-screen" class="flex-1 flex flex-col bg-gradient-to-b from-navy-900 via-navy-700 to-blue-600 text-white overflow-y-auto no-scrollbar">
            <!-- Header Brand -->
            <div class="px-6 pt-6 pb-5 text-center shrink-0">
                <div class="w-16 h-16 rounded-3xl bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fa-solid fa-qrcode text-3xl text-cyan-300"></i>
                </div>
                <h2 class="font-heading font-extrabold text-2xl tracking-tight">SiHadir Mobile</h2>
                <p class="text-xs text-blue-100 mt-1">Portal Kehadiran & E-Learning Siswa</p>
            </div>

            <!-- Kartu Form Putih Bawah -->
            <div class="flex-1 bg-slate-50 text-slate-800 rounded-t-[32px] p-6 shadow-2xl flex flex-col justify-between">
                <div>
                    <!-- Switcher Tab Auth -->
                    <div class="grid grid-cols-3 gap-1 bg-slate-200/80 p-1 rounded-2xl mb-5 text-[11px] font-bold">
                        <button onclick="switchAuthTab('login')" id="tab-auth-login" class="py-2 rounded-xl bg-white text-blue-700 shadow-xs transition">Masuk</button>
                        <button onclick="switchAuthTab('register')" id="tab-auth-register" class="py-2 rounded-xl text-slate-500 transition">Daftar Akun</button>
                        <button onclick="switchAuthTab('forgot')" id="tab-auth-forgot" class="py-2 rounded-xl text-slate-500 transition">Reset Sandi</button>
                    </div>

                    <!-- Form Login -->
                    <form id="form-auth-login" onsubmit="handleMobileLogin(event)" class="space-y-3.5 screen-fade">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">NIS atau Email Siswa</label>
                            <div class="relative">
                                <i class="fa-solid fa-id-card absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                <input type="text" id="mobile-login-user" value="2524123" required
                                    class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:border-blue-600 focus:outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Kata Sandi</label>
                            <div class="relative">
                                <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                <input type="password" value="sihadir2026" required
                                    class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:border-blue-600 focus:outline-none">
                            </div>
                        </div>
                        <button type="submit" class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-600/25 transition">
                            Masuk ke Portal Siswa
                        </button>

                        <div class="relative py-2">
                            <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-200"></div></div>
                            <div class="relative flex justify-center"><span class="bg-slate-50 px-2 text-[10px] font-semibold text-slate-400 uppercase">Akses Cepat Simulasi</span></div>
                        </div>

                        <button type="button" onclick="loginAsDemoStudent()"
                            class="w-full p-3 rounded-2xl bg-gradient-to-r from-navy-900 to-navy-700 text-white flex items-center justify-between shadow-md hover:opacity-95 transition">
                            <div class="flex items-center gap-3 text-left">
                                <div class="w-9 h-9 rounded-full bg-cyan-400/20 border border-cyan-300/40 flex items-center justify-center font-heading font-extrabold text-xs text-cyan-300">HH</div>
                                <div>
                                    <p class="text-xs font-bold leading-tight">Hilman Hadi Kusuma</p>
                                    <p class="text-[10px] text-blue-200">NIS: 2524123 • Kelas X TJKT 1</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-500 text-[10px] font-bold">Masuk Demo</span>
                        </button>
                    </form>

                    <!-- Form Registrasi Akun Siswa -->
                    <form id="form-auth-register" onsubmit="handleMobileRegister(event)" class="hidden space-y-3 screen-fade">
                        <div class="p-2.5 rounded-xl bg-blue-50 border border-blue-200 text-[11px] text-blue-800">
                            <i class="fa-solid fa-shield-halved mr-1"></i> Akun baru akan divalidasi oleh <strong>Administrator</strong> sebelum aktif.
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">NIS</label>
                                <input type="text" required placeholder="2524199" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Kelas</label>
                                <select class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold">
                                    <option>X TJKT 1</option>
                                    <option>X TJKT 2</option>
                                    <option>XI RPL 1</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Lengkap</label>
                            <input type="text" required placeholder="Nama sesuai rapor..." class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Email Aktif</label>
                            <input type="email" required placeholder="siswa@sekolah.sch.id" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs">
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm">
                            Ajukan Registrasi Siswa
                        </button>
                    </form>

                    <!-- Form Lupa Password -->
                    <form id="form-auth-forgot" onsubmit="handleMobileForgot(event)" class="hidden space-y-3.5 screen-fade">
                        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-800">
                            Masukkan NIS dan Email terdaftar untuk mengirim permintaan <strong>Reset Password</strong> ke Administrator sekolah.
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">NIS Siswa</label>
                            <input type="text" required placeholder="Contoh: 2524123" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Email Terdaftar</label>
                            <input type="email" required placeholder="hilman.2524123@siswa.sch.id" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs">
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-bold text-xs">
                            Kirim Permintaan Reset Sandi
                        </button>
                    </form>
                </div>

                <p class="text-center text-[10px] text-slate-400 pt-4">
                    SiHadir v2.0 • SMK Negeri 1 Bukittinggi
                </p>
            </div>
        </div>

        <!-- ================================================================= -->
        <!-- 2. SHELL UTAMA APLIKASI MOBILE (SETELAH LOGIN)                    -->
        <!-- ================================================================= -->
        <div id="mobile-app-shell" class="hidden flex-1 flex flex-col overflow-hidden bg-slate-50">
            <!-- AREA KONTEN SCROLLABLE -->
            <main id="mobile-main-content" class="flex-1 overflow-y-auto no-scrollbar pb-24">
                <!-- Konten halaman dirender oleh JavaScript -->
            </main>

            <!-- BOTTOM NAVIGATION BAR (5 MENU UTAMA) -->
            <nav class="bg-white/95 backdrop-blur-md border-t border-slate-200/90 px-2 pt-2 pb-4 sm:pb-3 grid grid-cols-5 items-center shrink-0 z-20 shadow-[0_-4px_20px_rgba(15,23,42,0.05)]">
                <button onclick="navigateMobile('home')" id="nav-home" class="mob-nav-btn flex flex-col items-center gap-1 text-blue-600">
                    <i class="fa-solid fa-house text-base"></i>
                    <span class="text-[10px] font-bold">Beranda</span>
                </button>
                <button onclick="navigateMobile('absen')" id="nav-absen" class="mob-nav-btn flex flex-col items-center gap-1 text-slate-400">
                    <div class="relative">
                        <i class="fa-solid fa-qrcode text-base"></i>
                        <span class="absolute -top-1 -right-1.5 w-2 h-2 rounded-full bg-emerald-500"></span>
                    </div>
                    <span class="text-[10px] font-semibold">Absen & QR</span>
                </button>
                <button onclick="navigateMobile('elearning')" id="nav-elearning" class="mob-nav-btn flex flex-col items-center gap-1 text-slate-400">
                    <i class="fa-solid fa-book-open text-base"></i>
                    <span class="text-[10px] font-semibold">E-Learning</span>
                </button>
                <button onclick="navigateMobile('nilai')" id="nav-nilai" class="mob-nav-btn flex flex-col items-center gap-1 text-slate-400">
                    <i class="fa-solid fa-award text-base"></i>
                    <span class="text-[10px] font-semibold">Nilai & Rapor</span>
                </button>
                <button onclick="navigateMobile('profil')" id="nav-profil" class="mob-nav-btn flex flex-col items-center gap-1 text-slate-400">
                    <i class="fa-solid fa-user text-base"></i>
                    <span class="text-[10px] font-semibold">Profil</span>
                </button>
            </nav>
        </div>

        <!-- ================================================================= -->
        <!-- MODAL MOBILE: KUMPULKAN TUGAS ONLINE                              -->
        <!-- ================================================================= -->
        <div id="mob-modal-tugas" class="hidden absolute inset-0 bg-slate-900/60 backdrop-blur-xs z-40 flex items-end">
            <div class="bg-white w-full rounded-t-[28px] p-5 space-y-4 shadow-2xl screen-fade">
                <div class="w-10 h-1 bg-slate-300 rounded-full mx-auto"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="font-heading font-extrabold text-sm text-slate-900">Kumpulkan Tugas Online</h4>
                        <p id="mob-tugas-modal-title" class="text-[11px] text-slate-500">Pemrograman Web</p>
                    </div>
                    <button onclick="closeMobModal('mob-modal-tugas')" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <form onsubmit="submitMobileTugas(event)" class="space-y-3">
                    <input type="hidden" id="mob-tugas-id">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Tautan Repository / Google Drive</label>
                        <input type="url" id="mob-tugas-link" required placeholder="https://github.com/hilman/tugas-laravel"
                            class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Lampiran File (PDF / ZIP)</label>
                        <input type="file" class="w-full text-[11px] text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-blue-50 file:text-blue-700">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Catatan untuk Guru</label>
                        <textarea id="mob-tugas-note" rows="2" placeholder="Tugas sudah selesai sesuai jobsheet..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md">
                        <i class="fa-solid fa-paper-plane mr-1.5"></i> Kirim Tugas Sekarang
                    </button>
                </form>
            </div>
        </div>

        <!-- ================================================================= -->
        <!-- MODAL MOBILE: PRATINJAU & UNDUH RAPOR SEMESTER (PDF)              -->
        <!-- ================================================================= -->
        <div id="mob-modal-rapor" class="hidden absolute inset-0 bg-slate-900/70 backdrop-blur-xs z-40 flex items-center justify-center p-4">
            <div class="bg-white w-full rounded-3xl overflow-hidden shadow-2xl flex flex-col max-h-[85%] screen-fade">
                <div class="px-4 py-3 bg-navy-900 text-white flex items-center justify-between">
                    <span class="text-xs font-bold flex items-center gap-1.5"><i class="fa-solid fa-file-pdf text-rose-400"></i> Rapor Semester Ganjil</span>
                    <button onclick="closeMobModal('mob-modal-rapor')" class="text-slate-300 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="p-4 overflow-y-auto text-[11px] space-y-3 text-slate-800">
                    <div class="text-center border-b border-slate-200 pb-2.5">
                        <p class="font-bold text-[10px] text-slate-400 uppercase">SMK Negeri 1 Bukittinggi</p>
                        <h5 class="font-heading font-extrabold text-sm text-navy-900">LAPORAN HASIL BELAJAR SISWA</h5>
                        <p class="text-[10px] text-slate-500">Tahun Ajaran 2026/2027 • Semester Ganjil</p>
                    </div>
                    <div class="grid grid-cols-2 gap-1 bg-slate-50 p-2.5 rounded-xl border border-slate-200/80 text-[10px]">
                        <div><span class="text-slate-400">Nama:</span> <strong>Hilman Hadi Kusuma</strong></div>
                        <div><span class="text-slate-400">NIS:</span> <strong>2524123</strong></div>
                        <div><span class="text-slate-400">Kelas:</span> <strong>X TJKT 1</strong></div>
                        <div><span class="text-slate-400">Kehadiran:</span> <strong class="text-emerald-600">94%</strong></div>
                    </div>
                    <table class="w-full border-collapse border border-slate-200 text-[10px]">
                        <thead class="bg-slate-100">
                            <tr>
                                <th class="border border-slate-200 p-1.5 text-left">Mata Pelajaran</th>
                                <th class="border border-slate-200 p-1.5 text-center">Akhir</th>
                                <th class="border border-slate-200 p-1.5 text-center">Predikat</th>
                            </tr>
                        </thead>
                        <tbody id="rapor-pdf-rows"></tbody>
                    </table>
                    <div class="p-2.5 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-between">
                        <span class="font-bold text-blue-900">Rata-Rata Nilai Akhir:</span>
                        <span class="font-heading font-extrabold text-sm text-blue-700">88.5 (Sangat Baik)</span>
                    </div>
                </div>
                <div class="p-3 border-t border-slate-100 bg-slate-50 flex gap-2">
                    <button onclick="closeMobModal('mob-modal-rapor')" class="flex-1 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">Tutup</button>
                    <button onclick="showMobToast('Rapor_Hilman_2524123.pdf berhasil diunduh!', 'success'); closeMobModal('mob-modal-rapor')"
                        class="flex-1 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-download"></i> Unduh PDF
                    </button>
                </div>
            </div>
        </div>

        <!-- ================================================================= -->
        <!-- MODAL MOBILE: UMPAN BALIK GURU PADA NILAI                         -->
        <!-- ================================================================= -->
        <div id="mob-modal-feedback" class="hidden absolute inset-0 bg-slate-900/60 backdrop-blur-xs z-40 flex items-center justify-center p-4">
            <div class="bg-white w-full rounded-3xl p-5 space-y-3 shadow-2xl screen-fade">
                <div class="flex items-center justify-between">
                    <h4 id="fb-mapel-title" class="font-heading font-extrabold text-sm text-slate-900">Detail Nilai</h4>
                    <button onclick="closeMobModal('mob-modal-feedback')" class="w-7 h-7 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center"><i class="fa-solid fa-xmark text-xs"></i></button>
                </div>
                <p id="fb-guru-name" class="text-[11px] text-slate-500"></p>
                <div id="fb-score-grid" class="grid grid-cols-3 gap-2 text-center"></div>
                <div class="p-3 rounded-2xl bg-blue-50/80 border border-blue-200 text-xs">
                    <p class="font-bold text-blue-900 text-[11px] mb-1"><i class="fa-solid fa-comment-dots mr-1"></i> Catatan & Umpan Balik Guru:</p>
                    <p id="fb-teacher-note" class="text-slate-700 text-[11px] leading-relaxed"></p>
                </div>
                <button onclick="closeMobModal('mob-modal-feedback')" class="w-full py-2.5 rounded-xl bg-navy-900 text-white text-xs font-bold">Mengerti</button>
            </div>
        </div>

        <!-- ================================================================= -->
        <!-- MODAL MOBILE: NOTIFIKASI                                          -->
        <!-- ================================================================= -->
        <div id="mob-modal-notif" class="hidden absolute inset-0 bg-slate-900/60 backdrop-blur-xs z-40 flex items-end">
            <div class="bg-white w-full rounded-t-[28px] p-5 space-y-3 shadow-2xl max-h-[75%] flex flex-col screen-fade">
                <div class="w-10 h-1 bg-slate-300 rounded-full mx-auto"></div>
                <div class="flex items-center justify-between">
                    <h4 class="font-heading font-extrabold text-sm text-slate-900">Notifikasi Siswa</h4>
                    <button onclick="closeMobModal('mob-modal-notif')" class="text-xs font-bold text-blue-600">Tutup</button>
                </div>
                <div class="space-y-2.5 overflow-y-auto text-xs">
                    <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200">
                        <p class="font-bold text-emerald-900"><i class="fa-solid fa-circle-check mr-1"></i> Presensi QR Tercatat</p>
                        <p class="text-[11px] text-emerald-700 mt-0.5">Kehadiran mata pelajaran Pemrograman Web tercatat pukul 07:15 WIB.</p>
                    </div>
                    <div class="p-3 rounded-2xl bg-blue-50 border border-blue-200">
                        <p class="font-bold text-blue-900"><i class="fa-solid fa-award mr-1"></i> Tugas Dinilai Guru</p>
                        <p class="text-[11px] text-blue-700 mt-0.5">Jobsheet Routing & Middleware Laravel memperoleh nilai 92.</p>
                    </div>
                    <div class="p-3 rounded-2xl bg-amber-50 border border-amber-200">
                        <p class="font-bold text-amber-900"><i class="fa-solid fa-clock mr-1"></i> Pengingat Tenggat Tugas</p>
                        <p class="text-[11px] text-amber-700 mt-0.5">Tugas Normalisasi Basis Data berakhir besok pukul 16:00 WIB.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOAST NOTIFICATION MOBILE -->
        <div id="mob-toast-box" class="absolute top-12 inset-x-4 z-50 flex flex-col gap-2 pointer-events-none"></div>

        <!-- HOME INDICATOR BAR (iOS/Android Gesture Pill) -->
        <div class="bg-white py-1.5 flex justify-center shrink-0">
            <div class="w-32 h-1 bg-slate-300 rounded-full"></div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- SCRIPT LOGIKA INTERAKTIF SIHADIR MOBILE                               -->
    <!-- ===================================================================== -->
    <script>
        // DATA PROFIL SISWA AKTIF
        const studentProfile = {
            nis: '2524123',
            nama: 'Hilman Hadi Kusuma',
            inisial: 'HH',
            kelas: 'X TJKT 1',
            waliKelas: 'Ahmad Zaki, S.T., M.Kom.',
            hpWali: '+62 812-6677-8899',
            email: 'hilman.2524123@siswa.sch.id',
            qrToken: 'SHD-2524123-2026',
            persenHadir: 94,
            rataNilai: 88.5,
            notifAktif: true
        };

        // STATE HALAMAN & SUB-TAB
        let currentMobileTab = 'home';
        let absenSubTab = 'qr'; // 'qr' | 'mandiri'
        let isCardFlipped = false;
        let isHighBrightness = false;
        let selectedSelfStatus = 'hadir'; // 'hadir' | 'izin' | 'sakit'
        let gpsLocationData = null;
        let selfieCaptured = false;
        let riwayatFilter = 'semua';

        let elearningSubTab = 'materi'; // 'materi' | 'tugas'
        let selectedMapelFilter = 'Semua';
        let mobileNilaiChart = null;

        // DATA JADWAL HARI INI
        const jadwalHariIni = [
            { jam: '07:15 - 09:30', mapel: 'Pemrograman Web', guru: 'Ahmad Zaki, S.T., M.Kom.', ruang: 'Lab Komputer 1', status: 'Berlangsung' },
            { jam: '09:45 - 12:00', mapel: 'Basis Data', guru: 'Budi Santoso, M.Kom.', ruang: 'Lab Komputer 2', status: 'Akan Datang' },
            { jam: '13:00 - 15:00', mapel: 'Administrasi Sistem Jaringan', guru: 'Rina Marlina, S.Pd.', ruang: 'Lab Jaringan', status: 'Akan Datang' }
        ];

        // DATA PENGUMUMAN
        const pengumumanList = [
            { judul: 'Wajib Bawa Kokarde QR Selama Ujian', waktu: 'Hari ini, 06:45', isi: 'Seluruh siswa kelas X & XI wajib mengenakan kartu kokarde QR dua sisi untuk pemindaian cepat di gerbang dan kelas.' },
            { judul: 'Pengumpulan Tugas Akhir Semester', waktu: 'Kemarin', isi: 'Batas akhir unggah laporan praktikum Laravel 10 pada menu E-Learning adalah Jumat pukul 16.00 WIB.' }
        ];

        // DATA RIWAYAT PRESENSI PRIBADI
        let riwayatPresensi = [
            { tanggal: '13 Des 2026', mapel: 'Pemrograman Web', status: 'hadir', metode: 'Scan QR Kokarde', waktu: '07:14 WIB', info: 'Tepat waktu' },
            { tanggal: '12 Des 2026', mapel: 'Basis Data', status: 'hadir', metode: 'Absen Mandiri (GPS)', waktu: '07:18 WIB', info: '-0.3049, 100.3692 (12m)' },
            { tanggal: '10 Des 2026', mapel: 'Administrasi Sistem Jaringan', status: 'sakit', metode: 'Upload Surat Dokter', waktu: '07:05 WIB', info: 'surat_dokter.pdf' },
            { tanggal: '08 Des 2026', mapel: 'Pemrograman Web', status: 'hadir', metode: 'Scan QR Kokarde', waktu: '07:12 WIB', info: 'Tepat waktu' }
        ];

        // DATA MATERI & TUGAS E-LEARNING
        const materiMobileList = [
            { id: 1, mapel: 'Pemrograman Web', tipe: 'Modul PDF', judul: 'Modul 4: Eloquent ORM & Relasi Tabel Laravel 10', ukuran: '2.1 MB', tanggal: '10 Des 2026' },
            { id: 2, mapel: 'Basis Data', tipe: 'Slide Presentasi', judul: 'Normalisasi Database 1NF, 2NF, 3NF & ERD', ukuran: '3.4 MB', tanggal: '09 Des 2026' },
            { id: 3, mapel: 'Administrasi Sistem Jaringan', tipe: 'Jobsheet', judul: 'Konfigurasi DHCP & DNS Server Debian 12', ukuran: '1.7 MB', tanggal: '07 Des 2026' }
        ];

        let tugasMobileList = [
            { id: 101, mapel: 'Pemrograman Web', judul: 'Praktikum CRUD & QR Code Generator', deadline: '14 Des 2026, 16:00', status: 'Dinilai', nilai: 92, link: 'https://github.com/hilman2524123/sihadir-qr' },
            { id: 102, mapel: 'Basis Data', judul: 'Perancangan ERD 11 Tabel Sistem Akademik', deadline: '15 Des 2026, 23:59', status: 'Belum Dikumpulkan', nilai: null, link: '' },
            { id: 103, mapel: 'Administrasi Sistem Jaringan', judul: 'Laporan Simulasi Topologi VLAN', deadline: '16 Des 2026, 15:00', status: 'Terkumpul', nilai: null, link: 'https://drive.google.com/file/d/vlan-hilman' }
        ];

        // DATA TRANSKRIP NILAI PER MATA PELAJARAN
        const transkripNilaiList = [
            { kode: 'PWB-101', mapel: 'Pemrograman Web', guru: 'Ahmad Zaki, S.T., M.Kom.', tugas: 92, uts: 88, uas: 91, akhir: 90.4, predikat: 'A', status: 'Tuntas', feedback: 'Struktur MVC Laravel sangat rapi, implementasi validasi dan relasi Eloquent berjalan tanpa error.' },
            { kode: 'BSD-102', mapel: 'Basis Data', guru: 'Budi Santoso, M.Kom.', tugas: 88, uts: 85, uas: 89, akhir: 87.5, predikat: 'B', status: 'Tuntas', feedback: 'Perancangan relasi antar tabel sudah tepat. Tingkatkan optimasi indeks pada query laporan.' },
            { kode: 'ASJ-103', mapel: 'Administrasi Sistem Jaringan', guru: 'Rina Marlina, S.Pd.', tugas: 86, uts: 87, uas: 89, akhir: 87.5, predikat: 'B', status: 'Tuntas', feedback: 'Konfigurasi server stabil dan dokumentasi jobsheet lengkap.' }
        ];

        // HELPER QR SVG & SUARA BEEP
        function createQRSVG(token, size = 140) {
            let hash = 0;
            for (let i = 0; i < token.length; i++) hash = ((hash << 5) - hash) + token.charCodeAt(i);
            const grid = 11;
            const cell = size / grid;
            let rects = '';
            for (let r = 0; r < grid; r++) {
                for (let c = 0; c < grid; c++) {
                    const finder = (r < 3 && c < 3) || (r < 3 && c >= grid - 3) || (r >= grid - 3 && c < 3);
                    const bit = ((Math.abs(hash + r * 17 + c * 11) % 3) === 0);
                    if (finder || bit) {
                        rects += `<rect x="${c * cell}" y="${r * cell}" width="${cell - 0.6}" height="${cell - 0.6}" rx="1.5" fill="#0f172a"/>`;
                    }
                }
            }
            return `<svg width="${size}" height="${size}" viewBox="0 0 ${size} ${size}" class="bg-white p-2 rounded-2xl shadow-inner border border-slate-200">${rects}</svg>`;
        }

        function playScannerBeep() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(920, ctx.currentTime);
                gain.gain.setValueAtTime(0.15, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.2);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.2);
            } catch (e) {}
        }

        function showMobToast(msg, type = 'success') {
            const box = document.getElementById('mob-toast-box');
            const bg = type === 'success' ? 'bg-emerald-600' : type === 'warning' ? 'bg-amber-500' : 'bg-navy-900';
            const icon = type === 'success' ? 'fa-circle-check' : type === 'warning' ? 'fa-triangle-exclamation' : 'fa-circle-info';
            const el = document.createElement('div');
            el.className = `${bg} text-white px-3.5 py-2.5 rounded-2xl shadow-xl text-[11px] font-semibold flex items-center gap-2 screen-fade`;
            el.innerHTML = `<i class="fa-solid ${icon}"></i><span>${msg}</span>`;
            box.appendChild(el);
            setTimeout(() => { el.style.opacity = '0'; setTimeout(() => el.remove(), 250); }, 2800);
        }

        // AUTENTIKASI & NAVIGASI MOBILE
        function switchAuthTab(tab) {
            ['login', 'register', 'forgot'].forEach(t => {
                const btn = document.getElementById(`tab-auth-${t}`);
                const form = document.getElementById(`form-auth-${t}`);
                if (t === tab) {
                    btn.className = 'py-2 rounded-xl bg-white text-blue-700 shadow-xs transition';
                    form.classList.remove('hidden');
                } else {
                    btn.className = 'py-2 rounded-xl text-slate-500 transition';
                    form.classList.add('hidden');
                }
            });
        }

        function loginAsDemoStudent() {
            document.getElementById('auth-screen').classList.add('hidden');
            document.getElementById('mobile-app-shell').classList.remove('hidden');
            navigateMobile('home');
            showMobToast(`Selamat datang, ${studentProfile.nama}!`, 'success');
        }

        function handleMobileLogin(e) {
            e.preventDefault();
            loginAsDemoStudent();
        }

        function handleMobileRegister(e) {
            e.preventDefault();
            showMobToast('Pengajuan registrasi terkirim! Menunggu validasi Admin.', 'info');
            switchAuthTab('login');
        }

        function handleMobileForgot(e) {
            e.preventDefault();
            showMobToast('Permintaan reset password dikirim ke Administrator.', 'info');
            switchAuthTab('login');
        }

        function logoutMobile() {
            document.getElementById('mobile-app-shell').classList.add('hidden');
            document.getElementById('auth-screen').classList.remove('hidden');
            showMobToast('Anda telah keluar dari akun siswa.', 'info');
        }

        function navigateMobile(tab) {
            currentMobileTab = tab;
            document.querySelectorAll('.mob-nav-btn').forEach(btn => {
                btn.classList.remove('text-blue-600');
                btn.classList.add('text-slate-400');
                btn.querySelector('span').className = 'text-[10px] font-semibold';
            });
            const active = document.getElementById(`nav-${tab}`);
            if (active) {
                active.classList.remove('text-slate-400');
                active.classList.add('text-blue-600');
                active.querySelector('span').className = 'text-[10px] font-bold';
            }

            const main = document.getElementById('mobile-main-content');
            main.scrollTop = 0;

            if (tab === 'home') renderHomeScreen(main);
            else if (tab === 'absen') renderAbsenScreen(main);
            else if (tab === 'elearning') renderElearningScreen(main);
            else if (tab === 'nilai') renderNilaiScreen(main);
            else if (tab === 'profil') renderProfilScreen(main);
        }

        // =====================================================================
        // HALAMAN 1: BERANDA (HOME MOBILE SISWA)
        // =====================================================================
        function renderHomeScreen(container) {
            const pendingCount = tugasMobileList.filter(t => t.status === 'Belum Dikumpulkan').length;
            const todayLog = riwayatPresensi[0];

            container.innerHTML = `
                <div class="screen-fade">
                    <!-- Header Navy Gradient -->
                    <div class="bg-gradient-to-br from-navy-900 via-navy-700 to-blue-600 text-white px-5 pt-4 pb-12 rounded-b-[32px] shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-cyan-400 to-blue-400 text-navy-900 font-heading font-extrabold text-sm flex items-center justify-center shadow-md border-2 border-white/30">
                                    ${studentProfile.inisial}
                                </div>
                                <div>
                                    <p class="text-[11px] text-blue-200">Assalamu'alaikum,</p>
                                    <h3 class="font-heading font-extrabold text-sm leading-tight">${studentProfile.nama}</h3>
                                    <p class="text-[10px] text-cyan-300 font-medium">${studentProfile.kelas} • NIS ${studentProfile.nis}</p>
                                </div>
                            </div>
                            <button onclick="openMobModal('mob-modal-notif')" class="relative w-10 h-10 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/15 flex items-center justify-center">
                                <i class="fa-solid fa-bell text-sm"></i>
                                <span class="absolute top-2.5 right-2.5 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-navy-900"></span>
                            </button>
                        </div>

                        <!-- Kartu Status Kehadiran Hari Ini -->
                        <div class="mt-4 p-3.5 rounded-2xl bg-white/12 backdrop-blur-md border border-white/20 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] uppercase tracking-wider text-blue-200 font-semibold">Status Hari Ini • Kamis</span>
                                <p class="text-xs font-bold mt-0.5 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span> ${todayLog.status.toUpperCase()} (${todayLog.waktu})
                                </p>
                                <p class="text-[10px] text-blue-100 mt-0.5">${todayLog.mapel}</p>
                            </div>
                            <button onclick="absenSubTab='qr'; navigateMobile('absen')" class="px-3 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-[11px] font-bold shadow-sm">
                                <i class="fa-solid fa-qrcode mr-1"></i> QR Saya
                            </button>
                        </div>
                    </div>

                    <!-- 3 Kartu Ringkasan Mengambang -->
                    <div class="px-5 -mt-7">
                        <div class="bg-white rounded-2xl p-3.5 shadow-md border border-slate-100 grid grid-cols-3 divide-x divide-slate-100 text-center">
                            <div>
                                <span class="text-[10px] text-slate-400 font-semibold block">Kehadiran</span>
                                <span class="font-heading font-extrabold text-base text-emerald-600">${studentProfile.persenHadir}%</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 font-semibold block">Rata Nilai</span>
                                <span class="font-heading font-extrabold text-base text-blue-600">${studentProfile.rataNilai}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 font-semibold block">Tugas Aktif</span>
                                <span class="font-heading font-extrabold text-base text-amber-500">${pendingCount} Baru</span>
                            </div>
                        </div>
                    </div>

                    <!-- 4 Aksi Cepat -->
                    <div class="px-5 mt-5">
                        <h4 class="font-heading font-bold text-xs text-slate-800 mb-3">Aksi Cepat Siswa</h4>
                        <div class="grid grid-cols-4 gap-2 text-center">
                            <button onclick="absenSubTab='qr'; navigateMobile('absen')" class="flex flex-col items-center gap-1.5 group">
                                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white flex items-center justify-center text-lg shadow-xs border border-blue-100 transition">
                                    <i class="fa-solid fa-qrcode"></i>
                                </div>
                                <span class="text-[10px] font-semibold text-slate-700 leading-tight">Kokarde QR</span>
                            </button>
                            <button onclick="absenSubTab='mandiri'; navigateMobile('absen')" class="flex flex-col items-center gap-1.5 group">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center text-lg shadow-xs border border-emerald-100 transition">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <span class="text-[10px] font-semibold text-slate-700 leading-tight">Absen GPS</span>
                            </button>
                            <button onclick="navigateMobile('elearning')" class="flex flex-col items-center gap-1.5 group">
                                <div class="w-12 h-12 rounded-2xl bg-cyan-50 text-cyan-600 group-hover:bg-cyan-600 group-hover:text-white flex items-center justify-center text-lg shadow-xs border border-cyan-100 transition">
                                    <i class="fa-solid fa-book-open-reader"></i>
                                </div>
                                <span class="text-[10px] font-semibold text-slate-700 leading-tight">E-Learning</span>
                            </button>
                            <button onclick="openRaporMobile()" class="flex flex-col items-center gap-1.5 group">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white flex items-center justify-center text-lg shadow-xs border border-indigo-100 transition">
                                    <i class="fa-solid fa-file-lines"></i>
                                </div>
                                <span class="text-[10px] font-semibold text-slate-700 leading-tight">Lihat Rapor</span>
                            </button>
                        </div>
                    </div>

                    <!-- Jadwal Pelajaran Hari Ini -->
                    <div class="px-5 mt-5">
                        <div class="flex items-center justify-between mb-2.5">
                            <h4 class="font-heading font-bold text-xs text-slate-800">Jadwal Pelajaran Hari Ini</h4>
                            <span class="text-[10px] font-semibold text-blue-600">3 Mata Pelajaran</span>
                        </div>
                        <div class="space-y-2.5">
                            ${jadwalHariIni.map(j => `
                                <div class="p-3 rounded-2xl bg-white border ${j.status === 'Berlangsung' ? 'border-blue-300 bg-blue-50/30' : 'border-slate-200/80'} shadow-2xs flex items-center justify-between gap-2">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono text-[10px] font-bold text-blue-700">${j.jam}</span>
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold ${j.status === 'Berlangsung' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500'}">${j.status}</span>
                                        </div>
                                        <p class="text-xs font-bold text-slate-900 mt-1">${j.mapel}</p>
                                        <p class="text-[10px] text-slate-500">${j.guru} • ${j.ruang}</p>
                                    </div>
                                    ${j.status === 'Berlangsung' ? `
                                        <button onclick="absenSubTab='qr'; navigateMobile('absen')" class="px-2.5 py-1.5 rounded-xl bg-blue-600 text-white text-[10px] font-bold shrink-0">
                                            Absen
                                        </button>
                                    ` : ''}
                                </div>
                            `).join('')}
                        </div>
                    </div>

                    <!-- Pengumuman & Berita Sekolah -->
                    <div class="px-5 mt-5 mb-4">
                        <h4 class="font-heading font-bold text-xs text-slate-800 mb-2.5">Pengumuman Sekolah</h4>
                        <div class="space-y-2.5">
                            ${pengumumanList.map(p => `
                                <div class="p-3.5 rounded-2xl bg-gradient-to-r from-amber-50 to-orange-50/50 border border-amber-200/80">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[10px] font-bold text-amber-700"><i class="fa-solid fa-bullhorn mr-1"></i> Info Sekolah</span>
                                        <span class="text-[9px] text-slate-400">${p.waktu}</span>
                                    </div>
                                    <p class="text-xs font-bold text-slate-900 mt-1">${p.judul}</p>
                                    <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">${p.isi}</p>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>
            `;
        }

        // =====================================================================
        // HALAMAN 2: ABSEN & QR (KOKARDE 2 SISI FLIP + ABSEN MANDIRI GPS/KAMERA)
        // =====================================================================
        function renderAbsenScreen(container) {
            const filteredLogs = riwayatFilter === 'semua'
                ? riwayatPresensi
                : riwayatPresensi.filter(r => r.status === riwayatFilter);

            container.innerHTML = `
                <div class="screen-fade">
                    <!-- Header Halaman -->
                    <div class="bg-navy-900 text-white px-5 pt-3 pb-4">
                        <h3 class="font-heading font-extrabold text-base">Presensi & Kokarde QR</h3>
                        <p class="text-[11px] text-blue-200">Tunjukkan QR ke guru atau isi absensi mandiri</p>

                        <!-- Sub-tab Switcher -->
                        <div class="grid grid-cols-2 gap-1.5 bg-slate-800 p-1 rounded-2xl mt-3 text-xs font-bold">
                            <button onclick="absenSubTab='qr'; renderAbsenScreen(document.getElementById('mobile-main-content'))"
                                class="py-2 rounded-xl transition ${absenSubTab === 'qr' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-400'}">
                                <i class="fa-solid fa-id-badge mr-1"></i> Kokarde QR
                            </button>
                            <button onclick="absenSubTab='mandiri'; renderAbsenScreen(document.getElementById('mobile-main-content'))"
                                class="py-2 rounded-xl transition ${absenSubTab === 'mandiri' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-400'}">
                                <i class="fa-solid fa-location-crosshairs mr-1"></i> Absen Mandiri
                            </button>
                        </div>
                    </div>

                    ${absenSubTab === 'qr' ? `
                        <!-- SUB-TAB A: KOKARDE QR DIGITAL 2 SISI INTERAKTIF -->
                        <div class="p-5 flex flex-col items-center">
                            <div class="w-full flex items-center justify-between mb-3">
                                <span class="text-[11px] font-semibold text-slate-500"><i class="fa-solid fa-rotate mr-1 text-blue-600"></i> Ketuk kartu untuk membalik sisi</span>
                                <button onclick="toggleBrightnessMode()" class="px-2.5 py-1 rounded-lg text-[10px] font-bold border ${isHighBrightness ? 'bg-amber-400 text-slate-950 border-amber-500' : 'bg-white text-slate-600 border-slate-200'}">
                                    <i class="fa-solid fa-sun mr-1"></i> ${isHighBrightness ? 'Terang Maksimal' : 'Cerahkan Layar'}
                                </button>
                            </div>

                            <!-- Kartu 3D Flip (Ukuran B1 Proporsional) -->
                            <div onclick="flipKokardeCard()" class="w-64 h-[370px] perspective-1000 cursor-pointer select-none my-1">
                                <div id="kokarde-3d-inner" class="relative w-full h-full transform-style-3d ${isCardFlipped ? 'rotate-y-180' : ''}">
                                    
                                    <!-- SISI DEPAN KOKARDE (BIODATA & FOTO SISWA) -->
                                    <div class="absolute inset-0 backface-hidden rounded-[28px] overflow-hidden shadow-xl border-2 border-blue-900/20 bg-white flex flex-col justify-between">
                                        <div class="bg-gradient-to-br from-navy-900 via-navy-700 to-blue-600 text-white p-4 text-center relative">
                                            <div class="w-10 h-1.5 bg-white/30 rounded-full mx-auto mb-2"></div>
                                            <p class="font-heading font-extrabold text-xs tracking-wider">KARTU PELAJAR DIGITAL</p>
                                            <p class="text-[9px] text-cyan-300">SMK NEGERI 1 BUKITTINGGI • SiHadir</p>
                                        </div>
                                        <div class="p-5 flex flex-col items-center text-center flex-1 justify-center">
                                            <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-blue-600 to-cyan-400 p-1 shadow-md mb-3">
                                                <div class="w-full h-full rounded-full bg-navy-900 text-white flex items-center justify-center font-heading font-extrabold text-2xl">
                                                    ${studentProfile.inisial}
                                                </div>
                                            </div>
                                            <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[10px] font-bold mb-1">SISWA AKTIF</span>
                                            <h4 class="font-heading font-extrabold text-base text-slate-900 leading-snug">${studentProfile.nama}</h4>
                                            <p class="text-xs font-semibold text-blue-600 mt-0.5">${studentProfile.kelas}</p>
                                            <div class="mt-3 px-4 py-1.5 rounded-xl bg-slate-100 font-mono text-xs font-bold text-slate-700">
                                                NIS: ${studentProfile.nis}
                                            </div>
                                        </div>
                                        <div class="bg-navy-900 text-white/80 py-2 text-center text-[10px] font-semibold">
                                            Sisi Depan • Ketuk untuk Lihat QR <i class="fa-solid fa-arrow-right ml-1"></i>
                                        </div>
                                    </div>

                                    <!-- SISI BELAKANG KOKARDE (QR CODE ABSENSI) -->
                                    <div class="absolute inset-0 backface-hidden rotate-y-180 rounded-[28px] overflow-hidden shadow-xl border-2 border-cyan-400 ${isHighBrightness ? 'bg-white ring-4 ring-amber-300' : 'bg-slate-50'} flex flex-col justify-between">
                                        <div class="bg-navy-900 text-white p-3.5 text-center">
                                            <div class="w-10 h-1.5 bg-white/30 rounded-full mx-auto mb-1.5"></div>
                                            <p class="font-heading font-extrabold text-xs tracking-wider text-cyan-300">QR CODE PRESENSI</p>
                                            <p class="text-[9px] text-slate-300">Arahkan ke Kamera Scanner Guru</p>
                                        </div>
                                        <div class="p-4 flex flex-col items-center justify-center flex-1 relative">
                                            <div class="relative flex items-center justify-center">
                                                <div class="absolute inset-0 rounded-2xl border-2 border-emerald-400 qr-pulse"></div>
                                                ${createQRSVG(studentProfile.qrToken, 155)}
                                            </div>
                                            <span class="mt-3 px-3 py-1 rounded-lg bg-navy-900 text-cyan-300 font-mono text-[11px] font-bold tracking-wide">
                                                ${studentProfile.qrToken}
                                            </span>
                                            <p class="text-[10px] text-slate-500 mt-1.5">Berlaku Tahun Ajaran 2026/2027</p>
                                        </div>
                                        <div class="bg-blue-600 text-white py-2 text-center text-[10px] font-semibold">
                                            Sisi Belakang • Ukuran B1 (65 × 102 mm)
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Simulasi Scan oleh Guru -->
                            <button onclick="simulateTeacherScannedMe()" class="mt-4 w-full py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-lg shadow-emerald-600/25 flex items-center justify-center gap-2 transition">
                                <i class="fa-solid fa-volume-high"></i> Simulasi Dipindai Guru Sekarang
                            </button>
                        </div>
                    ` : `
                        <!-- SUB-TAB B: ABSEN MANDIRI (GPS + KAMERA REALTIME / IZIN) -->
                        <div class="p-5 space-y-4">
                            <form onsubmit="submitSelfAttendance(event)" class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-xs space-y-3.5">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Mata Pelajaran</label>
                                    <select id="self-absen-mapel" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold">
                                        <option value="Pemrograman Web">Pemrograman Web (07:15 - 09:30)</option>
                                        <option value="Basis Data">Basis Data (09:45 - 12:00)</option>
                                        <option value="Administrasi Sistem Jaringan">Adm. Sistem Jaringan (13:00 - 15:00)</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Status Kehadiran</label>
                                    <div class="grid grid-cols-3 gap-2">
                                        ${[
                                            { id: 'hadir', label: 'Hadir', icon: 'fa-user-check', color: 'emerald' },
                                            { id: 'izin', label: 'Izin', icon: 'fa-envelope-open-text', color: 'blue' },
                                            { id: 'sakit', label: 'Sakit', icon: 'fa-notes-medical', color: 'amber' }
                                        ].map(st => `
                                            <button type="button" onclick="selectedSelfStatus='${st.id}'; renderAbsenScreen(document.getElementById('mobile-main-content'))"
                                                class="py-2.5 px-2 rounded-xl border text-xs font-bold flex flex-col items-center gap-1 transition ${
                                                    selectedSelfStatus === st.id
                                                        ? `bg-${st.color}-600 text-white border-${st.color}-600 shadow-xs`
                                                        : 'bg-slate-50 text-slate-600 border-slate-200'
                                                }">
                                                <i class="fa-solid ${st.icon}"></i>
                                                <span>${st.label}</span>
                                            </button>
                                        `).join('')}
                                    </div>
                                </div>

                                ${selectedSelfStatus === 'hadir' ? `
                                    <!-- Validasi Lokasi GPS -->
                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[11px] font-bold text-slate-700"><i class="fa-solid fa-location-dot text-rose-500 mr-1"></i> Lokasi GPS Sekolah</span>
                                            <button type="button" onclick="detectStudentGPS()" class="px-2.5 py-1 rounded-lg bg-blue-600 text-white text-[10px] font-bold">
                                                ${gpsLocationData ? 'Perbarui GPS' : 'Deteksi Lokasi'}
                                            </button>
                                        </div>
                                        ${gpsLocationData ? `
                                            <div class="text-[10px] text-emerald-700 bg-emerald-50 p-2 rounded-lg border border-emerald-200 font-medium">
                                                <i class="fa-solid fa-circle-check mr-1"></i> Koordinat: <strong>${gpsLocationData.lat}, ${gpsLocationData.lng}</strong><br>
                                                Jarak ke SMK N 1 Bukittinggi: <strong>14 meter (Dalam Radius Valid)</strong>
                                            </div>
                                        ` : `<p class="text-[10px] text-slate-400">Tekan tombol "Deteksi Lokasi" untuk memverifikasi posisi Anda di area sekolah.</p>`}
                                    </div>

                                    <!-- Validasi Kamera Selfie Realtime -->
                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[11px] font-bold text-slate-700"><i class="fa-solid fa-camera text-blue-600 mr-1"></i> Foto Selfie Realtime</span>
                                            <button type="button" onclick="captureStudentSelfie()" class="px-2.5 py-1 rounded-lg bg-navy-900 text-white text-[10px] font-bold">
                                                ${selfieCaptured ? 'Ambil Ulang' : 'Buka Kamera'}
                                            </button>
                                        </div>
                                        ${selfieCaptured ? `
                                            <div class="p-2.5 rounded-xl bg-blue-50 border border-blue-200 flex items-center gap-2.5">
                                                <div class="w-10 h-10 rounded-xl bg-navy-900 text-cyan-300 flex items-center justify-center font-bold text-xs shrink-0">
                                                    <i class="fa-solid fa-user-check"></i>
                                                </div>
                                                <div class="text-[10px]">
                                                    <p class="font-bold text-blue-900">Foto Selfie Terverifikasi</p>
                                                    <p class="text-blue-700">Timestamp: 13 Des 2026 • Wajah Cocok</p>
                                                </div>
                                            </div>
                                        ` : `<p class="text-[10px] text-slate-400">Wajib mengambil foto selfie langsung untuk mencegah titip absen.</p>`}
                                    </div>
                                ` : `
                                    <!-- Form Alasan & Upload Surat Izin / Sakit -->
                                    <div class="space-y-2.5">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Alasan ${selectedSelfStatus === 'izin' ? 'Izin' : 'Sakit'}</label>
                                            <input type="text" id="self-absen-reason" required placeholder="Tuliskan keterangan lengkap..."
                                                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Unggah Surat Keterangan (PDF/JPG)</label>
                                            <input type="file" class="w-full text-[11px] text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-amber-50 file:text-amber-700">
                                        </div>
                                    </div>
                                `}

                                <button type="submit" class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md">
                                    Kirim Absensi Sekarang
                                </button>
                            </form>
                        </div>
                    `}

                    <!-- Riwayat Presensi Pribadi -->
                    <div class="px-5 pb-4">
                        <div class="flex items-center justify-between mb-2.5">
                            <h4 class="font-heading font-bold text-xs text-slate-800">Riwayat Presensi Saya</h4>
                            <select onchange="riwayatFilter=this.value; renderAbsenScreen(document.getElementById('mobile-main-content'))"
                                class="px-2 py-1 bg-white border border-slate-200 rounded-lg text-[10px] font-bold text-slate-600">
                                <option value="semua" ${riwayatFilter==='semua'?'selected':''}>Semua</option>
                                <option value="hadir" ${riwayatFilter==='hadir'?'selected':''}>Hadir</option>
                                <option value="sakit" ${riwayatFilter==='sakit'?'selected':''}>Sakit</option>
                                <option value="izin" ${riwayatFilter==='izin'?'selected':''}>Izin</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            ${filteredLogs.map(r => `
                                <div class="p-3 rounded-2xl bg-white border border-slate-200/80 flex items-center justify-between text-xs">
                                    <div>
                                        <p class="font-bold text-slate-900">${r.mapel}</p>
                                        <p class="text-[10px] text-slate-400">${r.tanggal} • ${r.metode}</p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase ${
                                        r.status === 'hadir' ? 'bg-emerald-100 text-emerald-700' :
                                        r.status === 'sakit' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700'
                                    }">${r.status}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>
            `;
        }

        function flipKokardeCard() {
            isCardFlipped = !isCardFlipped;
            const inner = document.getElementById('kokarde-3d-inner');
            if (inner) {
                if (isCardFlipped) inner.classList.add('rotate-y-180');
                else inner.classList.remove('rotate-y-180');
            }
        }

        function toggleBrightnessMode() {
            isHighBrightness = !isHighBrightness;
            renderAbsenScreen(document.getElementById('mobile-main-content'));
            showMobToast(isHighBrightness ? 'Mode kecerahan tinggi diaktifkan untuk scan QR!' : 'Kecerahan layar kembali normal.', 'info');
        }

        function simulateTeacherScannedMe() {
            isCardFlipped = true;
            playScannerBeep();
            riwayatPresensi.unshift({
                tanggal: '13 Des 2026',
                mapel: 'Pemrograman Web',
                status: 'hadir',
                metode: 'Scan QR Kokarde',
                waktu: 'Baru saja',
                info: 'Terverifikasi oleh Guru'
            });
            renderAbsenScreen(document.getElementById('mobile-main-content'));
            showMobToast('Beep! Kokarde QR berhasil dipindai guru. Status: HADIR!', 'success');
        }

        function detectStudentGPS() {
            gpsLocationData = { lat: '-0.304912', lng: '100.369245' };
            renderAbsenScreen(document.getElementById('mobile-main-content'));
            showMobToast('Lokasi GPS terdeteksi dalam radius sekolah (14m)!', 'success');
        }

        function captureStudentSelfie() {
            selfieCaptured = true;
            renderAbsenScreen(document.getElementById('mobile-main-content'));
            showMobToast('Foto kamera selfie realtime berhasil diambil!', 'success');
        }

        function submitSelfAttendance(e) {
            e.preventDefault();
            if (selectedSelfStatus === 'hadir' && (!gpsLocationData || !selfieCaptured)) {
                showMobToast('Harap deteksi lokasi GPS dan ambil foto kamera terlebih dahulu!', 'warning');
                return;
            }
            const mapel = document.getElementById('self-absen-mapel').value;
            riwayatPresensi.unshift({
                tanggal: '13 Des 2026',
                mapel,
                status: selectedSelfStatus,
                metode: selectedSelfStatus === 'hadir' ? 'Absen Mandiri (GPS+Kamera)' : 'Lampiran Surat',
                waktu: 'Baru saja',
                info: 'Tersimpan'
            });
            gpsLocationData = null;
            selfieCaptured = false;
            renderAbsenScreen(document.getElementById('mobile-main-content'));
            showMobToast(`Absensi (${selectedSelfStatus.toUpperCase()}) berhasil dikirim!`, 'success');
        }

        // =====================================================================
        // HALAMAN 3: E-LEARNING & TUGAS ONLINE
        // =====================================================================
        function renderElearningScreen(container) {
            const mapelTabs = ['Semua', 'Pemrograman Web', 'Basis Data', 'Administrasi Sistem Jaringan'];
            const filteredMateri = selectedMapelFilter === 'Semua'
                ? materiMobileList
                : materiMobileList.filter(m => m.mapel === selectedMapelFilter);

            container.innerHTML = `
                <div class="screen-fade">
                    <div class="bg-navy-900 text-white px-5 pt-3 pb-4">
                        <h3 class="font-heading font-extrabold text-base">E-Learning & Tugas</h3>
                        <p class="text-[11px] text-blue-200">Materi kelas X TJKT 1 & pengumpulan tugas digital</p>

                        <div class="grid grid-cols-2 gap-1.5 bg-slate-800 p-1 rounded-2xl mt-3 text-xs font-bold">
                            <button onclick="elearningSubTab='materi'; renderElearningScreen(document.getElementById('mobile-main-content'))"
                                class="py-2 rounded-xl transition ${elearningSubTab === 'materi' ? 'bg-blue-600 text-white' : 'text-slate-400'}">
                                <i class="fa-solid fa-file-lines mr-1"></i> Materi Kelas
                            </button>
                            <button onclick="elearningSubTab='tugas'; renderElearningScreen(document.getElementById('mobile-main-content'))"
                                class="py-2 rounded-xl transition ${elearningSubTab === 'tugas' ? 'bg-blue-600 text-white' : 'text-slate-400'}">
                                <i class="fa-solid fa-list-check mr-1"></i> Tugas Online
                            </button>
                        </div>
                    </div>

                    ${elearningSubTab === 'materi' ? `
                        <div class="p-5 space-y-3.5">
                            <!-- Chip Filter Mapel -->
                            <div class="flex gap-1.5 overflow-x-auto no-scrollbar pb-1">
                                ${mapelTabs.map(mp => `
                                    <button onclick="selectedMapelFilter='${mp}'; renderElearningScreen(document.getElementById('mobile-main-content'))"
                                        class="px-3 py-1.5 rounded-full text-[11px] font-bold whitespace-nowrap transition ${
                                            selectedMapelFilter === mp ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200'
                                        }">
                                        ${mp === 'Administrasi Sistem Jaringan' ? 'Adm. Jaringan' : mp}
                                    </button>
                                `).join('')}
                            </div>

                            <!-- Daftar Kartu Materi -->
                            <div class="space-y-3">
                                ${filteredMateri.map(m => `
                                    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-2xs space-y-2.5">
                                        <div class="flex items-center justify-between">
                                            <span class="px-2.5 py-0.5 rounded-lg bg-cyan-50 text-cyan-700 text-[10px] font-bold">${m.tipe}</span>
                                            <span class="text-[10px] text-slate-400">${m.tanggal} • ${m.ukuran}</span>
                                        </div>
                                        <div>
                                            <p class="text-[10px] font-bold text-blue-600">${m.mapel}</p>
                                            <h4 class="text-xs font-bold text-slate-900 mt-0.5 leading-snug">${m.judul}</h4>
                                        </div>
                                        <div class="pt-2 border-t border-slate-100 flex gap-2">
                                            <button onclick="showMobToast('Membuka pratinjau: ${m.judul}', 'info')"
                                                class="flex-1 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold">
                                                <i class="fa-solid fa-eye mr-1"></i> Pratinjau
                                            </button>
                                            <button onclick="showMobToast('Mengunduh berkas (${m.ukuran})...', 'success')"
                                                class="flex-1 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-bold">
                                                <i class="fa-solid fa-download mr-1"></i> Unduh
                                            </button>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    ` : `
                        <!-- SUB-TAB TUGAS ONLINE -->
                        <div class="p-5 space-y-3">
                            ${tugasMobileList.map(t => {
                                const isDone = t.status !== 'Belum Dikumpulkan';
                                return `
                                    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-2xs space-y-2.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-[10px] font-bold text-blue-600">${t.mapel}</span>
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold ${
                                                t.status === 'Dinilai' ? 'bg-emerald-100 text-emerald-700' :
                                                t.status === 'Terkumpul' ? 'bg-blue-100 text-blue-700' :
                                                'bg-amber-100 text-amber-700'
                                            }">${t.status}${t.nilai ? ` (${t.nilai})` : ''}</span>
                                        </div>
                                        <h4 class="text-xs font-bold text-slate-900">${t.judul}</h4>
                                        <p class="text-[10px] text-slate-500"><i class="fa-regular fa-clock mr-1 text-rose-500"></i> Tenggat: ${t.deadline}</p>
                                        ${t.link ? `<p class="text-[10px] font-mono text-blue-600 truncate bg-blue-50 px-2.5 py-1 rounded-lg">${t.link}</p>` : ''}
                                        <button onclick="openSubmitTugasModal(${t.id})"
                                            class="w-full py-2.5 rounded-xl text-[11px] font-bold transition ${
                                                isDone ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-emerald-600 text-white hover:bg-emerald-700 shadow-xs'
                                            }">
                                            <i class="fa-solid ${isDone ? 'fa-pen' : 'fa-upload'} mr-1"></i> ${isDone ? 'Perbarui Pengumpulan' : 'Kumpulkan Tugas'}
                                        </button>
                                    </div>
                                `;
                            }).join('')}
                        </div>
                    `}
                </div>
            `;
        }

        function openSubmitTugasModal(tugasId) {
            const t = tugasMobileList.find(item => item.id === tugasId);
            if (!t) return;
            document.getElementById('mob-tugas-id').value = t.id;
            document.getElementById('mob-tugas-modal-title').textContent = `${t.mapel} • ${t.judul}`;
            document.getElementById('mob-tugas-link').value = t.link || '';
            openMobModal('mob-modal-tugas');
        }

        function submitMobileTugas(e) {
            e.preventDefault();
            const id = Number(document.getElementById('mob-tugas-id').value);
            const link = document.getElementById('mob-tugas-link').value;
            const idx = tugasMobileList.findIndex(item => item.id === id);
            if (idx >= 0) {
                tugasMobileList[idx].status = 'Terkumpul';
                tugasMobileList[idx].link = link;
            }
            closeMobModal('mob-modal-tugas');
            renderElearningScreen(document.getElementById('mobile-main-content'));
            showMobToast('Tugas berhasil dikirim ke guru pengampu!', 'success');
        }

        // =====================================================================
        // HALAMAN 4: NILAI & RAPOR SEMESTER
        // =====================================================================
        function renderNilaiScreen(container) {
            container.innerHTML = `
                <div class="screen-fade">
                    <div class="bg-navy-900 text-white px-5 pt-3 pb-5 rounded-b-[28px]">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-heading font-extrabold text-base">Nilai & Rapor Belajar</h3>
                                <p class="text-[11px] text-blue-200">Semester Ganjil • Tahun Ajaran 2026/2027</p>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] text-cyan-300 block">Rata-Rata</span>
                                <span class="font-heading font-extrabold text-xl text-white">${studentProfile.rataNilai}</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-5 space-y-4">
                        <!-- Grafik Perkembangan Nilai -->
                        <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                            <h4 class="font-heading font-bold text-xs text-slate-800 mb-2">Grafik Nilai Akhir per Mata Pelajaran</h4>
                            <div class="h-40">
                                <canvas id="mobNilaiChart"></canvas>
                            </div>
                        </div>

                        <!-- Daftar Transkrip Nilai -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-heading font-bold text-xs text-slate-800">Transkrip Nilai (Ketuk untuk Umpan Balik)</h4>
                                <span class="text-[10px] text-slate-400">KKM: 75</span>
                            </div>
                            <div class="space-y-2.5">
                                ${transkripNilaiList.map((n, idx) => `
                                    <button onclick="openFeedbackDetail(${idx})" class="w-full text-left p-3.5 rounded-2xl bg-white border border-slate-200/90 hover:border-blue-300 shadow-2xs transition">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <span class="font-mono text-[10px] font-bold text-blue-600">${n.kode}</span>
                                                <h5 class="text-xs font-bold text-slate-900">${n.mapel}</h5>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="font-heading font-extrabold text-sm text-slate-900">${n.akhir}</span>
                                                <span class="px-2 py-0.5 rounded-lg text-[10px] font-extrabold ${n.predikat === 'A' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700'}">${n.predikat}</span>
                                            </div>
                                        </div>
                                        <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-500">
                                            <span>Tugas: <strong>${n.tugas}</strong> • UTS: <strong>${n.uts}</strong> • UAS: <strong>${n.uas}</strong></span>
                                            <span class="text-blue-600 font-semibold">Catatan Guru <i class="fa-solid fa-chevron-right text-[9px]"></i></span>
                                        </div>
                                    </button>
                                `).join('')}
                            </div>
                        </div>

                        <!-- Tombol Pratinjau & Unduh Rapor PDF -->
                        <button onclick="openRaporMobile()" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-navy-900 to-blue-700 text-white font-bold text-xs shadow-lg flex items-center justify-center gap-2">
                            <i class="fa-solid fa-file-pdf text-rose-400 text-sm"></i> Pratinjau & Unduh Rapor Semester (PDF)
                        </button>
                    </div>
                </div>
            `;

            setTimeout(() => {
                const ctx = document.getElementById('mobNilaiChart');
                if (!ctx) return;
                if (mobileNilaiChart) mobileNilaiChart.destroy();
                mobileNilaiChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Pemrog. Web', 'Basis Data', 'Adm. Jaringan'],
                        datasets: [{
                            label: 'Nilai Akhir',
                            data: transkripNilaiList.map(n => n.akhir),
                            backgroundColor: ['#2563eb', '#06b6d4', '#10b981'],
                            borderRadius: 8,
                            barThickness: 28
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { min: 60, max: 100 } }
                    }
                });
            }, 50);
        }

        function openFeedbackDetail(idx) {
            const n = transkripNilaiList[idx];
            if (!n) return;
            document.getElementById('fb-mapel-title').textContent = `${n.mapel} (Predikat ${n.predikat})`;
            document.getElementById('fb-guru-name').textContent = `Guru Pengampu: ${n.guru}`;
            document.getElementById('fb-score-grid').innerHTML = `
                <div class="p-2 rounded-xl bg-slate-50 border border-slate-200"><span class="text-[10px] text-slate-400 block">Tugas</span><strong class="text-xs">${n.tugas}</strong></div>
                <div class="p-2 rounded-xl bg-slate-50 border border-slate-200"><span class="text-[10px] text-slate-400 block">UTS</span><strong class="text-xs">${n.uts}</strong></div>
                <div class="p-2 rounded-xl bg-slate-50 border border-slate-200"><span class="text-[10px] text-slate-400 block">UAS</span><strong class="text-xs">${n.uas}</strong></div>
            `;
            document.getElementById('fb-teacher-note').textContent = n.feedback;
            openMobModal('mob-modal-feedback');
        }

        function openRaporMobile() {
            const tbody = document.getElementById('rapor-pdf-rows');
            tbody.innerHTML = transkripNilaiList.map(n => `
                <tr>
                    <td class="border border-slate-200 p-1.5 font-semibold">${n.mapel}</td>
                    <td class="border border-slate-200 p-1.5 text-center font-bold">${n.akhir}</td>
                    <td class="border border-slate-200 p-1.5 text-center font-bold text-emerald-700">${n.predikat} (${n.status})</td>
                </tr>
            `).join('');
            openMobModal('mob-modal-rapor');
        }

        // =====================================================================
        // HALAMAN 5: PROFIL SISWA & PENGATURAN
        // =====================================================================
        function renderProfilScreen(container) {
            container.innerHTML = `
                <div class="screen-fade">
                    <div class="bg-gradient-to-br from-navy-900 to-blue-700 text-white px-5 pt-5 pb-8 rounded-b-[32px] text-center">
                        <div class="w-20 h-20 rounded-full bg-cyan-400/20 border-2 border-cyan-300 mx-auto flex items-center justify-center font-heading font-extrabold text-2xl text-cyan-300 shadow-lg">
                            ${studentProfile.inisial}
                        </div>
                        <h3 class="font-heading font-extrabold text-base mt-3">${studentProfile.nama}</h3>
                        <p class="text-xs text-blue-200">NIS: ${studentProfile.nis} • Kelas ${studentProfile.kelas}</p>
                    </div>

                    <div class="p-5 space-y-4">
                        <!-- Kartu Biodata -->
                        <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs space-y-2.5 text-xs">
                            <h4 class="font-heading font-bold text-slate-800 border-b border-slate-100 pb-2">Biodata Akademik</h4>
                            <div class="flex justify-between"><span class="text-slate-400">Wali Kelas</span><span class="font-semibold text-slate-800">${studentProfile.waliKelas}</span></div>
                            <div class="flex justify-between"><span class="text-slate-400">Email Siswa</span><span class="font-semibold text-slate-800">${studentProfile.email}</span></div>
                            <div class="flex justify-between"><span class="text-slate-400">No. HP Wali</span><span class="font-semibold text-slate-800">${studentProfile.hpWali}</span></div>
                            <div class="flex justify-between"><span class="text-slate-400">Token Kokarde</span><span class="font-mono font-bold text-blue-600">${studentProfile.qrToken}</span></div>
                        </div>

                        <!-- Pengaturan Notifikasi & Password -->
                        <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs space-y-3 text-xs">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-bold text-slate-800">Pengingat Jadwal & Tugas</p>
                                    <p class="text-[10px] text-slate-400">Notifikasi 15 menit sebelum sesi kelas</p>
                                </div>
                                <button onclick="studentProfile.notifAktif=!studentProfile.notifAktif; renderProfilScreen(document.getElementById('mobile-main-content')); showMobToast('Pengaturan notifikasi diperbarui!', 'info')"
                                    class="w-11 h-6 rounded-full p-1 transition ${studentProfile.notifAktif ? 'bg-emerald-500' : 'bg-slate-300'}">
                                    <div class="w-4 h-4 rounded-full bg-white transition transform ${studentProfile.notifAktif ? 'translate-x-5' : ''}"></div>
                                </button>
                            </div>
                            <div class="pt-2 border-t border-slate-100">
                                <button onclick="showMobToast('Tautan ubah password dikirim ke email siswa.', 'info')"
                                    class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-key text-blue-600"></i> Ubah Kata Sandi Akun
                                </button>
                            </div>
                        </div>

                        <!-- Tombol Logout -->
                        <button onclick="logoutMobile()" class="w-full py-3 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-bold text-xs flex items-center justify-center gap-2">
                            <i class="fa-solid fa-right-from-bracket"></i> Keluar dari Aplikasi
                        </button>
                    </div>
                </div>
            `;
        }

        // HELPER MODAL
        function openMobModal(id) {
            const el = document.getElementById(id);
            if (el) el.classList.remove('hidden');
        }
        function closeMobModal(id) {
            const el = document.getElementById(id);
            if (el) el.classList.add('hidden');
        }
    </script>
</body>
</html>
