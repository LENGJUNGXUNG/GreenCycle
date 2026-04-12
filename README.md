# GreenCycle

GreenCycle is a web-based recycling management platform that connects residents, staff, and administrators through a structured pickup and rewards workflow.

The system allows residents to submit recycling pickup requests, enables administrators to assign and oversee operations, and allows staff to complete collections. Completed collections automatically update resident points and reporting metrics.

## Project Structure

This repository contains the Laravel application inside a subfolder:

- Repository root: `GreenCycle/`
- Laravel app root: `GreenCycle/GreenCycle/`

All commands below should be run from the Laravel app folder.

## Core Features

### Resident Portal

- Submit pickup requests (waste type, estimated weight, pickup date)
- Track pickup status lifecycle (`pending`, `approved`, `collected`)
- Cancel pending requests
- View points balance and points history
- Redeem rewards when balance is sufficient

### Staff Portal

- View assigned pickups
- Submit collected weight
- Mark pickups as collected
- Trigger automatic collection and points updates

### Admin Portal

- Dashboard analytics (growth trends, waste mix, zone comparison)
- Manage users (resident/staff/admin)
- Manage zones
- Approve and assign pickup requests
- View reports with driver/staff visibility

## Workflow Summary

1. Resident submits pickup request.
2. Admin reviews and approves request, then assigns staff.
3. Staff collects waste and submits actual weight.
4. System marks request as collected.
5. System creates/updates collection record and resident points transaction.
6. Resident sees updated points and may redeem rewards.

## Technology Stack

- Backend: PHP 8.1+, Laravel 10
- Frontend: Blade, Bootstrap 5.3.3, Bootstrap Icons
- Charts: Chart.js
- Build tool: Vite 5
- Database: MySQL 8+
- Local web server: Apache via XAMPP
- Version control: Git + GitHub

## Quick Start

### 1. Clone the Repository

```bash
git clone https://github.com/LENGJUNGXUNG/GreenCycle.git
cd GreenCycle/GreenCycle
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Configure Environment

```bash
copy .env.example .env
php artisan key:generate
```

Then update database settings in `.env`:

- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=greencycle`
- `DB_USERNAME=root`
- `DB_PASSWORD=`

Optional session isolation (recommended when running multiple local Laravel projects):

- `SESSION_COOKIE=greencycle_session`

### 4. Migrate and Seed Database

```bash
php artisan migrate --seed
```

### 5. Build Frontend Assets

```bash
npm run build
```

For development watch mode:

```bash
npm run dev
```

### 6. Run Application

```bash
php artisan serve
```

Open:

- `http://127.0.0.1:8000`

## Default Test Accounts

- Admin: `admin@greencycle.org` / `password123`
- Staff: `staff@greencycle.org` / `password123`
- Resident: `resident@greencycle.org` / `password123`

## Route Overview

- Public: home, about, login, register
- Resident: dashboard, submit request, history, rewards
- Staff: dashboard, assigned pickups, collect action
- Admin: dashboard, pickups, users, zones, reports

## Troubleshooting

### App key missing

```bash
php artisan key:generate
```

### Class/config/view cache issues

```bash
php artisan optimize:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Database table not found

```bash
php artisan migrate
```

### Seed/reset local data

```bash
php artisan migrate:fresh --seed
```

### Frontend assets not loading

```bash
npm run build
```

## Quality and Security Notes

- Role-based middleware is applied for resident/staff/admin route groups.
- CSRF protection is enabled for form actions.
- Controller-level validation is used for critical data entry points.
- Multi-step updates for collection and points should be handled transactionally.

## Academic Use and AI Transparency

This project is developed for educational use. AI assistance (GitHub Copilot) was used for guided initialization, debugging support, and documentation drafting. All generated outputs were manually reviewed, tested, and revised before acceptance.
