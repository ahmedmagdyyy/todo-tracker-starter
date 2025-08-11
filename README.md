# Software Dept To‑Do Tracker (Laravel 11 + Inertia React)

A role-based project & task tracker with timelines and exports.

## Quick Start
1) Create a new Laravel 11 project (or use this as the `app/`, `database/`, `resources/`, `routes/` overlay):
```bash
composer create-project laravel/laravel todo-tracker
cd todo-tracker
```

2) Copy **contents** of this zip into your Laravel project root (overwrite when asked).

3) Install deps:
```bash
composer require spatie/laravel-permission maatwebsite/excel barryvdh/laravel-dompdf
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider" --tag="config"
php artisan migrate
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=AdminUserSeeder
```

4) Frontend:
```bash
php artisan breeze:install react
npm install
npm run dev   # or: npm run build
```

5) Login with `admin@example.com` / `ChangeMe!123` and start adding team members and projects.

## Optional: Import DB dump (instead of running seeders)
`database/sql/seed_dump.sql` contains a ready MySQL schema + seed (admin user, roles/permissions). Use it on a fresh database.
