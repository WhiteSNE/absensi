# Changelog

All notable changes to this project are documented here. Newest first.
Every change must add an entry (see `AGENTS.md`).

## 2026-12-08

### Fixed — Audit findings (night shift, race conditions, inactive access, XSS)
- **Night shift:** `clockOut()` now closes the newest still-open attendance within the last 24 hours instead of only today's row, so 23:50 → 00:05 stays on one row.
- **Duplicate clock-in race:** `Attendance::create()` catches `UniqueConstraintViolationException` and rethrows the same friendly `ValidationException` instead of a 500.
- **Inactive employee:** login by employee code and `/me` clock in/out now reject employees with `is_active = false` (HTTP 403 for `/me`).
- **Invalid date filter:** `AttendanceController@index`/`me` validate `date` as `date_format:Y-m-d`; `?date=abc` returns a validation error, not a 500.
- **Stored XSS in delete confirmation:** site/employee codes are passed through `@js()` instead of raw Blade interpolation inside `onsubmit`.
- **Employee delete race:** destroy uses one `whereDoesntHave('attendances')->delete()` statement so concurrent attendance cannot be cascade-deleted.
- **Public POST throttle:** `attendance.public.clock-in|clock-out` limited to 20 requests/minute per IP.
- New migration `2026_12_08_000001_add_indexes_and_unique_employee_link.php`: unique `users.employee_id`, index `attendances.attendance_date`, functional index `lower(employees.full_name)`.
- Query builders now use the `Attendance::onDate()` scope (range on the `date` column) instead of `whereDate`, keeping the date index usable.
- Removed unused registration action (`CreateNewUser`) and `Fortify::registerView`; deleted `pages/welcome.tsx`, `tests/Unit/ExampleTest.php`; renamed `ExampleTest` → `PublicAttendancePageTest`.
- PHPStan passes (relation generics, `rules()` array types, `--memory-limit=1G`); Pint clean.
- Tests added: night shift clock-out, inactive login/clock-in, invalid date filter, DB-level unique employee link. Suite: 87 passing.
- Files: `app/Services/AttendanceService.php`, `app/Models/Attendance.php`, `app/Http/Controllers/AttendanceController.php`, `app/Http/Controllers/Admin/EmployeeController.php`, `app/Providers/FortifyServiceProvider.php`, `app/Http/Requests/StoreAttendanceRequest.php`, `app/Models/{User,Employee,Site}.php`, `app/Actions/Fortify/CreateNewUser.php` (deleted), `resources/views/admin/{sites,employees}/index.blade.php`, `resources/js/app.tsx`, `resources/js/pages/welcome.tsx` (deleted), `routes/web.php`, `bootstrap/app.php`, `database/migrations/2026_12_08_000001_*`, `composer.json`, `tests/Feature/AttendanceTest.php`, `tests/Feature/UserManagementTest.php`, `tests/Feature/PublicAttendancePageTest.php`, `tests/Unit/ExampleTest.php` (deleted), docs.

### Added — README, CI workflow, GitHub-ready repo
- `README.md`: setup (PostgreSQL), demo accounts, commands, password-reset mail note, project structure.
- `.github/workflows/ci.yml`: one job with PHP 8.4 + Node 22 — Pint, PHPStan, PHPUnit (SQLite), then Vite build (Wayfinder needs `vendor/`). Removed the starter-kit `tests.yml` that duplicated it.
- `phpunit.xml`: dropped the empty `Unit` testsuite (only `Feature` remains).
- `.env.example` aligned with the docs: `pgsql` connection, `APP_NAME=Absensi`, Indonesian locale, mail-from note.
- `.gitignore` ignores `database/*.sqlite`.
- Files: `README.md`, `.github/workflows/ci.yml`, `phpunit.xml`, `.env.example`, `.gitignore`.

