# Absensi Karyawan

Aplikasi pencatatan kehadiran (absen masuk / absen pulang) karyawan per site penempatan.
Dibangun dengan Laravel 13, PostgreSQL, Blade + Tailwind CSS.

- **Publik (`/`)** — karyawan mengetik nama lengkap atau ID karyawan, lalu absen masuk/pulang.
- **User (`/me`)** — akun yang tertaut ke karyawan bisa absen dan melihat riwayatnya sendiri.
- **Admin (`/admin/*`)** — riwayat semua karyawan, kelola site, karyawan, dan akun.

Aturan penting: waktu absen diambil dari jam server (`Asia/Jakarta`), tidak bisa absen masuk dua kali
sehari, tidak bisa absen pulang sebelum masuk, dan shift malam yang melewati tengah malam tetap bisa
absen pulang.

## Kebutuhan

- PHP 8.3+ (`pdo_pgsql`, `pdo_sqlite` untuk test)
- Composer
- Node.js 20+ dan npm
- PostgreSQL 16+

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate

# Buat database lalu sesuaikan kredensial di .env
createdb absensi

php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Seeder membuat 2 site, 5 karyawan, dan dua akun demo (password: `password`):

| Akun | Peran | Tertaut ke |
| --- | --- | --- |
| `admin@example.com` | admin | — |
| `test@example.com` / ID `OS-2026-001` | user | Budi Santoso |

Login memakai **ID karyawan** atau email. Registrasi publik ditutup; akun dibuat admin lewat
`/admin/users`.

### Email (reset password)

Halaman login punya tautan **Lupa password?**. Isi konfigurasi `MAIL_*` di `.env` (SMTP) supaya
tautan reset benar-benar terkirim. Dengan `MAIL_MAILER=log`, tautan hanya ditulis ke
`storage/logs/laravel.log`.

## Perintah

```bash
php artisan test                        # PHPUnit (SQLite in-memory)
./vendor/bin/pint                       # format PHP
./vendor/bin/pint --test                # cek format
./vendor/bin/phpstan analyse --memory-limit=1G
npm run build                           # asset Vite
php artisan migrate:fresh --seed        # reset data + data demo
```

`composer test` menjalankan Pint, PHPStan, dan PHPUnit sekaligus.

## Struktur singkat

```
app/Http/Controllers/AttendanceController.php   # publik, /me, admin absensi
app/Http/Controllers/Admin/*                    # site, karyawan, user
app/Services/AttendanceService.php              # aturan clock in/out
app/Models/{Site,Employee,Attendance,User}.php
resources/views/                                # Blade (publik, user, admin)
docs/feature/                                   # dokumentasi per fitur
docs/changelogs/                                # index + satu file per tanggal (YYYY-MM-DD.md)
```

## Dokumentasi

- Spesifikasi: [`docs/dokumentasi_agent_absensi_os.md`](docs/dokumentasi_agent_absensi_os.md)
- Fitur: [`docs/feature/`](docs/feature)
- Perubahan: [`docs/changelogs/`](docs/changelogs) (index `CHANGELOG.md`, entri per tanggal `YYYY-MM-DD.md`)
