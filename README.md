# Carpool MVP (Laravel + Blade + Bootstrap 5)

This repository contains the core files for an MVP carpool application:

- Trip posting (driver)
- Trip search (passenger)
- Seat request flow
- Driver accept/reject booking requests
- My rides dashboard

## Important environment note

Creating a full Laravel app with dependencies (`composer create-project`, Breeze install, npm build) requires network access to package registries. In this environment, package download is blocked, so the framework skeleton and vendor dependencies could not be installed automatically.

## To run locally (full setup)

```bash
composer create-project laravel/laravel carpool-app
cd carpool-app
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run build
```

Then copy these project files into the new app, update `.env` DB settings, and run:

```bash
php artisan migrate
php artisan serve
```

## Files included here

- `app/Models/Trip.php`
- `app/Models/Booking.php`
- `app/Http/Controllers/TripController.php`
- `app/Http/Controllers/BookingController.php`
- `database/migrations/*trips*`
- `database/migrations/*bookings*`
- `routes/web.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/trips/*.blade.php`
- `public/css/carpool.css`
- `public/js/carpool.js`
