# SynergyFlow

HR, payroll and finance portal: employees and departments (OES, OTT, AT, OT, OTR), attendance with
face recognition, leave, salary slips, expenses with OCR, purchase orders, invoices, salesman tasks,
targets, evaluations and performance, roles and permissions (Spatie), plus an AI assistant.
Laravel 12, Blade, Bootstrap/Tailwind, MySQL.

## Requirements

- PHP 8.2+ with `pdo_mysql`, `gd`, `zip`, `mbstring`, `openssl`, `fileinfo`
  (in XAMPP, enable `extension=gd` and `extension=zip` in `php.ini`)
- Composer, Node.js 20+
- MySQL / MariaDB (XAMPP works)
- Optional: Python 3.11+ for the face recognition service

## Run locally

```bash
composer install
copy .env.example .env          # macOS/Linux: cp .env.example .env
php artisan key:generate
```

Create a MySQL database (default name `synergyflow`, set in `.env`), then:

```bash
php artisan migrate --seed
php artisan storage:link
npm ci
npm run build
php artisan serve
```

Open http://127.0.0.1:8000.

### Face recognition service (optional)

```bash
cd face_recognition_service
python -m venv venv
venv\Scripts\pip install -r requirements.txt
venv\Scripts\python app.py      # http://127.0.0.1:8001
```

Without the `face_recognition` library (it needs `dlib`), the service starts in demo mode.

### AI features (optional)

Set `GEMINI_API_KEY` or `OPENAI_API_KEY` in `.env` for the form parser and chatbot.

## Tests

```bash
php vendor/bin/phpunit
```

## Hosting note

On the live host the project root is the web root (`index.php` and `.htaccess` sit in the root).
The root `.htaccess` blocks `.env`, `.git`, source folders, `storage/` (except public files) and the
debug files, so they can't be downloaded. Keep those rules if you change hosting.

## Fixes made in Nov 2026

- **Guest access:** many routes (employee lists, expenses, purchase orders, invoices, salesman tasks,
  users, leave dashboard) had no login check. `app/Http/Middleware/RequireLogin.php` now sends guests to
  the login page everywhere except the login pages and the approve/reject links sent by email.
- **`.env` exposure:** the root `.htaccess` now blocks hidden files and private folders (see above).
- **Products:** the Products pages were missing (controller and permissions existed, views did not). Added
  list, create, edit and detail pages.
- **Employees page:** "Add New Employee" linked to a route that did not exist, which crashed the page.
- **Verify page:** OTR employees could never verify (the form check allowed `OTC` instead of `OTR`), and the
  redirect after verifying could point to an outside site. Both fixed.
- **Styling:** a leftover Vite `hot` file made every page load CSS/JS from a dev server that wasn't running.
  Removed; production assets are built with `npm run build`.
- Root `index.php` looked for the maintenance file in the wrong folder.
- Tests: fixed `APP_URL` for the test run and added tests that guests can't open private pages.

One-off debug scripts in the root (`create_*.php`, `update_passwords.php`, `query_*.php`, output `.txt` files)
are kept locally but git-ignored, since they can contain employee data.