### Changed — Login form order: forgot-password above remember-me
- "Lupa password?" moved out of the password label row to its own right-aligned row directly below the password field, above **Ingat saya**.
- Files: `resources/views/auth/login.blade.php`, docs.

### Changed — App title renamed to "Absensi Karyawan"
- Removed the "Outsourcing" suffix from all UI titles: login page (`<title>` + heading), public layout heading, user layout header subtitle, and `<title>` defaults (`absensi karyawan OS` → `Absensi Karyawan`).
- Files: `resources/views/auth/login.blade.php`, `resources/views/layouts/app.blade.php`, `resources/views/layouts/user.blade.php`, `resources/views/attendance/index.blade.php`, `resources/views/attendance/public.blade.php`, docs.

### Changed — Admin nav regrouped into dropdown menus
- Admin links moved out of the header row into their own nav bar under the header, grouped as **Absensi** (direct link) + dropdown **Data Master** (Site, Karyawan) + dropdown **Pengguna** (Manajemen User).
- Dropdowns use native `<details>/<summary>` (no JS); the group summary is highlighted when the current page belongs to it (`admin.sites*`, `admin.employees*`, `admin.users*`).
- Dropdowns share `name="admin-nav"` (HTML exclusive accordion), so opening one closes the other.
- Adding a link only needs one entry in the `$menus` array in the layout, so the bar never gets wider.
- New links in the same group also close the dropdown automatically on navigation.
- Test: `test_admin_nav_uses_dropdown_menus` (84 passing).
- Files: `resources/views/layouts/admin.blade.php`, `tests/Feature/AttendanceTest.php`, docs.

### Added — Admin employee management (CRUD)
- New admin page `/admin/employees`: list employees (paginated, with attendance count), add employee, edit code/name/site/active status, delete.
- Moving an employee to another site is done in the edit form; inactive employees disappear from the public identifier lookup.
- Delete blocked with a friendly error when the employee has attendance history (avoids cascade data loss); deactivate instead.
- Routes: `admin.employees`, `admin.employees.store`, `admin.employees.edit`, `admin.employees.update`, `admin.employees.destroy`; non-admin 403.
- Admin nav gains **Karyawan**.
- Tests: `EmployeeManagementTest` (80 passing).
- Files: `app/Http/Controllers/Admin/EmployeeController.php`, `routes/web.php`, `resources/views/admin/employees/index.blade.php`, `resources/views/admin/employees/edit.blade.php`, `resources/views/layouts/admin.blade.php`, `tests/Feature/EmployeeManagementTest.php`, docs.

### Added — Admin site management (CRUD)
- New admin page `/admin/sites`: list sites (paginated, with employee/attendance counts), add site, edit site code/name/address, delete site.
- Delete blocked with a friendly error when the site is still used by employees or attendance records (FK `restrictOnDelete`).
- Routes: `admin.sites`, `admin.sites.store`, `admin.sites.edit`, `admin.sites.update`, `admin.sites.destroy`; non-admin 403.
- Admin nav gains **Site**.
- Tests: `SiteManagementTest` (74 passing).
- Files: `app/Http/Controllers/Admin/SiteController.php`, `routes/web.php`, `resources/views/admin/sites/index.blade.php`, `resources/views/admin/sites/edit.blade.php`, `resources/views/layouts/admin.blade.php`, `tests/Feature/SiteManagementTest.php`, docs.

### Added — Admin edit users + pagination on all tables
- User list gains **Edit** action: `GET /admin/users/{user}/edit` (`admin.users.edit`) and `PUT /admin/users/{user}` (`admin.users.update`).
- Edit name, email, optional new password, employee link, and admin flag. Unique email/employee ignore the current account; admin cannot demote themselves.
- Pagination (10 rows/page, query string preserved) on admin attendance history, admin user list, user `/me` history, and public history.
- Removed **Halaman Publik** link from the admin nav.
- Tests: 68 passing.
- Files: `app/Http/Controllers/Admin/UserController.php`, `app/Http/Controllers/AttendanceController.php`, `routes/web.php`, `resources/views/admin/users/index.blade.php`, `resources/views/admin/users/edit.blade.php`, `resources/views/attendance/index.blade.php`, `resources/views/attendance/me.blade.php`, `resources/views/attendance/public.blade.php`, `resources/views/layouts/admin.blade.php`, `tests/Feature/UserManagementTest.php`, `tests/Feature/AttendanceTest.php`, docs.

