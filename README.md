# Northstar CRM - SaaS Analytics Dashboard

Northstar CRM is a Laravel, Vue, Inertia, and Tailwind dashboard application for a SaaS analytics workspace. It includes authentication, a protected dashboard, account management views, analytics views, mock revenue data, filters, search panels, notifications, and CSV export actions.

## What We Used

- **Laravel 13**: Backend framework, routing, authentication, tests, and application structure.
- **Laravel Breeze**: Starter authentication scaffolding.
- **Inertia.js v2**: Connects Laravel routes to Vue pages without building a separate API.
- **Vue 3**: Frontend components and page interactivity.
- **Tailwind CSS v4**: Utility-first styling and responsive dashboard layout.
- **Vite**: Frontend dev server and production asset builds.
- **Lucide Vue**: Icon library used for dashboard actions and navigation.
- **SQLite**: Local database used for users/authentication during development.

## Project Features

- Public welcome page with login and register links.
- Register, login, password reset, email verification, and profile pages.
- Protected `/dashboard` page with SaaS metrics, charts, account health table, activity, tasks, filters, and CSV export.
- Protected `/accounts` page with searchable and filterable account data.
- Protected `/analytics` page with revenue segment and cohort performance views.
- Sidebar navigation for Dashboard, Accounts, Analytics, and Settings.
- Header search and notification panels.

## Requirements

Install these before running the app:

- PHP 8.3 or newer
- Composer
- Node.js
- npm

On Windows PowerShell, use `npm.cmd` instead of `npm` if script execution blocks `npm.ps1`.

## How To Run The Project

Open a terminal in the project folder:

```powershell
cd C:\Users\sampa\OneDrive\Documents\Vue.js
```

Install PHP dependencies:

```powershell
composer install
```

Install JavaScript dependencies:

```powershell
npm.cmd install
```

Create your environment file if it does not exist:

```powershell
copy .env.example .env
```

Generate the Laravel app key:

```powershell
php artisan key:generate
```

Run database migrations:

```powershell
php artisan migrate
```

Start the Laravel backend server:

```powershell
php artisan serve
```

Open a second terminal in the same project folder and start Vite:

```powershell
npm.cmd run dev
```

Open the app in your browser:

```text
http://127.0.0.1:8000
```

## How To See The Dashboard

The dashboard is protected, so you must log in first.

1. Open `http://127.0.0.1:8000`.
2. Click **Register**.
3. Create a user account.
4. After registering, go to `/dashboard`.
5. Use the sidebar to open **Accounts**, **Analytics**, or **Settings**.

Direct dashboard URL:

```text
http://127.0.0.1:8000/dashboard
```

## Main Project Structure

```text
routes/web.php
```

Defines the public homepage and protected Inertia routes:

- `/dashboard`
- `/accounts`
- `/analytics`
- `/profile`

```text
resources/js/Layouts/AuthenticatedLayout.vue
```

Main authenticated app shell. It contains the sidebar, top bar, search panel, notification panel, profile menu, and responsive navigation.

```text
resources/js/Pages/Dashboard.vue
```

Main SaaS dashboard page. It displays metrics, chart-style panels, customer health data, filters, overflow menus, and CSV export.

```text
resources/js/Pages/Accounts.vue
```

Accounts workspace. It includes account summary cards, search, plan filters, account table, and CSV export.

```text
resources/js/Pages/Analytics.vue
```

Analytics workspace. It shows revenue performance, cohort retention, expansion data, and revenue segments.

```text
resources/css/app.css
```

Tailwind v4 CSS entry file.

```text
vite.config.js
```

Vite configuration for Laravel, Vue, Inertia, SSR build output, and Tailwind v4.

## Useful Commands

Run backend tests:

```powershell
php artisan test
```

Build production frontend assets:

```powershell
npm.cmd run build
```

Run migrations again:

```powershell
php artisan migrate
```

Clear Laravel cache:

```powershell
php artisan optimize:clear
```

## Notes

This first version uses mock dashboard data from Laravel route props instead of database CRUD. Authentication uses the database, but dashboard, account, and analytics records are currently static demo data.
