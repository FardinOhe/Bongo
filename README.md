# Bongo Overseas — Website

Laravel 12 backend + React 18 / TypeScript / Tailwind CSS frontend (built with Vite).

## Run locally

PHP 8.3, Composer and Node.js are installed (portable) in `C:\Users\af388\.wws-tools` and added to your user PATH.
Open a **new** terminal in this folder, then:

```powershell
php artisan serve
```

Open http://127.0.0.1:8000

While editing the frontend, run Vite with hot reload in a second terminal:

```powershell
npm run dev
```

After frontend changes, build for production:

```powershell
npm run build
```

## Content you can edit

| What | Where |
|---|---|
| Company name, phone, WhatsApp, email, address | `resources/js/config.ts` |
| Social links, intro video (still empty — marked `REPLACE`) | `resources/js/config.ts` |
| Countries, job sectors per country, key facts, services | **phpMyAdmin** → database `bongo_overseas` (see below) |
| Default content for a brand-new database | `database/seeders/*.php` |
| Moldova job sectors | phpMyAdmin → `country_job_sector` (or `CountrySeeder.php`) |
| Logo | `public/images/bongo-overseas-logo.png` (+ `-256.png`, `public/favicon.png`) |
| Site URL | `.env` → `APP_URL` |

## Where things are

- `resources/js/` – React app (`App.tsx`, `components/`, `data.ts`)
- `resources/css/app.css` – Tailwind + custom styles and animations; brand colours in `tailwind.config.js`
- `resources/views/app.blade.php` – HTML shell, SEO, Open Graph and business structured data
- `routes/web.php` – `/` page and `POST /enquiries` (rate-limited 5/min)
- `app/Http/Controllers/EnquiryController.php` – server-side validation, saves enquiries
- `app/Models/Enquiry.php`, `database/migrations/` – enquiries table (incl. preferred job)

## Database (MySQL + phpMyAdmin)

Local setup uses **XAMPP** (`C:\xampp`): MySQL on port 3306, phpMyAdmin at http://localhost/phpmyadmin.

1. Open **XAMPP Control Panel** → click **Start** for **Apache** and **MySQL**.
2. Database settings in `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bongo_overseas
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Create the tables **and** the content in one step:
   ```powershell
   php artisan migrate
   ```
   The seeders run automatically afterwards (set `AUTO_SEED=false` in `.env` to turn that off).
   If the `bongo_overseas` database doesn't exist yet, Laravel offers to create it.

### Tables

| Table | What it holds |
|---|---|
| `countries` | Destination countries + key facts + hero slideshow image |
| `job_sectors` | Job sectors (name + Lucide icon name) |
| `country_job_sector` | Which jobs each country offers |
| `services` | "Our Services" cards (`details` = JSON list of bullet points) |
| `enquiries` | Contact-form submissions |
| `users`, `sessions`, `cache`, `jobs`, … | Laravel defaults |

The website reads `countries`, `job_sectors`, `country_job_sector` and `services` on every page load,
so changes made in phpMyAdmin show up immediately. Set `is_active = 0` to hide a row; `sort_order` controls the order.
Content seeders only fill **empty** tables (a fresh install), so re-running `php artisan migrate` never overwrites or re-adds anything you changed or deleted in the admin panel / phpMyAdmin.
If the database is unavailable, the site falls back to the content built into `resources/js/data.ts`.

### Maintenance URLs (local or live server, no terminal needed)

| URL | Same as | Key in `.env` |
|---|---|---|
| `/system/migrate/KEY` | `php artisan migrate` (all migration files + seeders) | `MIGRATE_URL_TOKEN` |
| `/system/clear/KEY` | `php artisan optimize:clear` (config, routes, views, events, app cache, compiled files) | `CLEAR_URL_TOKEN` |

1. Add the keys to the server's `.env`:
   ```
   MIGRATE_URL_TOKEN=your-migrate-key
   CLEAR_URL_TOKEN=your-clear-key
   ```
2. Open, for example:
   - Local: `http://127.0.0.1:8000/system/migrate/your-migrate-key`
   - Live: `https://your-domain.com/system/clear/your-clear-key`
   (`?token=your-key` also works instead of `/your-key`.)
