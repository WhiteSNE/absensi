# Feature: Login dengan ID Karyawan

Status: Implemented

## Tujuan
Karyawan masuk menggunakan **ID karyawan** (mis. `OS-2026-001`) dan password, bukan email. Admin tetap bisa memakai email.

## Form Login (Blade)
`resources/views/auth/login.blade.php`, tampilannya mengikuti halaman absensi:
- Header indigo `Absensi Karyawan Outsourcing` + tanggal.
- Kartu putih `rounded-xl shadow` di tengah, `max-w-md`.
- Field **ID Karyawan atau Email** (`type="text"`, `name="email"` — nama field mengikuti Fortify).
- Password, **Ingat saya**, link **Lupa password?**, tombol indigo penuh **Masuk**.
- Link kembali ke halaman absensi.
- Alert sukses/error memakai gaya yang sama dengan `partials/flash.blade.php`.

Tidak ada opsi login passkey di halaman ini (login biasa: ID/email + password).

Didaftarkan di `app/Providers/FortifyServiceProvider.php`:
```php
Fortify::loginView(fn () => view('auth.login'));
```

Halaman login React lama (`resources/js/pages/auth/login.tsx`) dihapus.

## Pencocokan Akun
`Fortify::authenticateUsing` di `app/Providers/FortifyServiceProvider.php`:
1. Cari user dengan `email` = input, **atau** `employee.employee_code` = input (case-insensitive).
2. Cocokkan password dengan `Hash::check`.
3. Tidak cocok → pesan kredensial salah (validasi `email`).

## Redirect Setelah Login
`app/Http/Responses/LoginResponse.php`:
| Kondisi | Tujuan |
| --- | --- |
| `is_admin` | `/admin/attendance` (`admin.attendance`) |
| `employee_id` terisi | `/me` (`attendance.me`) |
| lainnya | `/` (`home`) |

## Akun Demo
- `admin@example.com` / `password` → panel admin.
- `OS-2026-001` (atau `test@example.com`) / `password` → panel user.

## Catatan Passkey
Passkey hanya dihapus dari halaman login. Route/komponen passkey lain (mis. konfirmasi password dan pengaturan keamanan) tidak diubah.

## Files
- `resources/views/auth/login.blade.php`
- `app/Providers/FortifyServiceProvider.php`
- `app/Http/Responses/LoginResponse.php`
- `resources/js/pages/auth/login.tsx` (dihapus)
- `tests/Feature/Auth/AuthenticationTest.php`
- `tests/Feature/AttendanceTest.php`

## Terkait
- [Pemisahan Akses User & Admin](akses-user-admin.md)
