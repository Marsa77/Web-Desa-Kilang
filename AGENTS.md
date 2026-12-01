# AGENTS.md

Village-office web app ("Desa Kilang"). Laravel 12 (PHP ^8.2) + Blade + Vite/Tailwind v4, with
`maatwebsite/excel` for resident import/export. This is a single server-rendered app, no API routes.
UI, docs, and business terms are in **Indonesian** — keep user-facing strings in Indonesian.

## Commands

- Full dev stack (server + queue + logs + vite): `composer dev`
- Frontend only: `npm run dev`; production assets: `npm run build`
- Tests: `composer test` (clears config, then `php artisan test`). Single test:
  `php artisan test --filter=ExampleTest`
- Formatting: `vendor/bin/pint` (Laravel Pint; no separate lint/typecheck step)
- First-time setup: `composer setup`

## Environment / database

- Local `.env` uses **MySQL** (`DB_CONNECTION=mysql`, db `Desa_Kilang`). `.env.example` misleadingly
  defaults to sqlite — trust the actual `.env` for local work.
- Tests run on sqlite `:memory:` (see `phpunit.xml`); no MySQL needed for `php artisan test`.
- `.env` is gitignored; never commit it. `APP_KEY` is already set locally.

## Auth & roles

- Middleware alias `role` is registered in `bootstrap/app.php` (Laravel 12 has **no**
  `app/Http/Kernel.php`). Use `->middleware('role:Admin')` / `'role:Admin,User'`.
- `RoleMiddleware` resolves the role name from the `roles` table via `role_id` on every request.
  Roles: `1 = Admin`, `2 = User`. Unauthorized users are redirected to `loginView`, not 403.
- `/` and `/login` both render login; route names differ (`login` vs `loginView`).
- Login throttled `5,1`, register `10,1`. Seeded credentials: `admin@gmail.com` / `password`.

## Conventions & gotchas

- Human-controlled admin routes are hand-written in `routes/web.php` (no resource controllers);
  add each method explicitly with its own `role:` middleware.
- PSR-4 case quirks to preserve: `app/Models/complaint.php` declares class `complaint`, and
  `app/Http/Controllers/Usercontroller.php` declares `UserController`. Renaming the files/classes
  will break on case-sensitive (Linux) filesystems unless all references are updated.
- **Inconsistent upload paths** — do not assume a disk:
  - Complaints move files to `storage/app/public/upload/...` (require
    `php artisan storage:link`).
  - Gallery moves files to `public/galeri/` (path stored as `galeri/...`, rendered via `asset(...)`).
  - News moves files to `public/news/` (served directly, no storage link).
  - Resident import temp files go to `storage/app/imports`.

## Deploy

- `HOSTING_GUIDE.md`, `SECURITY_CHECKLIST.md`, `FEATURE_CHECKLIST.md` (Indonesian) describe the
  traditional/shared-hosting path (MySQL, `storage:link`, file permissions, HTTPS, `.env` production).
  Treat executable config/scripts as source of truth over these prose docs.

## Testing notes

- Test suite is nearly empty (`tests/Feature/ExampleTest.php` only) and `RefreshDatabase` is not
  enabled. Add `use RefreshDatabase;` for DB-backed tests. No CI workflows exist.