3. The page shows what ran. A wrong or empty key returns 404 (page not found).

The keys are kept only in `.env` (never in the code or on GitHub). Anyone who knows a key can run that
action, so keep them private; leave a key empty to switch its URL off.

After changing `.env` on a server that uses `php artisan config:cache`, open the clear URL so the new values load.

## Admin panel

Open **`/admin`** (local: http://127.0.0.1:8000/admin).

| Page | What you can do |
|---|---|
| Dashboard | New / today / total enquiries, status breakdown, top destinations, latest enquiries |
| Enquiries | Search & filter, open details, call / WhatsApp / email, set status (New → Contacted → In progress → Closed), private notes, delete, **Export CSV** (opens in Excel) |
| Countries | Add / edit / hide / delete countries, key facts, photos, which job sectors each offers |
| Job Sectors | Add / edit / hide / delete jobs, choose an icon, tick the countries that offer them |
| Services | Add / edit / hide / delete the “Our Services” cards |
| Change Password | Change the admin password |

**Admin account** is created automatically by `php artisan migrate` from `.env`:

```
ADMIN_EMAIL=info@bongo.com
ADMIN_PASSWORD=...
```

The password is only used to *create* the account; after that, change it on the **Change Password** page
(changing `.env` later does not change an existing account). Login is limited to 5 wrong attempts per minute.
**On the live server, use a strong password** — not the local one.

## Viewing enquiries

Enquiries are saved to the `enquiries` table — open it in phpMyAdmin, or:

```powershell
php artisan tinker --execute="App\Models\Enquiry::latest()->get(['name','email','phone','destination','job','service','created_at'])->each(fn($e)=>print($e.PHP_EOL));"
```

No email notification is sent yet — add a Mailable in `EnquiryController` once mail is configured in `.env`.

## Deploy on Hostinger (Git + SSH)

The site is deployed with **hPanel → Advanced → Git** from GitHub into `public_html`.
GitHub contains the code, the root `.htaccess` (forwards every request into `public/`) and the built
CSS/JS in `public/build` — but **not** `vendor/` or `.env`, so those are created once over SSH.

**One-time setup**

1. hPanel → **Advanced → PHP Configuration** → choose **PHP 8.3** (Laravel 13 needs 8.3+).
2. hPanel → **Advanced → Git** → *Deploy* (pull the latest `main`).
3. hPanel → **Advanced → SSH Access**, connect, then run:
   ```bash
   cd ~/domains/bongooverseas.com/public_html
   composer install --no-dev --optimize-autoloader
   cp .env.example .env
   php artisan key:generate
   nano .env        # fill in the values below, save with Ctrl+O, Enter, Ctrl+X
   php artisan migrate --force
   ```
   `.env` values to set:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://bongooverseas.com
   DB_HOST=localhost
   DB_DATABASE=u123456789_bongo      # from hPanel → Databases
   DB_USERNAME=u123456789_bongo
   DB_PASSWORD=your-database-password
   ADMIN_EMAIL=info@bongo.com
   ADMIN_PASSWORD=a-strong-password
   MIGRATE_URL_TOKEN=your-migrate-key
   CLEAR_URL_TOKEN=your-clear-key
   ```
   (If you imported `bongo_overseas_live.sql` in phpMyAdmin, `migrate` simply reports “Nothing to migrate”.)

**Every update afterwards**

1. Push to GitHub → hPanel → Git → *Deploy*.
2. Open `https://bongooverseas.com/system/migrate/your-migrate-key` (new migrations) and
   `https://bongooverseas.com/system/clear/your-clear-key` (fresh caches).
   Only if `composer.json` changed: SSH `composer install --no-dev --optimize-autoloader`.

After changing frontend code, run `npm run build` locally and commit `public/build` — the server does not build assets.

## Notes

- **OneDrive:** OneDrive marks folders read-only, which PHP on Windows treats as "not writable". `bootstrap/app.php` detects this and keeps Laravel's cache files in the Windows temp folder instead. Not needed on a normal server.
- **Photos:** Unsplash (free licence, auto-optimised WebP/AVIF).
# Bongo
