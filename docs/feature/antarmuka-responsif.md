# Feature: Antarmuka Responsif

Status: Implemented

## Tujuan
Halaman absensi nyaman dipakai di desktop maupun ponsel (mobile-first).

## Implementasi
- Layout publik `resources/views/layouts/app.blade.php`: header + container `max-w-6xl`, padding responsif.
- Layout panel `resources/views/layouts/user.blade.php` (user) dan `layouts/admin.blade.php` (admin) dengan header masing-masing; alert lewat `partials/flash.blade.php`.
- Form absen: dropdown besar (`py-3`) dan dua tombol aksi penuh:
  - **Absen Masuk** (hijau) dan **Absen Pulang** (oranye), masing-masing `py-4`, susun `grid-cols-1` di mobile / `sm:grid-cols-2` di layar lebar.
- Filter: tersusun vertikal di mobile, horizontal (`sm:flex-row`) di desktop.
- Tabel riwayat dibungkus `overflow-x-auto` agar tetap terbaca di layar sempit.
- Header menampilkan tombol **Login** di kanan atas untuk tamu (tombol besar, mudah diketuk).
- Styling via Tailwind CSS (`resources/css/app.css`, di-build dengan Vite).

## Files
- `resources/views/layouts/app.blade.php`
- `resources/views/attendance/index.blade.php`
- `resources/css/app.css`

## Terkait
- [Riwayat & Rekap](riwayat-rekap-absensi.md)