### Changed — Blade login styled like attendance, passkey removed from login
- `/login` now renders `resources/views/auth/login.blade.php` (registered via `Fortify::loginView`) instead of the Inertia React page, reusing the attendance look: indigo header, white card, indigo **Masuk** button.
- Login form is plain ID/email + password + remember + forgot-password link; no passkey option.
- Deleted `resources/js/pages/auth/login.tsx`; passkey components for other pages untouched.
- Tests assert login page content (62 passing).
- Files: `resources/views/auth/login.blade.php`, `app/Providers/FortifyServiceProvider.php`, `resources/js/pages/auth/login.tsx` (deleted), `tests/Feature/Auth/AuthenticationTest.php`, docs.

## 2026-12-07

### Added — Admin-managed users + registration disabled
- Removed `Features::registration()`; `/register` routes gone (404) and `auth/register.tsx` deleted; login/welcome sign-up links removed.
- New admin panel page `/admin/users` (`admin.users`), restricted to admins: create account with name, email, password, optional employee link, optional admin flag; lists all accounts.
- Validation: unique email, min 8 password + confirmation, one account per employee (`unique:users,employee_id`), employees already linked disabled in dropdown. Created accounts marked verified.
- `User` fillable adds `email_verified_at`; admin header gains **Manajemen User** link.
- Tests: registration-disabled test + `UserManagementTest` (62 passing).
- Files: `config/fortify.php`, `app/Http/Controllers/Admin/UserController.php`, `app/Models/User.php`, `routes/web.php`, `resources/views/admin/users/index.blade.php`, `resources/views/layouts/admin.blade.php`, `resources/js/pages/auth/login.tsx`, `resources/js/pages/welcome.tsx`, `resources/js/pages/auth/register.tsx` (deleted), `tests/Feature/UserManagementTest.php`, `tests/Feature/Auth/RegistrationTest.php`, docs.

### Changed — Login by employee ID + separate user/admin layouts
- Login form (`resources/js/pages/auth/login.tsx`) relabeled **ID Karyawan atau Email**, input `type="text"`.
- `Fortify::authenticateUsing` resolves user by email or `employee.employee_code` (case-insensitive) + password.
- New `App\Http\Responses\LoginResponse`: admin → `/admin/attendance`, linked user → `/me`, other → `/`.
- Split panel layouts: `layouts/user.blade.php` (`/me`) and `layouts/admin.blade.php` (`/admin/attendance`); shared flash partial `partials/flash.blade.php`.
- Tests added for login via employee code and admin redirect (58 tests passing).
- Files: `app/Providers/FortifyServiceProvider.php`, `app/Http/Responses/LoginResponse.php`, `resources/js/pages/auth/login.tsx`, `resources/views/layouts/user.blade.php`, `resources/views/layouts/admin.blade.php`, `resources/views/partials/flash.blade.php`, `resources/views/attendance/me.blade.php`, `resources/views/attendance/index.blade.php`, `tests/Feature/AttendanceTest.php`, docs.

### Changed — Public attendance on index with name/ID input
- `/` now renders the public attendance view directly (no redirect); adds a **Login** button top-right for guests.
- Public check-in/out by typing full name or employee ID (`identifier`); resolves `employee_code` exact or `full_name` case-insensitive.
- After success, page shows that employee's history (`/?identifier=<code>`).
- Logged-in users redirected to `/` after login (`config/fortify.php` home); admins get a **Dashboard Admin** link in the header.
- Auth tests updated for the new post-login destination.
- Files: `app/Http/Controllers/AttendanceController.php`, `routes/web.php`, `resources/views/attendance/public.blade.php`, `resources/views/layouts/app.blade.php`, `config/fortify.php`, `tests/Feature/AttendanceTest.php`, `tests/Feature/ExampleTest.php`, `tests/Feature/Auth/*`.

