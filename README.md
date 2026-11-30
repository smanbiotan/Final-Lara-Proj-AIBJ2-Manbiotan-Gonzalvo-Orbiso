# Clinic Appointment Information Management System

A complete, role-based **Clinic Appointment Information Management System** built with **Laravel 12**, **Laravel Breeze**, **Blade**, **Custom CSS**, **Vanilla JavaScript**, **Chart.js**, and **MySQL / MariaDB** for a three-member BSIT final project.

---

## 1. Project Information

- **System Name:** Clinic Appointment Information Management System
- **Course:** IT 110 — BSIT Final Project (1st Semester, SY 2026–2027)
- **Class Section:** `AIBJ2`
- **Suggested GitHub Repository Name:** `Final-Lara-Proj-AIBJ2-Manbiotan-Gonzalvo-Orbiso`

---

## 2. Group Members, Modules & Branches

| Member | Full Name | Role | Assigned Module & Responsibilities | Git Branch |
| :--- | :--- | :--- | :--- | :--- |
| **Member 1** | **Sherwin Alvin Manbiotan** | Group Leader | Laravel setup, Laravel Breeze authentication, Admin & Staff role middleware/policies, Admin Dashboard (`/admin`) with KPI cards & Chart.js visualizations, Staff Account Management, shared layout/navigation, and PR reviews/merges | `dev-member1-Manbiotan` |
| **Member 2** | **Gerald EJ Gonzalvo** | Developer | **Patient Management (Main Records Module):** `patients` migration, `Patient` model, `PatientController`, `StorePatientRequest` / `UpdatePatientRequest`, `PatientPolicy`, `PatientSeeder` (12 records), CRUD views, live debounced JS search, pagination, and safe-deletion protection | `dev-member2-Gonzalvo` |
| **Member 3** | **Anthony Josh Orbiso** | Developer | **Appointment Management (Transaction Module):** `appointments` migration (`patient_id` FK), `Appointment` model (`belongsTo` Patient), `AppointmentController`, `StoreAppointmentRequest` / `UpdateAppointmentRequest`, `AppointmentPolicy`, `AppointmentSeeder` (16 records), CRUD views, patient dropdown, double-booking prevention, status workflow badges, and real-time JS date/time & patient-preview feedback | `dev-member3-Orbiso` |

> **Course Alignment Note:** Per the course guidelines for three-member groups, separate Member 4 (Reports) and Member 5 (Supporting / standalone Doctor CRUD) modules are intentionally omitted. Clinic doctors/providers are represented as a validated selection list on the Appointment form.

---

## 3. Features & Role Permissions

### Role-Based Access Control (Server-Side Enforced)
Permissions are enforced on the server using `EnsureUserHasRole` middleware (`role:admin`), Laravel Policies (`PatientPolicy`, `AppointmentPolicy`), and Gates (`access-admin`, `delete-records`). Hiding UI buttons is never relied on alone.

| Capability | Administrator (`admin`) | Clinic Staff (`staff`) | Unauthenticated Guest |
| :--- | :---: | :---: | :---: |
| Login / Logout / Password Reset | Yes | Yes | Login / Staff Register |
| General Overview Dashboard (`/dashboard`) | Yes | Yes | Redirected to `/login` |
| Dedicated Admin Dashboard (`/admin`) | Yes | **403 Forbidden** | Redirected to `/login` |
| Staff Account Management (`/admin/staff`) | Yes | **403 Forbidden** | Redirected to `/login` |
| Patients: List, Search, Create, View, Edit | Yes | Yes | Redirected to `/login` |
| Patients: Delete (`DELETE /patients/{id}`) | Yes (blocked if appointments exist) | **403 Forbidden** | Redirected to `/login` |
| Appointments: List, Filter, Create, View, Edit, Update Status | Yes | Yes | Redirected to `/login` |
| Appointments: Delete (`DELETE /appointments/{id}`) | Yes | **403 Forbidden** | Redirected to `/login` |

### Security Highlights
- **No Privilege Escalation:** `role` is excluded from `User::$fillable`. Public registration via Laravel Breeze always assigns the `staff` role and ignores any tampered `role` form input.
- **Eloquent Only:** All database operations (including monthly dashboard chart aggregation) use Eloquent ORM and Collections with zero raw SQL queries.
- **Safe Deletion Integrity:** `appointments.patient_id` uses `ON DELETE RESTRICT` at the database level and an explicit Eloquent check in `PatientController@destroy` so patients with existing appointments cannot be deleted without removing linked appointments first.
- **Double-Booking Prevention:** `StoreAppointmentRequest` and `UpdateAppointmentRequest` block scheduling two non-cancelled appointments for the same provider at the exact same date and time.

