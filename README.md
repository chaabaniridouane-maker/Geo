# Geo-Localization Management System

Laravel 11 + Blade + TailwindCSS application for managing geo-located sites with dashboards, charts, and Leaflet map interactions.

## Features
- Authentication (custom Blade views; compatible with Laravel Breeze if you prefer to re-run scaffolding).
- Role-based access (Admin, Moderator, Viewer).
- CRUD for locations with interactive map pin placement.
- Dashboard with Leaflet map and Chart.js statistics.
- REST API under `/api/locations` guarded by Sanctum.
- Export-ready dependencies (Laravel Excel for CSV/Excel, DOMPDF for PDF).
- Seeder generating 10 demo locations.

## Installation
1. Install PHP dependencies
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
2. Configure your `.env` database credentials (MySQL by default), then run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```
3. Install frontend dependencies and build assets:
   ```bash
   npm install
   npm run build   # or npm run dev for hot reload
   ```
4. Serve the application:
   ```bash
   php artisan serve
   ```

### Optional Breeze re-install
If you want the full Breeze scaffolding, keep `laravel/breeze` in composer and run:
```bash
php artisan breeze:install blade
npm install && npm run dev
```
