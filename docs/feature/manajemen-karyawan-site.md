# Feature: Manajemen Data Karyawan & Site

Status: Implemented

## Tujuan
Menyimpan data karyawan *outsourcing* beserta lokasi penempatan (`site`) sebagai dasar absensi dan rekap.

## Data Model
- `sites`: `id`, `code` (unique, max 20), `name` (max 100), `address` (nullable), timestamps.
- `employees`: `id`, `employee_code` (unique, max 30), `full_name` (max 150), `site_id` (FK → `sites`, ON DELETE RESTRICT), `is_active` (default true), timestamps.

## Relasi
- `Site` hasMany `Employee`, hasMany `Attendance`.
- `Employee` belongsTo `Site`, hasMany `Attendance`, hasOne `User`.
- `User` belongsTo `Employee` (opsional, untuk login karyawan).

## Data Awal (Seeder)
`DatabaseSeeder` membuat 2 site dan 5 karyawan:
- `SITE-JKT-01` — Site Jakarta - Gedung A (3 karyawan)
- `SITE-SBY-02` — Site Surabaya - Gudang B (2 karyawan)

Karyawan: `OS-2026-001`..`OS-2026-005`.

## Files
- `database/migrations/2026_12_07_000001_create_sites_table.php`
- `database/migrations/2026_12_07_000002_create_employees_table.php`
- `app/Models/Site.php`
- `app/Models/Employee.php`
- `database/seeders/DatabaseSeeder.php`

## Terkait
- [Absen Masuk & Pulang](absen-masuk-pulang.md)
- [Manajemen Site (Admin)](manajemen-site.md)
- [Manajemen Karyawan (Admin)](manajemen-karyawan-admin.md)
