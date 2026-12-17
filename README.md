# PayWise – Laravel payroll backend

## 1. Copy files into your Laravel project (same paths)
- `database/migrations/*`  → **delete Laravel's default `create_users_table` migration** (ours replaces it)
- `database/seeders/DatabaseSeeder.php`
- `app/Models/*`, `app/Services/PayrollCalculator.php`, `app/Http/Middleware/EnsureRole.php`
- `app/Http/Controllers/*` (AuthController, PayslipPrintController, Admin/*, Employee/*)
- `routes/web.php`
- `resources/views/*`
  - `layouts/admin.blade.php`   ← was admin_blade.php
  - `layouts/employee.blade.php`← was employee_blade.php
  - `employee/partials/sidebar.blade.php`
  - `admin/*.blade.php`, `employee/*.blade.php`, `partials/flash.blade.php`, `payslips/print.blade.php`
- Keep your existing `auth/login.blade.php`, `auth/register.blade.php`, `welcome.blade.php` (no changes needed).
- `admin/sidebar` (the teal sidebar_blade.php) is not used by any layout; delete it.

## 2. Register the `role` middleware
Laravel 11/12 – `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias(['role' => \App\Http\Middleware\EnsureRole::class]);
})
```
Laravel 10 – add `'role' => \App\Http\Middleware\EnsureRole::class,` to `$middlewareAliases` in `app/Http/Kernel.php`.

## 3. Database
Set DB_* in `.env` (MySQL/SQLite/Postgres all work), make sure `SESSION_DRIVER=database`, then:
```
php artisan migrate:fresh --seed
```
Seeded admin: `admin@company.com` / `ChangeMe123!` (change it). Two demo employees use `password123`.

## Registration company codes
Prospective employees can request a company code from the registration page after entering their name and work email. HR can review requests at **Management → Company Code Requests**, generate a code, and share it with the requester. Generated codes are tied to the requesting email and can be used once. Apply the new migration to existing installations with `php artisan migrate`.

Employee profile pictures are stored on Laravel's public disk. Run `php artisan storage:link` once so uploaded pictures can be displayed.
