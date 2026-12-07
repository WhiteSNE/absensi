# Feature: Absen Masuk & Absen Pulang

Status: Implemented

## Tujuan
Karyawan melakukan clock in/out; waktu dicatat otomatis dari server. Halaman utama (`/`) adalah form absensi publik tanpa perlu login.

## Alur UI (Publik — `/`)
1. Buka `/` (langsung menampilkan form absensi).
2. Ketik **nama lengkap** atau **ID karyawan** pada field `identifier`.
3. Tekan **Absen Masuk** atau **Absen Pulang**.
4. Setelah berhasil, halaman menampilkan riwayat karyawan tersebut.

Pencocokan karyawan:
- Cocokkan `employee_code` persis, atau `full_name` (case-insensitive).
- Tidak ditemukan → error "Karyawan tidak ditemukan".
- Nama ganda/ambigu → dianggap tidak ditemukan; gunakan ID karyawan.

## Endpoint Publik
| Method | Path | Name |
| --- | --- | --- |
| GET | `/` | `home` |
| POST | `/attendance/clock-in` | `attendance.public.clock-in` |
| POST | `/attendance/clock-out` | `attendance.public.clock-out` |

Field: `identifier` (required, string, max 150). Kedua endpoint POST publik dibatasi `throttle:20,1`.

## Endpoint Lain
### User tertaut (auth)
| Method | Path | Name |
| --- | --- | --- |
| GET | `/me` | `attendance.me` |
| POST | `/me/clock-in` | `attendance.me.clock-in` |
| POST | `/me/clock-out` | `attendance.me.clock-out` |

### Admin
| Method | Path | Name |
| --- | --- | --- |
| GET | `/admin/attendance` | `admin.attendance` |
| POST | `/admin/attendance/clock-in` | `attendance.clock-in` |
| POST | `/admin/attendance/clock-out` | `attendance.clock-out` |

## Logika Server
`App\Services\AttendanceService`:
- `clockIn(Employee)` — membuat baris `attendances` dengan `attendance_date` dan `clock_in_at` = `Carbon::now()` (timezone `Asia/Jakarta`).
- `clockOut(Employee)` — mengisi `clock_out_at` pada baris absensi terbuka terakhir dalam 24 jam
  terakhir, jadi shift malam yang masuk 23:50 dan pulang 00:05 tetap tercatat di baris yang sama.
- Clock in/out tidak lagi dibungkus satu transaksi untuk cek-lalu-insert; unique index + penanganan
  `UniqueConstraintViolationException` yang menjamin tidak ada data ganda. Clock out tetap memakai
  `lockForUpdate` karena baris yang dikunci memang ada.
- `site_id` disimpan sebagai snapshot dari `employee.site_id` saat absen.

## Timezone
`config/app.php` → `Asia/Jakarta`. Tanggal/waktu tidak diambil dari input klien.

## Files
- `app/Http/Controllers/AttendanceController.php`
- `app/Http/Requests/StoreAttendanceRequest.php`
- `app/Services/AttendanceService.php`
- `app/Models/Attendance.php`
- `resources/views/attendance/public.blade.php`
- `database/migrations/2026_12_07_000003_create_attendances_table.php`
- `routes/web.php`

## Terkait
- [Pemisahan Akses User & Admin](akses-user-admin.md)
- [Validasi Absensi](validasi-absensi.md)
- [Riwayat & Rekap](riwayat-rekap-absensi.md)
