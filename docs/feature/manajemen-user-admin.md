# Feature: Manajemen User (Admin)

Status: Implemented

## Tujuan
Registrasi publik ditutup. Akun pengguna hanya dibuat oleh admin dari panel admin.

## Registrasi Dinonaktifkan
- `config/fortify.php` tidak lagi memuat `Features::registration()`.
- Route `GET/POST /register` tidak ada (HTTP 404) dan halaman React `auth/register.tsx` dihapus.
- Link "Sign up" di halaman login dan welcome dihapus.

## Panel Admin — `/admin/users`
Dapat diakses hanya oleh admin (`admin` middleware); non-admin mendapat HTTP 403.

Form **Tambah Akun Pengguna**:
| Field | Aturan |
| --- | --- |
| `name` | required, max 255 |
| `email` | required, email valid, unik di `users` |
| `password` | required, min 8, harus sama dengan `password_confirmation` |
| `employee_id` | opsional, harus ada di `employees`, unik di `users` (satu akun per karyawan) |
| `is_admin` | opsional, boolean |

Akun yang dibuat langsung ditandai terverifikasi (`email_verified_at = now()`). Password di-hash otomatis oleh cast `hashed` di model `User`.

Karyawan yang sudah punya akun tampil nonaktif di dropdown.

## Login Akun Baru
- Akun karyawan login memakai **ID karyawan** (`employee_code`) atau email + password.
- Akun admin tanpa `employee_id` login memakai email.

## Daftar Akun
Tabel di halaman yang sama menampilkan: Nama, Email, Peran (Admin/User), Karyawan tertaut, Tanggal terdaftar, dan aksi **Edit**. Daftar dipaginasi 10 akun per halaman.

## Edit Akun — `/admin/users/{user}/edit`
Admin dapat mengubah:
- Nama dan email (email unik, akun sendiri dikecualikan).
- Password baru (opsional; kosongkan jika tidak diubah).
- Tautan karyawan (unik; karyawan milik akun lain tidak bisa dipilih).
- Status admin. Admin tidak bisa mencabut status admin akunnya sendiri agar tidak terkunci dari panel.

## Pagination
Semua tabel memakai 10 baris per halaman dan mempertahankan query filter (`withQueryString`).

## Routes
| Method | Path | Name | Akses |
| --- | --- | --- | --- |
| GET | `/admin/users` | `admin.users` | admin |
| POST | `/admin/users` | `admin.users.store` | admin |
| GET | `/admin/users/{user}/edit` | `admin.users.edit` | admin |
| PUT | `/admin/users/{user}` | `admin.users.update` | admin |

## Files
- `config/fortify.php`
- `app/Http/Controllers/Admin/UserController.php`
- `app/Models/User.php` (`email_verified_at` fillable)
- `routes/web.php`
- `resources/views/admin/users/index.blade.php`
- `resources/views/admin/users/edit.blade.php`
- `resources/views/layouts/admin.blade.php` (menu Manajemen User)
- `resources/views/auth/login.blade.php`, `resources/js/pages/welcome.tsx`
- `tests/Feature/UserManagementTest.php`
- `tests/Feature/Auth/RegistrationTest.php`

## Terkait
- [Pemisahan Akses User & Admin](akses-user-admin.md)
- [Login dengan ID Karyawan](login-id-password.md)
