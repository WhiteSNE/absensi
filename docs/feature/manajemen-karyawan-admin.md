# Feature: Manajemen Karyawan (Admin)

Status: Implemented

## Tujuan
Admin mengelola data karyawan langsung dari panel admin: tambah, edit (termasuk pindah site), nonaktifkan, dan hapus.

## Halaman — `/admin/employees`
Daftar karyawan dipaginasi 10 per halaman dengan kolom: Kode, Nama, Site, Status, jumlah Absensi, dan aksi Edit/Hapus.

Form **Tambah Karyawan**:
| Field | Aturan |
| --- | --- |
| `employee_code` | required, max 30, unik di `employees` |
| `full_name` | required, max 150 |
| `site_id` | required, harus ada di `sites` |
| `is_active` | checkbox, default aktif |

## Edit — `/admin/employees/{employee}/edit`
Mengubah kode, nama, site (memindahkan penempatan), dan status aktif. Kode unik mengecualikan karyawan yang sedang diedit.

- `is_active = false` membuat karyawan tidak muncul di pencarian absensi publik, akun tertautnya
  tidak bisa login, dan clock in/out dari `/me` ditolak (HTTP 403).
- Mengubah `employee_code` juga mengubah ID yang dipakai login akun tertaut.

## Hapus
Tombol **Hapus** dengan konfirmasi (nilai kode dikirim sebagai literal JS lewat `@js`, bukan disisipkan mentah ke atribut `onsubmit`). Penghapusan **ditolak** jika karyawan sudah punya riwayat absensi, agar data absensi tidak hilang (FK `attendances.employee_id` = `cascadeOnDelete`). Cek dan hapus dijalankan dalam satu statement (`whereDoesntHave`), jadi absensi yang masuk bersamaan tidak ikut ter-cascade. Pesan menyarankan menonaktifkan karyawan.

Jika karyawan punya akun tertaut, `users.employee_id` otomatis menjadi `NULL` saat karyawan dihapus (`nullOnDelete`); akun tetap ada dan hanya melihat pesan "belum ditautkan".

## Akses
Semua route memakai middleware `admin`; non-admin mendapat HTTP 403.

## Routes
| Method | Path | Name | Akses |
| --- | --- | --- | --- |
| GET | `/admin/employees` | `admin.employees` | admin |
| POST | `/admin/employees` | `admin.employees.store` | admin |
| GET | `/admin/employees/{employee}/edit` | `admin.employees.edit` | admin |
| PUT | `/admin/employees/{employee}` | `admin.employees.update` | admin |
| DELETE | `/admin/employees/{employee}` | `admin.employees.destroy` | admin |

## Files
- `app/Http/Controllers/Admin/EmployeeController.php`
- `routes/web.php`
- `resources/views/admin/employees/index.blade.php`
- `resources/views/admin/employees/edit.blade.php`
- `resources/views/layouts/admin.blade.php` (menu Karyawan)
- `app/Models/Employee.php`
- `tests/Feature/EmployeeManagementTest.php`

## Terkait
- [Manajemen Data Karyawan & Site](manajemen-karyawan-site.md)
- [Manajemen Site (Admin)](manajemen-site.md)
- [Manajemen User (Admin)](manajemen-user-admin.md)
