# SiHadir — Sistem Informasi Kehadiran & Akademik Siswa

## Demo Aplikasi

- [InfinityFree](https://haku.infinityfreeapp.com)
- [Wasmer](https://sihadir.wasmer.app/)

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
| **Penyusun** | Hilman Hadi Kusuma (NIM: `2524123`) &  Farhan Febriansyah (NIM: `2524114`) |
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
