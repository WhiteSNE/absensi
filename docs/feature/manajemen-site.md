# Feature: Manajemen Site (Admin)

Status: Implemented

## Tujuan
Admin mengelola data site (lokasi penempatan) beserta **kode site** langsung dari panel admin: tambah, edit, hapus.

## Halaman — `/admin/sites`
Daftar site dipaginasi 10 per halaman dengan kolom: Kode, Nama, Alamat, jumlah Karyawan, jumlah Absensi, dan aksi Edit/Hapus.

Form **Tambah Site**:
| Field | Aturan |
| --- | --- |
| `code` | required, max 20, unik di `sites` |
| `name` | required, max 100 |
| `address` | opsional, max 255 |

## Edit — `/admin/sites/{site}/edit`
Mengubah kode, nama, dan alamat. Validasi kode unik mengecualikan site yang sedang diedit.

## Hapus
Tombol **Hapus** dengan konfirmasi. Penghapusan ditolak (pesan error) jika site masih dipakai:
- `employees.site_id` → `restrictOnDelete`
- `attendances.site_id` → `restrictOnDelete`

Pengecekan dilakukan di controller sebelum `delete`, sehingga tidak muncul error database mentah.

## Akses
Semua route memakai middleware `admin`; non-admin mendapat HTTP 403.

## Routes
| Method | Path | Name | Akses |
| --- | --- | --- | --- |
| GET | `/admin/sites` | `admin.sites` | admin |
| POST | `/admin/sites` | `admin.sites.store` | admin |
| GET | `/admin/sites/{site}/edit` | `admin.sites.edit` | admin |
| PUT | `/admin/sites/{site}` | `admin.sites.update` | admin |
| DELETE | `/admin/sites/{site}` | `admin.sites.destroy` | admin |

## Catatan
Mengubah kode site tidak mengubah snapshot `attendances.site_id` (masih menunjuk site yang sama) dan tidak mengubah penempatan karyawan.

## Files
- `app/Http/Controllers/Admin/SiteController.php`
- `routes/web.php`
- `resources/views/admin/sites/index.blade.php`
- `resources/views/admin/sites/edit.blade.php`
- `resources/views/layouts/admin.blade.php` (menu Site)
- `app/Models/Site.php`
- `tests/Feature/SiteManagementTest.php`

## Terkait
- [Manajemen Data Karyawan & Site](manajemen-karyawan-site.md)
- [Pemisahan Akses User & Admin](akses-user-admin.md)
