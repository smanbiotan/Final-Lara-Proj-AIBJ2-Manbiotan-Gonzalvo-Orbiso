# Clinic Appointment Information Management System (Clinic Appointment IMS)

A three-role outpatient **Clinic Appointment Information Management System** built with **Laravel 12**, **MySQL (3NF)**, **Google Gemini AI** (with automatic offline PHP NLP fallback), **Google OAuth 2.0 (Laravel Socialite)**, **Chart.js**, and pure **HTML5, Custom CSS3, and Vanilla JavaScript**.

- **Course:** IT 110 — BSIT Final Project (Laravel Web Application Development)
- **Section:** BSIT — AIBJ2
- **Group Name:** Three Heads, One Repo
- **Institution:** Caraga State University – Main Campus (CCIS)

---

## Group Members, Modules, and Branches

| Member | Full Name | Assigned Module | Git Branch |
| :--- | :--- | :--- | :--- |
| **Member 1 (Leader)** | Sherwin Alvin Manbiotan | Authentication (Breeze + Google OAuth 2.0), 3-Role RBAC (`admin`, `staff`, `patient`), Admin & Staff Dashboards (Offline Chart.js), 3-Layer Doctor Availability Manager, Staff Accounts, Shared Role-Scoped Navbar, Delete Modal & Integration | `dev-member1-Manbiotan` |
| **Member 2** | Gerald EJ Gonzalvo | Main Records Module — Patients CRUD (`PAT-XXXX`), 300ms Debounced AJAX Live Search, Sex Filter, Pagination, Patient Portal Profile Sync (`patients.user_id`), and `ON DELETE RESTRICT` Safe Deletion | `dev-member2-Gonzalvo` |
| **Member 3** | Anthony Josh Orbiso | Transaction Module — Appointments CRUD (`APT-XXXX`), Quick Status `PATCH`, 3-Layer Availability Guard (`AvailabilityService`), Live 30-Minute Slot Grid, and Gemini AI Patient Booking Portal | `dev-member3-Orbiso` |

---

## Entity Relationship Diagram (ERD)

The relational database normalizes clinic operations across six core domain tables (`users`, `patients`, `doctors`, `doctor_schedules`, `doctor_unavailabilities`, and `appointments`) in Third Normal Form (3NF).

![Entity Relationship Diagram](docs/erd.png)

*(Full Mermaid source and table specifications are available in `docs/erd.mmd` and `docs/ERD.md`.)*

---

## Local Setup Steps (XAMPP & Laravel 12)

### Prerequisites
- PHP 8.2 / 8.3 (via XAMPP) with `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, and `ctype` enabled
- Composer 2.6+ and Node.js 18+/20+ (`npm`)
- MySQL / MariaDB running in XAMPP Control Panel

### Installation Commands
1. **Start Apache and MySQL** in XAMPP and create an empty database named `clinic_appointment_ims` in `http://localhost/phpmyadmin`.
2. **Clone the repository and install dependencies:**
   ```bash
   git clone https://github.com/smanbiotan/Final-Lara-Proj-AIBJ2-Manbiotan-Gonzalvo-Orbiso.git
   cd Final-Lara-Proj-AIBJ2-Manbiotan-Gonzalvo-Orbiso
   composer install
   npm install
   ```
3. **Configure `.env` and generate the application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your local MySQL credentials (and optional `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, and `GEMINI_API_KEY` — **never commit `.env` to GitHub**):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=clinic_appointment_ims
   DB_USERNAME=root
   DB_PASSWORD=
   DEMO_PATIENT_EMAIL=patient@clinic.local
   GEMINI_MODEL=gemini-3.5-flash-lite
   ```
4. **Run database migrations and seeders:**
   ```bash
   php artisan migrate:fresh --seed
   ```
   Seeds 4 demo accounts, 5 clinic physicians (General Medicine, Internal Medicine, OB-GYN) with weekly schedules and 2 leave overrides, 12 patient records (`PAT-0001` linked to the demo patient login; `PAT-0012` unlinked for safe-delete testing), and 33 appointments (`APT-0001`–`APT-0033`).
5. **Build pure CSS/JS frontend assets and start the server:**
   ```bash
   npm run build
   php artisan optimize:clear
   php artisan serve
   ```
   *(During active CSS/JS editing, run `npm run dev` in a second terminal.)*
6. **Run automated PHPUnit tests (optional verification):**
   ```bash
   php artisan test
   ```
   Verifies all 8 feature tests (`AuthAndRolesTest`: 4, `PatientManagementTest`: 2, `AppointmentManagementTest`: 2) and 1 unit test (`ExampleTest`). Open `http://127.0.0.1:8000` in your browser.

---

## Default Seeded Login Accounts

| Role | Display Name | Email | Password | Default Workspace |
| :--- | :--- | :--- | :--- | :--- |
| **Administrator** | Three Heads, One Repo (Admin) | `admin@clinic.local` | `Admin@12345` | `/admin` |
| **Clinic Staff** | Clinic Front Desk Staff | `staff@clinic.local` | `Staff@12345` | `/dashboard` |
| **Clinic Staff (Nurse)** | Maria Clara Reyes (Staff) | `nurse.staff@clinic.local` | `Staff@12345` | `/dashboard` |
| **Patient** | Mateo Dela Cruz (`PAT-0001`) | `patient@clinic.local` | `Patient@12345` | `/patient/dashboard` |

---

## Module Screenshots (14 Captures)

### Member 1 — Authentication, Dashboards, Doctor Availability & Staff Accounts
| Sign-In Portal (Password Toggle & Google OAuth) | Patient Self-Registration |
| :---: | :---: |
| ![Sign-In Portal](docs/screenshots/01-login-portal.png) | ![Patient Self-Registration](docs/screenshots/02-patient-register.png) |

| Admin Analytics Dashboard (Chart.js) | Admin 3-Layer Doctor Availability |
| :---: | :---: |
| ![Admin Analytics Dashboard](docs/screenshots/03-admin-dashboard.png) | ![Admin Doctor Availability](docs/screenshots/04-doctor-availability.png) |

| Clinic Staff Overview Dashboard | Admin Staff Accounts & Delete Modal |
| :---: | :---: |
| ![Clinic Staff Dashboard](docs/screenshots/05-staff-dashboard.png) | ![Admin Staff Accounts and Delete Modal](docs/screenshots/06-staff-accounts-modal.png) |

### Member 2 — Main Records Module (Patients)
| Patients Directory (Live AJAX Search) | Register New Patient |
| :---: | :---: |
| ![Patients Directory](docs/screenshots/07-patients-directory.png) | ![Register New Patient](docs/screenshots/08-patients-create.png) |

| Patient Profile & Linked Visit History |
| :---: |
| ![Patient Profile and Visit History](docs/screenshots/09-patients-show.png) |

### Member 3 — Transaction Module (Appointments & AI Patient Portal)
| Patient Portal: Gemini AI & Live Slot Grid | Patient Portal: My Appointments & Profile |
| :---: | :---: |
| ![Patient Portal AI Booking](docs/screenshots/10-patient-portal-ai.png) | ![Patient Portal History and Profile](docs/screenshots/11-patient-portal-history.png) |

| Appointments Directory (Filters & Urgency) | Schedule New Appointment |
| :---: | :---: |
| ![Appointments Directory](docs/screenshots/12-appointments-directory.png) | ![Schedule New Appointment](docs/screenshots/13-appointments-create.png) |

| Appointment Detail & Quick Status Update |
| :---: |
| ![Appointment Detail and Quick Status](docs/screenshots/14-appointments-show.png) |