### Added — Separate user & admin views (auth roles)
- Added `users.employee_id` (nullable FK) and `users.is_admin` boolean via migration.
- Added `EnsureUserIsAdmin` middleware (alias `admin`).
- User page `/me` (own clock in/out + own history); admin page `/admin/attendance` (all employees, filter).
- Root `/` redirects: guest → login, user → `/me`, admin → `/admin/attendance`.
- Layout shows logged-in user and logout; seeder creates `admin@example.com` (admin) and links `test@example.com` to `OS-2026-001`.
- Tests updated/added (10 attendance tests; full suite 52 passing).
- Files: `database/migrations/2026_12_07_000004_add_attendance_fields_to_users_table.php`, `app/Http/Middleware/EnsureUserIsAdmin.php`, `bootstrap/app.php`, `app/Models/User.php`, `app/Models/Employee.php`, `app/Http/Controllers/AttendanceController.php`, `routes/web.php`, `resources/views/attendance/me.blade.php`, `resources/views/attendance/index.blade.php`, `resources/views/layouts/app.blade.php`, `database/seeders/DatabaseSeeder.php`, `tests/Feature/AttendanceTest.php`, `tests/Feature/ExampleTest.php`.

### Docs — Feature documentation split
- Moved `docs/CHANGELOG.md` → `docs/changelogs/CHANGELOG.md`.
- Added one document per feature under `docs/feature/`: `manajemen-karyawan-site.md`, `absen-masuk-pulang.md`, `validasi-absensi.md`, `riwayat-rekap-absensi.md`, `antarmuka-responsif.md`.
- Updated `AGENTS.md` (feature-doc rule, new changelog path) and `opencode.json` instruction path.
- Files: `docs/changelogs/CHANGELOG.md`, `docs/feature/*`, `AGENTS.md`, `opencode.json`.

### Added — Attendance app (Laravel 13 + PostgreSQL + Blade)
- `sites`, `employees`, `attendances` migrations (unique `employee_id` + `attendance_date`, FK RESTRICT/CASCADE).
- Models `Site`, `Employee`, `Attendance`.
- `AttendanceService` with transactional clock in/out and duplicate/order validation.
- `AttendanceController`, `StoreAttendanceRequest`, routes `/`, `/attendance/clock-in`, `/attendance/clock-out`.
- Blade views `layouts/app.blade.php` and `attendance/index.blade.php` (responsive, filter by date/site).
- Seeder: 2 sites + 5 employees.
- Feature tests `tests/Feature/AttendanceTest.php` (TC-02..TC-07).
- Files: `app/Models/*`, `app/Services/AttendanceService.php`, `app/Http/Controllers/AttendanceController.php`, `app/Http/Requests/StoreAttendanceRequest.php`, `database/migrations/2026_12_07_*`, `database/seeders/DatabaseSeeder.php`, `resources/views/layouts/app.blade.php`, `resources/views/attendance/index.blade.php`, `routes/web.php`, `tests/Feature/AttendanceTest.php`.

### Changed
- `config/app.php` timezone → `Asia/Jakarta`.
- `.env` DB connection fixed to `pgsql` / username `postgres`; enabled `pdo_pgsql`, `pdo_sqlite`, `sqlite3` PHP extensions.
- `routes/web.php` root route named `home` (Wayfinder/React build dependency).
- Agent models in `.opencode/agents/` reassigned (architect deepseek, coder flint-40b, explorer big-pickle, tester hy4-flash).

### Docs
- Added `AGENTS.md` (documentation rule) and this changelog.
