# UniFix — University Facility Issue Reporting System (Laravel)

**Course:** IT 9a — Final Laboratory Exam  
**Program:** BS in Information Technology (College of Computing Education)  
**Framework:** Laravel 13 (PHP 8.3) + Bootstrap 5.3 + Chart.js + Eloquent ORM

UniFix is a role-based web application that digitizes campus facility maintenance requests. Students and staff report facility issues with photographic evidence, administrators dispatch and monitor work orders, and maintenance technicians resolve tickets through a strictly enforced workflow with mandatory post-repair proof.

---

## Features

- **Role-Based Authentication & Authorization (Middleware)**
  - Three roles: `admin`, `maintenance`, and `reporter`
  - Custom `role` middleware (`App\Http\Middleware\EnsureUserHasRole`) protecting role-specific routes
  - Database-backed login brute-force rate limiting (5 failed attempts → 5-minute lockout)
  - CSRF protection, bcrypt password hashing, session regeneration on login and password change
- **Facility Issue Ticketing (CRUD)**
  - Sequential ticket codes (`FIX-0001`, `FIX-0002`, ...)
  - Drag-and-drop photo upload with client-side preview and server-side image validation (`UploadService`)
  - Reporters can edit or soft-delete tickets only while in the `Reported` state
  - Shared filterable, paginated reports table (status, building, category, search, rows per page)
- **Work Order Lifecycle & State Machine**
  - Enforced transitions: `Reported` → `Assigned` → `In Progress` → `Fixed` (requires post-repair photo) or `Rejected`
  - Complete timestamped audit trail stored in `report_updates`
  - Side-by-side before/after photo comparison with click-to-zoom lightbox modal
  - Print-ready work order layout via `@media print`
- **Role-Based Dashboards**
  - **Admin:** Summary strip (open, overdue > 7 days, fixed this week, average resolution time), Chart.js 8-week trend line chart, building workload bars, and recent audit activity feed
  - **Maintenance:** Workload counters and priority queue (oldest open tasks first)
  - **Reporter:** Status counts and latest submitted reports
- **Admin Management & Account Profile**
  - Full management of Buildings, Categories, and Users/Staff (with soft delete and restore)
  - Profile page for updating name/email, replacing profile picture (deletes old file), and changing password

---

## Project Structure (Laravel MVC)

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/ (AssignController, BuildingController, CategoryController, UserController)
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── MaintenanceController.php
│   │   ├── ProfileController.php
│   │   └── ReportController.php
│   └── Middleware/
│       └── EnsureUserHasRole.php
├── Models/ (User, Building, Category, Report, ReportUpdate, LoginAttempt)
└── Services/
    └── UploadService.php
database/
├── migrations/ (users, cache, jobs, buildings, categories, reports, report_updates, login_attempts)
└── seeders/
    └── DatabaseSeeder.php
resources/views/
├── admin/ (buildings, categories, users)
├── auth/ (login, register)
├── dashboard/ (admin, maintenance, reporter)
├── layouts/ (app, guest)
├── maintenance/ (index, work-order)
├── partials/ (sidebar, topbar, flash, status-chip, reports-table, lightbox)
├── profile/ (edit)
└── reports/ (index, create, edit, show)
routes/
└── web.php
```

---

## Setup Instructions

### Prerequisites
- PHP >= 8.2 (with `pdo_sqlite` or `pdo_mysql`, `fileinfo`, `mbstring`, `openssl`, `gd`)
- Composer >= 2.x

### Quick Start (SQLite — Default)

```bash
# 1. Enter project directory
cd C:\xampp\htdocs\unifix-laravel

# 2. Install dependencies (if cloning fresh)
composer install

# 3. Copy environment file and generate app key (already done if present)
copy .env.example .env
php artisan key:generate

# 4. Run migrations and seed demo data
php artisan migrate:fresh --seed

# 5. Link public storage for uploaded images
php artisan storage:link

# 6. Start the development server
php artisan serve
```

Open **`http://127.0.0.1:8000`** in your browser.

### Optional: Switch to MySQL (XAMPP)

Start MySQL in XAMPP, create a database named `unifix_laravel`, update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=unifix_laravel
DB_USERNAME=root
DB_PASSWORD=
```

Then run:

```bash
php artisan migrate:fresh --seed
```

---

## Demo Accounts

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@campus.edu` | `Admin@123456` |
| **Maintenance (HVAC/Plumbing)** | `maint.alex@campus.edu` | `Maint@123456` |
| **Maintenance (Electrical/Structural)** | `maint.elena@campus.edu` | `Maint@123456` |
| **Reporter (Student)** | `student.jane@campus.edu` | `Student@123456` |

---

## Usage Workflow

1. **Reporter** signs in, navigates to **Submit Issue**, selects a building, room, and category, writes a description, uploads a photo, and submits. A ticket code (e.g., `FIX-0006`) is generated.
2. **Admin** opens the ticket from the dashboard or **All Issues**, selects a maintenance technician, adds dispatch notes, and clicks **Assign Work Order**.
3. **Maintenance Technician** opens **My Work Orders**, selects the assigned ticket, transitions it to **In Progress** with remarks, and later marks it **Fixed** with a mandatory **after-repair verification photo**.
4. **Admin & Reporter** can inspect the side-by-side before/after photos, review the audit timeline, or print the formatted work order.

---

## Database Schema & Eloquent Relationships

| Table | Purpose | Key Columns & Relationships |
| :--- | :--- | :--- |
| `users` | System accounts (`admin`, `maintenance`, `reporter`) | `id`, `name`, `email` (unique), `password`, `role`, `avatar`, `phone`, `department_or_id`, `deleted_at` — `hasMany` reports, `hasMany` assignedReports, `hasMany` reportUpdates |
| `buildings` | Campus buildings (soft-deletable) | `id`, `name`, `code` (unique), `description`, `deleted_at` — `hasMany` reports |
| `categories` | Issue categories (soft-deletable) | `id`, `name` (unique), `description`, `deleted_at` — `hasMany` reports |
| `reports` | Facility issue tickets (soft-deletable) | `id`, `ticket_code` (unique), `reporter_id` (FK), `building_id` (FK), `room`, `category_id` (FK), `description`, `photo_before`, `photo_after`, `status`, `assigned_to` (FK nullable), `assigned_at`, `in_progress_at`, `resolved_at`, `deleted_at` — `belongsTo` reporter, building, category, technician; `hasMany` updates |
| `report_updates` | Audit trail for every status transition | `id`, `report_id` (FK cascade), `user_id` (FK), `status_from`, `status_to`, `remarks`, `photo_attachment`, `created_at` — `belongsTo` report, user |
| `login_attempts` | Brute-force protection log | `id`, `ip_address`, `email`, `attempted_at` |

---

## Screenshots

Place your screenshots in `docs/screenshots/` and update the links below before final submission:

- `docs/screenshots/01-login.png` — Sign-In Page
- `docs/screenshots/02-register.png` — Reporter Registration Form
- `docs/screenshots/03-admin-dashboard.png` — Admin Analytics Dashboard with Chart.js Trend
- `docs/screenshots/04-reporter-submit.png` — Submit Facility Issue Form & Drag-and-Drop Upload
- `docs/screenshots/05-reports-table.png` — Filtered & Paginated Reports Table
- `docs/screenshots/06-work-order.png` — Maintenance Work Order & State Machine Update
- `docs/screenshots/07-before-after.png` — Before & After Photo Comparison with Audit Timeline
- `docs/screenshots/08-admin-management.png` — Buildings, Categories & Users Management
- `docs/screenshots/09-profile.png` — Account Profile & Password Change
