# Property Management Business Platform

A portfolio-grade Laravel 11 application for property management operations: properties, buildings, units, residents, leases, vendors, work orders, payments, resident portal views, role-based access, REST APIs, service-layer business rules, and audit logging.

## Screenshots

### Marketing Home

![Marketing home](docs/screenshots/homepage.png)

### Authentication

| Login | Register |
| --- | --- |
| ![Login page](docs/screenshots/login.png) | ![Register page](docs/screenshots/register.png) |

### Operations

| Dashboard | Properties |
| --- | --- |
| ![Operations dashboard](docs/screenshots/dashboard.png) | ![Properties index](docs/screenshots/properties.png) |

### Work Order Board

![Work order board](docs/screenshots/work-orders-board.png)

## Stack

- PHP 8.2+
- Laravel 11
- SQL Server via `pdo_sqlsrv` / `sqlsrv`
- Laravel Sanctum
- Spatie Laravel Permission
- Blade, Tailwind CSS, vanilla JavaScript, Chart.js

## Local Setup

1. Install PHP with these extensions enabled: `openssl`, `mbstring`, `fileinfo`, `pdo_sqlsrv`, and `sqlsrv`.
2. Install Composer and Node.js.
3. Copy `.env.example` to `.env` and set the SQL Server credentials.
4. Run:

```bash
composer install
npm install
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

## Demo Credentials

| Role | Email | Password |
| --- | --- | --- |
| Super Admin | `admin@example.com` | `password` |
| Property Manager | `manager@example.com` | `password` |
| Maintenance Technician | `tech@example.com` | `password` |
| Resident | `resident1@example.com` | `password` |

## API

All API routes are protected by Sanctum and return JSON resources.

| Endpoint | Purpose |
| --- | --- |
| `/api/properties` | Property CRUD |
| `/api/units` | Unit CRUD and filters |
| `/api/residents` | Resident CRUD and search |
| `/api/residents/{resident}/payments` | Resident payment history |
| `/api/work-orders` | Work order CRUD |
| `/api/work-orders/{workOrder}/status` | Legal status transition update |
| `/api/work-orders/{workOrder}/comments` | Add work order comment |
| `/api/payments` | Payment record/list/delete |
| `/api/dashboard/finance` | Monthly revenue chart data |
| `/api/dashboard/occupancy` | Occupancy chart data |

## Notes

The app is intentionally single-tenant. File uploads, notifications, and a visible audit-log admin UI are captured as post-v1 backlog items in `TODOS.md`.
