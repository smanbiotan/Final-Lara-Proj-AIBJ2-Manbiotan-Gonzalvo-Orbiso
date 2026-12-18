# Clinic Appointment Information Management System — Entity-Relationship Diagram (ERD)

This document describes the relational database schema for the **Clinic Appointment IMS** (Laravel 12 + MySQL/MariaDB), supporting the three-role workspace (**Administrator**, **Clinic Staff**, **Patient**), **Google OAuth 2.0**, **Gemini AI Appointment Automation**, and the **3-Layer Doctor Availability Engine**.

---

## Visual Diagram

![Clinic Appointment IMS Entity-Relationship Diagram](erd.png)

---

## Mermaid ERD Source (`docs/erd.mmd`)

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string google_id UK "nullable"
        string avatar "nullable"
        timestamp email_verified_at "nullable"
        string password
        string role "admin | staff | patient (default: staff)"
        string remember_token "nullable"
        timestamp created_at
        timestamp updated_at
    }

    PATIENTS {
        bigint id PK
        bigint user_id FK "nullable, unique -> users(id) ON DELETE SET NULL"
        string patient_code UK "Auto-generated (e.g. PAT-0001)"
        string first_name
        string last_name
        date date_of_birth
        string sex "Male | Female | Prefer not to say"
        string contact_number
        string email UK "nullable"
        text address
        string emergency_contact_name "nullable"
        string emergency_contact_number "nullable"
        timestamp created_at
        timestamp updated_at
    }

    DOCTORS {
        bigint id PK
        string name UK
        string specialty
        string display_name UK
        smallint slot_duration_minutes "default: 30"
        boolean is_active "default: true"
        text bio "nullable"
        timestamp created_at
        timestamp updated_at
    }

    DOCTOR_SCHEDULES {
        bigint id PK
        bigint doctor_id FK "REFERENCES doctors(id) ON DELETE CASCADE"
        tinyint day_of_week "0=Sun .. 6=Sat (unique with doctor_id)"
        time start_time "default: 08:00:00"
        time end_time "default: 17:00:00"
        boolean is_available "default: true"
        timestamp created_at
        timestamp updated_at
    }

    DOCTOR_UNAVAILABILITIES {
        bigint id PK
        bigint doctor_id FK "REFERENCES doctors(id) ON DELETE CASCADE"
        date unavailable_date
        time start_time "nullable (null = full day)"
        time end_time "nullable (null = full day)"
        string reason "nullable"
        timestamp created_at
        timestamp updated_at
    }

    APPOINTMENTS {
        bigint id PK
        string appointment_code UK "Auto-generated (e.g. APT-0001)"
        bigint patient_id FK "REFERENCES patients(id) ON DELETE RESTRICT"
        bigint doctor_id FK "nullable -> doctors(id) ON DELETE SET NULL"
        date appointment_date
        time appointment_time
        string doctor_name
        string reason_for_visit
        string status "Pending | Approved | Completed | Cancelled"
        string urgency "normal | high (default: normal)"
        string booked_via "staff | patient_manual | patient_ai"
        text notes "nullable"
        text ai_prompt "nullable"
        timestamp created_at
        timestamp updated_at
    }

    USERS ||--o| PATIENTS : "links portal account (ON DELETE SET NULL)"
    PATIENTS ||--o{ APPOINTMENTS : "books visits (ON DELETE RESTRICT)"
    DOCTORS ||--o{ DOCTOR_SCHEDULES : "defines weekly duty (ON DELETE CASCADE)"
    DOCTORS ||--o{ DOCTOR_UNAVAILABILITIES : "blocks leave/hours (ON DELETE CASCADE)"
    DOCTORS ||--o{ APPOINTMENTS : "assigned provider (ON DELETE SET NULL)"
```

---

## Entity & Relationship Summary

| Relationship | Cardinality | Foreign Key & Referential Action | Purpose |
| :--- | :--- | :--- | :--- |
| `users` → `patients` | `1 : 0..1` | `patients.user_id` (`ON DELETE SET NULL`) | Connects self-registered or Google OAuth patient accounts to their clinical record while preserving walk-in patients without portal logins. |
| `patients` → `appointments` | `1 : 0..*` | `appointments.patient_id` (`ON DELETE RESTRICT`) | Prevents deleting a patient record that has existing appointment history. |
| `doctors` → `doctor_schedules` | `1 : 0..7` | `doctor_schedules.doctor_id` (`ON DELETE CASCADE`) | Stores recurring weekly duty windows (`day_of_week`, `start_time`, `end_time`) per doctor. |
| `doctors` → `doctor_unavailabilities` | `1 : 0..*` | `doctor_unavailabilities.doctor_id` (`ON DELETE CASCADE`) | Stores full-day or partial-hour leave/block overrides for specific dates. |
| `doctors` → `appointments` | `1 : 0..*` | `appointments.doctor_id` (`ON DELETE SET NULL`) | Links appointments to structured doctor availability while retaining `doctor_name` for historical audit logs. |
