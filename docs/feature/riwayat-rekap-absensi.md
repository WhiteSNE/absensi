# Feature: Riwayat & Rekap Absensi

Status: Implemented

## Tujuan
Menampilkan riwayat absensi dan memfilter berdasarkan tanggal/site. Admin melihat seluruh karyawan; user hanya melihat miliknya sendiri.

## Admin — `/admin/attendance`
Kolom tabel: Nama Karyawan, ID Karyawan, Site, Tanggal, Jam Masuk, Jam Pulang.
Filter:
- `date` — default hari ini (`Carbon::now()`), format `Y-m-d`; nilai lain dikembalikan sebagai error validasi (bukan 500).
- `site_id` — opsional, `Semua Site` bila kosong.

Query di `AttendanceController@index`:
- scope `onDate($date)` (`attendance_date >= tanggal`, `< tanggal + 1`) agar index tanggal tetap terpakai
- `when($siteId, ... where('site_id', $siteId))`
- eager load `employee`, `site`; urut `clock_in_at` desc.

## User — `/me`
Kolom tabel: Tanggal, Site, Jam Masuk, Jam Pulang (hanya data milik akun).
Filter:
- `date` — opsional; tanpa filter menampilkan seluruh riwayat.

Query di `AttendanceController@me`: `where('employee_id', $user->employee_id)` + filter tanggal opsional.

## Publik — `/`
Saat `identifier` (nama/ID) diisi dan cocok, halaman menampilkan riwayat karyawan tersebut.
Kolom tabel: Tanggal, Site, Jam Masuk, Jam Pulang.
Query di `AttendanceController@publicIndex`: `where('employee_id', $employee->id)` urut `clock_in_at` desc.

## Format Tampilan
- Tanggal: `d/m/Y`
- Jam: `H:i`
- Jika belum clock out: **Belum Pulang**.
- Pagination: 10 baris per halaman (`paginate(10)->withQueryString()`), filter/identifier tetap terbawa.

## Files
- `app/Http/Controllers/AttendanceController.php`
- `resources/views/attendance/index.blade.php` (admin)
- `resources/views/attendance/me.blade.php` (user)
- `app/Models/Attendance.php`
- `tests/Feature/AttendanceTest.php`

## Terkait
- [Pemisahan Akses User & Admin](akses-user-admin.md)
- [Antarmuka Responsif](antarmuka-responsif.md)
