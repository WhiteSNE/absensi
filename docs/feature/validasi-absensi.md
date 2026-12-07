# Feature: Validasi Absensi

Status: Implemented

## Aturan Bisnis
1. **Cegah absen masuk ganda** — satu karyawan hanya boleh clock in sekali per tanggal.
2. **Cegah absen pulang sebelum masuk** — clock out ditolak jika tidak ada clock in yang masih terbuka.
3. **Cegah absen pulang ganda** — clock out ditolak jika `clock_out_at` hari ini sudah terisi.
4. **Shift malam** — clock out mencari absensi terbuka terakhir dalam 24 jam, jadi masuk 23:50 dan
   pulang 00:05 tetap tercatat di baris yang sama.

## Lokasi Penegakan
- **Service layer** (`App\Services\AttendanceService`): clock in mengecek absensi hari itu, lalu
  menangkap `UniqueConstraintViolationException` dari index unik dan mengubahnya menjadi
  `ValidationException` yang sama. Dengan begitu dua request bersamaan tetap mendapat pesan ramah,
  bukan error 500.
- **Clock out** memakai `lockForUpdate` pada baris absensi yang masih terbuka (barisnya ada, jadi lock
  benar-benar berlaku), sehingga dua request pulang bersamaan tidak saling menimpa.
- **Index unik (employee_id, attendance_date)** pada `attendances` tetap menjadi penjaga terakhir
  integritas data.

## Filter Tanggal
Input `date` divalidasi `date_format:Y-m-d` di halaman admin dan `/me`. Nilai aneh di URL
(`?date=abc`) dikembalikan sebagai error validasi, bukan error 500.

## Pesan Error
- Sudah masuk: `Karyawan sudah absen masuk hari ini.`
- Belum masuk: `Karyawan belum absen masuk hari ini.`
- Sudah pulang: `Karyawan sudah absen pulang hari ini.`

Pesan ditampilkan sebagai alert merah di layout (`$errors->all()`).

## Files
- `app/Services/AttendanceService.php`
- `app/Models/Attendance.php` (scope `onDate`)
- `app/Http/Controllers/AttendanceController.php`
- `database/migrations/2026_12_07_000003_create_attendances_table.php`
- `database/migrations/2026_12_08_000001_add_indexes_and_unique_employee_link.php`
- `resources/views/layouts/app.blade.php`
- `tests/Feature/AttendanceTest.php` (TC-03, TC-04, TC-06, shift malam, tanggal tidak valid)

## Terkait
- [Absen Masuk & Pulang](absen-masuk-pulang.md)
- [Manajemen Karyawan (Admin)](manajemen-karyawan-admin.md)