---

## 4. Technology Stack & Prerequisites

Make sure the following tools are installed locally before setting up the project:

- **PHP:** `8.2` or `8.3` (with `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `sqlite3`/`pdo_sqlite` for running PHPUnit tests)
- **Composer:** `2.6+`
- **Node.js:** `20.x LTS` (or `18.18+`) and **npm:** `10.x+`
- **Database:** MySQL `8.0+` or MariaDB `10.6+` (e.g., via XAMPP, Laragon, Herd, or standalone MySQL)
- **Frameworks & Libraries:** Laravel `^12.0`, Laravel Breeze `^2.3`, Laravel Socialite `^5.18`, Pure HTML5 & Custom CSS3, Vanilla JavaScript (ES Modules), Chart.js `^4.4`

---

## 5. Localhost Setup Guide

Follow these steps in order after extracting the project ZIP archive:

1. **Extract the ZIP** and open the `clinic-appointment-ims` folder in your terminal.
2. **Install PHP dependencies:**
   ```bash
   composer install
   ```
3. **Create your local `.env` file:**
   - **Windows PowerShell:**
     ```powershell
     Copy-Item .env.example .env
     ```
   - **macOS / Linux / Git Bash:**
     ```bash
     cp .env.example .env
     ```
4. **Configure database credentials in `.env`:**
   Open `.env` and set your local MySQL/MariaDB settings:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=clinic_appointment_ims
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. **Generate the Laravel application key:**
   ```bash
   php artisan key:generate
   ```
6. **Create the MySQL/MariaDB database:**
   Create an empty database named `clinic_appointment_ims` in phpMyAdmin, TablePlus, MySQL Workbench, or via CLI:
   ```sql
   CREATE DATABASE clinic_appointment_ims CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
7. **Run database migrations and seeders:**
   ```bash
   php artisan migrate --seed
   ```
   This creates all tables and seeds **1 Admin, 2 Staff accounts, 12 fictional patients, and 16 fictional appointments**.
8. **Install frontend dependencies:**
   ```bash
   npm install
   ```
9. **Start the pure CSS/JS asset watcher (Terminal 1):**
   ```bash
   npm run dev
   ```
10. **Start the Laravel development server (Terminal 2):**
    ```bash
    php artisan serve
    ```
11. **Open the application in your browser:**
    Visit the URL printed by Laravel, normally: `http://127.0.0.1:8000`

### Everyday Maintenance Commands
- **Stop the servers:** Press `Ctrl + C` in both terminal windows.
- **Build production frontend assets (optional, lets you run without `npm run dev`):**
  ```bash
  npm run build
  ```
- **Reset the local demo database safely:**
  > **Warning:** This permanently drops all tables and deletes all local data in your configured database before recreating and reseeding demo records.
  ```bash
  php artisan migrate:fresh --seed
  ```
- **Run automated PHPUnit feature tests (uses in-memory SQLite, does not affect MySQL data):**
  ```bash
  php artisan test
  ```

---

## 6. Default Development Demo Accounts

Seeded by `database/seeders/UserSeeder.php` when running `php artisan migrate --seed`:

| Role | Email | Password | Landing Page |
| :--- | :--- | :--- | :--- |
| **Administrator** (`Three Heads, One Repo (Admin)`) | `admin@clinic.local` | `Admin@12345` | `/admin` (Admin Dashboard) |
| **Clinic Staff** | `staff@clinic.local` | `Staff@12345` | `/dashboard` (Staff Dashboard) |
| **Clinic Staff** | `nurse.staff@clinic.local` | `Staff@12345` | `/dashboard` (Staff Dashboard) |

> **Security Notice:** These credentials are for **local academic development and classroom demonstration only**. Never deploy an application with default passwords; always change credentials, disable `APP_DEBUG`, and configure proper mail/TLS settings before any production deployment.


### Google OAuth Sign-In ("Continue with Google")
This project uses **Laravel Socialite** (`laravel/socialite`) for optional Google Sign-In on the Login and Staff Registration pages. New accounts signed in via Google automatically receive the **Clinic Staff** role (`staff`), never `admin`.

To use Google Sign-In locally, add these Authorized Redirect URIs in **Google Cloud Console → APIs & Services → Credentials → OAuth 2.0 Client IDs**:
- `http://127.0.0.1:8000/auth/google/callback`
- `http://localhost:8000/auth/google/callback`

Then set `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, and `GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"` in your local `.env` file (never commit `.env` to GitHub).

---

## 7. Entity Relationship Diagram (ERD)

The database contains three core domain tables (`users`, `patients`, `appointments`) plus Laravel framework tables (`sessions`, `password_reset_tokens`, `cache`, `jobs`):

- **Relationship:** `patients` (`1`) — `<` (`0..*`) `appointments` via `appointments.patient_id` referencing `patients.id` with `ON DELETE RESTRICT`.
- **ERD Image:** [`docs/erd.png`](docs/erd.png)
- **Mermaid ERD Source:** [`docs/erd.mmd`](docs/erd.mmd)

![Entity Relationship Diagram](docs/erd.png)

### Exporting or Editing the Mermaid ERD
If the group edits `docs/erd.mmd`, you can export an updated image using:
1. **Mermaid Live Editor:** Copy the contents of `docs/erd.mmd` into `https://mermaid.live` and click **Actions → PNG / SVG**.
2. **Mermaid CLI (optional):** `npx @mermaid-js/mermaid-cli -i docs/erd.mmd -o docs/erd.png`

---

## 8. Git Workflow Guide (Teamwork Rules)

Follow these rules to meet the course Git grading criteria (10+ meaningful commits per member, zero direct pushes to `main`, PR reviews by the Group Leader):

1. **Group Leader initializes the shared GitHub repository** (`Final-Lara-Proj-AIBJ2-Manbiotan-Gonzalvo-Orbiso`) and pushes the initial base setup to `main`.
2. **Each member creates and works strictly on their assigned branch:**
   ```bash
   # Member 1 (Group Leader)
   git checkout -b dev-member1-Manbiotan

   # Member 2 (Patients Module)
   git checkout -b dev-member2-Gonzalvo

   # Member 3 (Appointments Module)
   git checkout -b dev-member3-Orbiso
   ```
3. **Commit small, meaningful milestones** (at least 10 commits per member — e.g., migration, model, seeder, controller, validation requests, index view, create/edit views, show view, JS feature, tests/fixes):
   ```bash
   git add <specific-files>
   git commit -m "feat(patients): add live debounced search and delete confirmation modal"
   git push -u origin dev-member2-Gonzalvo
   ```
4. **Open a Pull Request on GitHub** from your `dev-member*` branch into `main`.
5. **Group Leader reviews and merges** all Pull Requests into `main`. Never push directly to `main`.

---

## 9. Module Screenshots (To Be Added After Local Run)

Capture real screenshots while running the application locally and save them inside `docs/screenshots/`, then uncomment/verify the links below before final submission:

- [ ] **Login & Registration Pages:** `docs/screenshots/01-login.png`
- [ ] **Admin Dashboard (`/admin`) with KPI Cards & Chart.js Charts:** `docs/screenshots/02-admin-dashboard.png`
- [ ] **Staff Dashboard (`/dashboard`) & 403 Protection Demo:** `docs/screenshots/03-staff-dashboard.png`
- [ ] **Patients List with Live Search & Pagination:** `docs/screenshots/04-patients-list.png`
- [ ] **Patient Details & Linked Appointment History:** `docs/screenshots/05-patient-details.png`
- [ ] **Appointments List with Status Filters & Badges:** `docs/screenshots/06-appointments-list.png`
- [ ] **Schedule Appointment Form (Patient Dropdown + Live Preview + JS Validation):** `docs/screenshots/07-appointment-create.png`
- [ ] **Admin Delete Confirmation Modal:** `docs/screenshots/08-delete-modal.png`

---

## 10. Troubleshooting Local Setup

| Problem | Cause & Fix |
| :--- | :--- |
| **`Missing public/css/app.css or public/js/app.js`** | Make sure `npm install` was run and either `npm run dev` is active in another terminal OR run `npm run build` once. |
| **`SQLSTATE[HY000] [1049] Unknown database`** | Create the `clinic_appointment_ims` database in MySQL/MariaDB first, then re-run `php artisan migrate --seed`. |
| **`SQLSTATE[HY000] [2002] Connection refused`** | Start your local MySQL/MariaDB service (XAMPP/Laragon/Windows Services) and confirm `DB_HOST=127.0.0.1` and `DB_PORT=3306`. |
| **`Composer requires PHP >= 8.2` or missing extension** | Verify `php -v` is 8.2+. Enable `extension=pdo_mysql`, `extension=fileinfo`, `extension=mbstring`, `extension=openssl`, and `extension=pdo_sqlite` in `php.ini`. |
| **`Port 8000 is already in use`** | Start Laravel on another port: `php artisan serve --port=8080`. |
| **`419 Page Expired` on login/forms** | Ensure `APP_KEY` is generated (`php artisan key:generate`), `sessions` table exists (`php artisan migrate`), and cookies are enabled for `127.0.0.1`. |
