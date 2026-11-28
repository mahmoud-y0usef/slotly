# Slotly

Online booking for a small barber shop. Customers pick a service, a day and a free time. The shop sees the day's bookings in a PIN-protected admin page and can cancel them, which frees the slot.

This is a Laravel app with a database, so it does not run on GitHub Pages. Run it locally (steps below), or deploy it to any PHP host.

## Screenshots

| Booking page | Confirmation |
|---|---|
| ![Booking](screenshots/desktop-booking.png) | ![Confirmation](screenshots/desktop-confirmation.png) |

| Shop admin | Phone |
|---|---|
| ![Admin](screenshots/desktop-admin.png) | ![Phone](screenshots/mobile-booking.png) |

## How booking works

- Open 10:00 to 20:00, closed Fridays, a start time every 30 minutes.
- Each service has its own length. A 60 minute service cannot start where it would overlap a later booking or run past closing.
- Past times are hidden. Cancelled bookings free their slot.
- The server re-checks the slot when the form is submitted, so two people cannot take the same time.

The rules live in `app/Services/Scheduler.php`. Change the opening hours or closed day there.

## Stack

PHP 8.4, Laravel 13, SQLite, Blade templates with plain CSS (no front-end build step). PHPUnit feature tests.

## Run it

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000. The shop admin is at `/admin` and the PIN is `ADMIN_PIN` in `.env` (default `1234`, change it).

## Tests

```bash
php artisan test      # 13 tests
```

## Structure

- `app/Services/Scheduler.php`: free-slot and booking rules
- `app/Http/Controllers/`: booking pages and admin
- `database/seeders/DatabaseSeeder.php`: the four example services
- `resources/views/`: Blade pages
- `tests/Feature/BookingTest.php`: tests
