# SiHadir

SiHadir is a Laravel 10 attendance application for managing students and classes, recording attendance manually or by QR code, and printing monthly attendance reports.

## Requirements

- PHP 8.1+ with PDO MySQL
- Composer
- MySQL/MariaDB

## Local setup

1. Create a MySQL database and set `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.
2. Install PHP dependencies with `composer install`.
3. Generate an application key with `php artisan key:generate`.
4. Create the tables and sample data with `php artisan migrate --seed`.
5. Link uploaded photos and evidence with `php artisan storage:link`.
6. Run the application with `php artisan serve`.

The app uses the configured Laravel database connection (`mysql` by default). For local Laragon use, create the database in phpMyAdmin first, then set the matching database name in `.env`.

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

The seeder creates:

- Admin: `admin@sihadir.sch.id`
- Guru: `haku@teach.sch.id`
- Siswa: `haku@student.sch.id`
- Password for both: `password123`

Change these demo passwords before using the app beyond local development.

## Features

- Session-based login and administrator-only management routes
- Student, classroom, subject, and account management
- Per-class attendance with manual status entry, notes, and optional evidence uploads
- QR kokarde generation and camera/manual QR attendance
- Attendance history filters, dashboard summaries, and printable reports

QR scanning through the browser requires camera permission and a secure context (HTTPS or localhost). The NIS/token input remains available when the camera is unavailable.

To use DroidCam or OBS, start/enable its virtual camera first, open the attendance page, click **Muat kamera**, choose the DroidCam/OBS device from the list, then click **Nyalakan kamera**. If the device was started after opening the page, click **Muat kamera** again.

## Tests

Run the feature and unit tests with `php artisan test`. Tests use an in-memory SQLite database; enable the PHP `pdo_sqlite` extension in the CLI `php.ini` if it is not already enabled.
