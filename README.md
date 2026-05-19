# Doctor Appointment Booking System (Laravel)

A simple clinic-style appointment booking web app built with Laravel. Users can sign up/login, browse active doctors, request an appointment, and view their own appointments. Admin users can manage doctors, users, and appointment statuses.

## Features

### User

- Sign up and log in
- View active doctors on the home page
- Create an appointment request
- View “My Appointments”

### Admin

- Admin dashboard
- Users list
- Doctors: create, edit, delete, enable/disable (active/inactive)
- Appointments list with status actions (pending/approved/rejected)

## Tech Stack

- Backend: Laravel 12 (PHP ^8.2)
- Frontend tooling: Vite + Tailwind CSS
- Database: MySQL (default in `.env.example`)
- Notifications: `realrashid/sweet-alert`
- Testing: Pest / Laravel test runner

## Requirements

- PHP 8.2+
- Composer
- Node.js (recommended: 18+)
- npm
- MySQL (or adjust `.env` for another supported DB)

## Getting Started (Local)

### Quickstart (one command)

If you want the fastest setup, use the provided Composer script:

```bash
composer run setup
```

Then start the dev servers:

```bash
composer run dev
```

### 1) Install dependencies

```bash
composer install
npm install
```

### 2) Environment config

Copy the example env file and generate the app key:

```bash
# Windows (CMD / PowerShell)
copy .env.example .env

# macOS / Linux
cp .env.example .env

php artisan key:generate
```

Update database settings in `.env` (defaults are in `.env.example`):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=example_app
DB_USERNAME=root
DB_PASSWORD=
```

### 3) Run migrations

```bash
php artisan migrate
```

### 4) Start the app

You can run everything together (recommended):

```bash
composer run dev
```

Or run services separately:

```bash
php artisan serve
php artisan queue:listen --tries=1
npm run dev
```

Then open: http://localhost:8000

## Composer Scripts

This repo defines helpful scripts in `composer.json`:

- `composer run setup`: install deps, create `.env`, generate key, migrate, install/build frontend
- `composer run dev`: run Laravel server + queue listener + Vite together
- `composer run test`: clear config then run tests

## Routes / Pages

Common pages:

- `/` – Home (shows active doctors)
- `/about` – About page
- `/login` – Login page
- `/signup` – Signup page
- `/my-appointment` – Current user’s appointments

Admin pages:

- `/admin-panel` – Admin dashboard
- `/admin-panel/user-list` – Users list
- `/admin-panel/create-doctor` – Create doctor
- `/admin-panel/doctor-list` – Doctors list
- `/admin-panel/appointment-list` – Appointments list

## Creating an Admin User

Newly registered users default to `role = user`.

To make an admin:

1. Sign up normally.
2. In your database, update the user’s role to `admin`.

Example SQL:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

## Data Model (High-level)

- `users`: includes `role`, `phone`, `address`
- `doctors`: profile info + `isActive`
- `appointments`: belongs to `users` and `doctors`, includes `department`, `date`, `time`, `status`

## Testing

```bash
composer run test
```

## Notes

- Some routes/actions expect an authenticated user (for example, appointment creation). In a production app you’d typically protect these with middleware (e.g., `auth`) and protect admin routes with an authorization check.

## License

No project-wide license file is included yet. If you plan to publish this on GitHub, consider adding a `LICENSE` file to clearly define usage rights.
