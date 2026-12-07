# Feature: Pemisahan Akses User & Admin

Status: Implemented

## Tujuan
Halaman utama (`/`) tetap publik untuk absensi mandiri, sementara panel user dan panel admin terpisah dengan layout masing-masing.

## Peran (Role)
Pada tabel `users`:
- `employee_id` (nullable, FK → `employees`, ON DELETE SET NULL) — menautkan akun ke karyawan.
- `is_admin` (boolean, default false) — penanda admin.

## Login
- Karyawan login memakai **ID karyawan** atau email; admin memakai email. Lihat [Login dengan ID Karyawan](login-id-password.md).
- Login ditolak jika karyawan tertaut sedang nonaktif (`is_active = false`); halaman `/me` juga menolak clock in/out dengan HTTP 403 untuk karyawan nonaktif.
- Setelah login: admin → `/admin/attendance`, user tertaut → `/me`, akun tanpa tautan → `/`.
- **Registrasi publik ditutup**; akun hanya dibuat admin lewat `/admin/users`. Lihat [Manajemen User (Admin)](manajemen-user-admin.md).

## Layout Terpisah
| Layout | Dipakai | Ciri |
| --- | --- | --- |
| `resources/views/layouts/app.blade.php` | halaman publik `/` | header indigo, tombol **Login** untuk tamu |
| `resources/views/layouts/user.blade.php` | `/me` | header biru "Portal Karyawan", tanpa menu admin |
| `resources/views/layouts/admin.blade.php` | `/admin/attendance` | header gelap + badge **Admin**, nav dropdown eksklusif (`name="admin-nav"`): Absensi (link) + Data Master (Site, Karyawan) + Pengguna (Manajemen User) |

Alert sukses/error dipakai bersama lewat `resources/views/partials/flash.blade.php`.

## Middleware
`App\Http\Middleware\EnsureUserIsAdmin` (alias `admin`) menolak non-admin dengan HTTP 403, sehingga user biasa tidak bisa membuka panel admin.

## Routes
| Method | Path | Name | Akses |
| --- | --- | --- | --- |
| GET | `/` | `home` | publik (absensi mandiri) |
| POST | `/attendance/clock-in` | `attendance.public.clock-in` | publik |
| POST | `/attendance/clock-out` | `attendance.public.clock-out` | publik |
| GET | `/me` | `attendance.me` | user tertaut (auth) |
| POST | `/me/clock-in` | `attendance.me.clock-in` | user (auth) |
| POST | `/me/clock-out` | `attendance.me.clock-out` | user (auth) |
| GET | `/admin/attendance` | `admin.attendance` | admin |
| POST | `/admin/attendance/clock-in` | `attendance.clock-in` | admin |
| POST | `/admin/attendance/clock-out` | `attendance.clock-out` | admin |
| GET | `/admin/users` | `admin.users` | admin |
| POST | `/admin/users` | `admin.users.store` | admin |
| GET | `/admin/users/{user}/edit` | `admin.users.edit` | admin |
| PUT | `/admin/users/{user}` | `admin.users.update` | admin |
| GET | `/admin/sites` | `admin.sites` | admin |
| POST | `/admin/sites` | `admin.sites.store` | admin |
| GET | `/admin/sites/{site}/edit` | `admin.sites.edit` | admin |
| PUT | `/admin/sites/{site}` | `admin.sites.update` | admin |
| DELETE | `/admin/sites/{site}` | `admin.sites.destroy` | admin |
| GET | `/admin/employees` | `admin.employees` | admin |
| POST | `/admin/employees` | `admin.employees.store` | admin |
| GET | `/admin/employees/{employee}/edit` | `admin.employees.edit` | admin |
| PUT | `/admin/employees/{employee}` | `admin.employees.update` | admin |
| DELETE | `/admin/employees/{employee}` | `admin.employees.destroy` | admin |

User hanya melihat riwayat miliknya (`where employee_id = user.employee_id`); admin melihat semua karyawan dengan filter tanggal/site.

## Tampilan
- **Publik** — `resources/views/attendance/public.blade.php`.
- **User** — `resources/views/attendance/me.blade.php` (extends `layouts.user`).
- **Admin** — `resources/views/attendance/index.blade.php` (extends `layouts.admin`).

## Akun Demo (Seeder)
- `admin@example.com` — admin.
- `test@example.com` / `OS-2026-001` — user tertaut ke karyawan `OS-2026-001`.
- Password: `password`.

## Batasan
Belum ada UI admin untuk menautkan akun ke karyawan; saat ini via seeder/DB.

## Files
- `database/migrations/2026_12_07_000004_add_attendance_fields_to_users_table.php`
- `app/Providers/FortifyServiceProvider.php`
- `app/Http/Responses/LoginResponse.php`
- `app/Http/Middleware/EnsureUserIsAdmin.php`
- `bootstrap/app.php`
- `app/Models/User.php`, `app/Models/Employee.php`
- `app/Http/Controllers/AttendanceController.php`
- `config/fortify.php`
- `routes/web.php`
- `resources/views/auth/login.blade.php`
- `resources/views/layouts/app.blade.php`, `layouts/user.blade.php`, `layouts/admin.blade.php`
- `resources/views/partials/flash.blade.php`
- `resources/views/admin/users/index.blade.php`
- `resources/views/admin/users/edit.blade.php`
- `resources/views/admin/sites/index.blade.php`
- `resources/views/admin/sites/edit.blade.php`
- `resources/views/admin/employees/index.blade.php`
- `resources/views/admin/employees/edit.blade.php`
- `resources/views/attendance/public.blade.php`, `me.blade.php`, `index.blade.php`
- `database/seeders/DatabaseSeeder.php`
- `tests/Feature/AttendanceTest.php`, `tests/Feature/UserManagementTest.php`

## Terkait
- [Login dengan ID Karyawan](login-id-password.md)
- [Absen Masuk & Pulang](absen-masuk-pulang.md)
- [Riwayat & Rekap](riwayat-rekap-absensi.md)
