# Clinic Appointment Directory

A Laravel web application for browsing clinics and doctors and booking appointments.
Group 5, Web Applications Development II (902452), Phase 2.

## Requirements

- PHP 8.4.1 or newer, with the SQLite extension (`pdo_sqlite`)
- Composer 2
- Node.js 20.19+ or 22.12+, with npm

Check the installed versions:

```bash
php -v
composer -V
node -v
npm -v
```

## Installation

Run these commands inside the project folder, in this order.

1. Install the PHP packages (creates `vendor/`):

   ```bash
   composer install
   ```

2. Install the front-end packages (creates `node_modules/`):

   ```bash
   npm install
   ```

3. Create the `.env` file and the application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   In Windows Command Prompt, use `copy .env.example .env` instead of `cp`.

4. Create the database tables and sample data. If Laravel asks to create the
   SQLite database file, answer `yes`:

   ```bash
   php artisan migrate --seed
   ```

   To delete all data and start again, run `php artisan migrate:fresh --seed`.

5. Build the CSS and JavaScript:

   ```bash
   npm run build
   ```

6. Start the application and open <http://localhost:8000>:

   ```bash
   php artisan serve
   ```

   With Laravel Herd, open <http://clinic-directory.test> instead.

## Front-end assets (Vite)

| Command | Use |
| --- | --- |
| `npm run dev` | During development. Changes appear in the browser immediately. Keep it running next to `php artisan serve`. |
| `npm run build` | Final version. Writes the CSS and JavaScript files to `public/build/`. |

- `vite.config.js` lists the source files: `resources/css/app.css` and `resources/js/app.js`.
- `resources/views/layouts/app.blade.php` loads them with `@vite` for every page.
- Tailwind CSS, the Font Awesome icons and the Plus Jakarta Sans font are npm packages, so the pages do not load them from a CDN.

A new page uses the shared layout like this:

```blade
@extends('layouts.app')

@section('title', 'Page title')

@section('content')
    Page content
@endsection
```

If the page shows "Vite manifest not found", run `npm run build`.

## Submission

Do not upload `vendor/`, `node_modules/` or `.env`. Upload `.env.example` only.
