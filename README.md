# HEAL — Hospital Management System

**HEAL** is a full-stack, role-based web application built with **Laravel**, **Jetstream**, **Fortify**, **Sanctum**, and **Tailwind CSS** to streamline hospital operations, clinical workflows, and patient care. It provides dedicated portals and management workflows for **Administrators**, **Doctors**, **Nurses**, **Patients**, and **Hospital Staff**.

## Live Demo

**Try it here:** _link added after deployment_ (free hosting, so the first load after a quiet period can take up to a minute while the server wakes up)

| Role | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@healandsmile.com` | `Admin@123` |
| Doctor | `doctor@healandsmile.com` | `Doctor@123` |
| Patient | `patient@healandsmile.com` | `Patient@123` |
| Nurse | `nurse@healandsmile.com` | `Nurse@123` |
| Staff | `staff@healandsmile.com` | `Staff@123` |

**Suggested walkthrough:** log in as the patient and book an appointment, approve it as the admin, mark the visit as done on both sides, issue a prescription and order a lab test as the doctor, then complete the test and upload a PDF report as staff. The patient can then download the report.

---

## Table of Contents
- [Overview](#overview)
- [Tech Stack & Architecture](#tech-stack--architecture)
- [User Roles & Core Features](#user-roles--core-features)
  - [Administrator](#administrator)
  - [Doctor](#doctor)
  - [Patient](#patient)
  - [Nurse & Staff](#nurse--staff)
  - [Public & Authentication](#public--authentication)
- [Database Schema & Models](#database-schema--models)
- [Repository & Directory Structure](#repository-structure)
- [Prerequisites](#prerequisites)
- [Installation & Setup](#installation--setup)
- [Testing](#testing)
- [Run with Docker](#run-with-docker)
- [Deployment](#deployment)

---

## Overview

HEAL centralizes patient appointments, medical histories, prescriptions, laboratory/diagnostic tests, and multi-role user administration into a unified Laravel MVC architecture. Built atop Laravel Jetstream and Fortify, the platform supports two-factor authentication (2FA), browser session management, API token permissions via Laravel Sanctum, and custom role-specific onboarding.

---

## Tech Stack & Architecture

* **Backend Framework:** Laravel (PHP) with MVC architecture (`app/Http/Controllers`, `app/Models`, `routes/web.php`, `routes/api.php`)
* **Authentication & Security:** Laravel Fortify, Laravel Jetstream, Laravel Sanctum, Custom Authentication (`CustomAuthController`), and Role Middleware (`AdminMiddleware`)
* **Frontend & Styling:** Blade Templating Engine (`resources/views`), Tailwind CSS (`tailwind.config.js`), PostCSS (`postcss.config.js`), and Vite (`vite.config.js`)
* **Database & Migrations:** Relational database schema managed via Laravel Migrations (`database/migrations`) and Seeders (`database/seeders`)
* **Testing Suite:** PHPUnit (`phpunit.xml`, `tests/Feature`, `tests/Unit`)

---

## User Roles & Core Features

### Administrator
Managed via `AdminController.php` and `AdminMiddleware.php`:
* **Admin Dashboard (`admin/dashboard.blade.php`):** System-wide overview of users, appointments, and hospital operations.
* **User Management (`admin/users/index.blade.php`, `admin/users/create.blade.php`):** Create, view, and manage accounts across all hospital roles (Doctors, Nurses, Staff, Patients, and Admins).
* **Appointment Scheduling & Requests (`admin/appointment-requests.blade.php`, `admin/create-appointment.blade.php`):** Review incoming patient appointment requests and schedule confirmed appointments.

### Doctor
Managed via `DoctorController.php`, `AppointmentController.php`, `MedicalHistoryController.php`, `MedicalTestController.php`, and `TestController.php`:
* **Doctor Dashboard & Profile (`doctor/dashboard.blade.php`, `doctor/edit-profile.blade.php`):** Manage clinical schedules and professional profile details.
* **Appointment Management (`doctor/appointments.blade.php`):** View and manage scheduled patient consultations.
* **Patient Medical History (`doctor/medical-history/show.blade.php`):** Review patient clinical backgrounds and historical records.
* **Prescriptions (`doctor/prescriptions/create.blade.php`):** Issue digital prescriptions linked to patient consultations.
* **Diagnostic & Medical Tests (`doctor/medical-test/*`, `doctor/tests/*`):** Order diagnostic tests, review test records, and inspect patient lab results.

### Patient
Managed via `PatientController.php`, `AppointmentController.php`, `MedicalHistoryController.php`, `MedicalTestController.php`, and `TestController.php`:
* **Patient Dashboard & Profile (`patient/dashboard.blade.php`, `patient/edit-profile.blade.php`):** Personalized health portal and profile editor.
* **Appointment Booking (`patient/book-appointment.blade.php`, `patient/appointments.blade.php`):** Submit appointment requests and track upcoming or past visits.
* **Medical History & Printable Records (`patient/medical-history/show.blade.php`, `edit.blade.php`, `printable.blade.php`):** View, update, and print comprehensive personal medical history summaries.
* **Prescriptions & Test Results (`patient/prescriptions/show.blade.php`, `patient/medical-test/*`, `patient/tests/*`):** Access issued prescriptions and view diagnostic test outcomes.

### Nurse & Staff
Managed via `NurseController.php`, `StaffController.php`, `MedicalTestController.php`, and `TestController.php`:
* **Nurse Portal (`nurse/dashboard.blade.php`, `nurse/edit-profile.blade.php`):** Role-specific dashboard and profile management for nursing personnel.
* **Staff Portal & Test Processing (`staff/dashboard.blade.php`, `staff/edit-profile.blade.php`, `staff/medical-test/index.blade.php`, `staff/tests/index.blade.php`):** Manage staff profiles and oversee diagnostic/laboratory test queues.

### Public & Authentication
Managed via `HomeController.php`, `CustomAuthController.php`, and Laravel Fortify/Jetstream:
* **Public Information Pages:** Landing page (`welcome.blade.php`), Home (`home.blade.php`), About (`about.blade.php`), Services (`services.blade.php`), Contact (`contact.blade.php`), Privacy Policy (`policy.blade.php`), and Terms of Service (`terms.blade.php`).
* **Authentication & Account Security:** Standard and custom login/registration (`auth/custom-login.blade.php`, `auth/custom-register.blade.php`), password resets, email verification, two-factor authentication (`auth/two-factor-challenge.blade.php`), browser session logout, and Sanctum API token management (`api/api-token-manager.blade.php`).

---

## Database Schema & Models

The application defines **11 Eloquent Models** (`app/Models/`) backed by **17 database migrations** (`database/migrations/`):

| Model | Database Table | Purpose |
| :--- | :--- | :--- |
| `User` | `users` | Core authentication entity extended with hospital role fields and 2FA columns |
| `DoctorProfile` | `doctor_profiles` | Stores doctor-specific credentials, specialization, and profile metadata |
| `PatientProfile` | `patient_profiles` | Stores patient demographic and clinical profile metadata |
| `NurseProfile` | `nurse_profiles` | Stores nursing staff credentials and department details |
| `StaffProfile` | `staff_profiles` | Stores general hospital staff profile data |
| `Appointment` | `appointments` | Confirmed appointments linking patients and doctors |
| `AppointmentRequest` | `appointment_requests` | Pending appointment bookings awaiting review/approval |
| `Prescription` | `prescriptions` | Medications and treatment instructions prescribed by doctors |
| `MedicalHistory` | `medical_histories` | Longitudinal patient health conditions, allergies, and clinical notes |
| `Test` | `tests` | Laboratory and diagnostic test orders, statuses, and results |
| `ContactMessage` | `contact_messages` | Messages sent from the public contact page, readable by admins |

Additional system tables include `cache`, `jobs`, and `personal_access_tokens` (Laravel Sanctum).

---

## Repository Structure

```text
HEAL-hospital-management-system-main/
├── app/
│   ├── Actions/
│   │   ├── Fortify/                 # User creation, password validation/reset, profile updates
│   │   └── Jetstream/               # Account deletion action
│   ├── Console/Commands/            # Custom Artisan commands (FixMigrationCommand.php)
│   ├── Http/
│   │   ├── Controllers/             # Admin, Appointment, Doctor, MedicalHistory, MedicalTest, Nurse, Patient, Staff, Test, CustomAuth
│   │   └── Middleware/              # AdminMiddleware.php for role-based route protection
│   ├── Models/                      # Eloquent models (User, Profiles, Appointment, Prescription, MedicalHistory, Test)
│   ├── Providers/                   # App, Fortify, and Jetstream service providers
│   └── View/Components/             # AppLayout and GuestLayout Blade components
├── bootstrap/                       # Application bootstrapping and service provider registration
├── config/                          # Configuration for app, auth, database, fortify, jetstream, sanctum, session, etc.
├── database/
│   ├── factories/                   # Model factories (UserFactory.php)
│   ├── migrations/                  # Schema definitions for users, profiles, appointments, prescriptions, medical histories, tests
│   └── seeders/                     # DatabaseSeeder.php and AdminUserSeeder.php
├── public/                          # Public entry point (index.php), .htaccess, robots.txt
├── resources/
│   ├── css/                         # Tailwind CSS entry (app.css)
│   ├── js/                          # Frontend JavaScript entry (app.js, bootstrap.js)
│   ├── markdown/                    # Legal markdown documents (policy.md, terms.md)
│   └── views/
│       ├── admin/                   # Admin dashboard, user management, appointment requests
│       ├── api/                     # Sanctum API token manager views
│       ├── auth/                    # Login, register, custom auth, 2FA, password reset, email verification
│       ├── components/              # Reusable Jetstream & UI Blade components
│       ├── doctor/                  # Doctor dashboard, appointments, medical history, prescriptions, tests
│       ├── emails/                  # Email templates (team-invitation.blade.php)
│       ├── layouts/                 # Master layouts (app.blade.php, guest.blade.php, main.blade.php)
│       ├── nurse/                   # Nurse dashboard and profile views
│       ├── patient/                 # Patient dashboard, booking, printable medical history, prescriptions, tests
│       ├── profile/                 # User security, 2FA, password, and session management views
│       └── staff/                   # Staff dashboard, profile, and test management views
├── routes/
│   ├── api.php                      # API routes
│   ├── console.php                  # Artisan console routes
│   └── web.php                      # Web routes for public, auth, and role-based portals
├── storage/                         # Application logs, framework cache, sessions, and file storage
├── tests/
│   ├── Feature/                     # Feature tests for auth, 2FA, registration, profile, and API tokens
│   └── Unit/                        # Unit test suite
├── artisan                          # Laravel CLI executable
├── composer.json                    # PHP dependencies
├── package.json                     # Node.js / frontend dependencies
├── phpunit.xml                      # PHPUnit configuration
├── tailwind.config.js               # Tailwind CSS configuration
└── vite.config.js                   # Vite asset bundler configuration
```

---

## Prerequisites

Ensure your development environment meets the following requirements:
* **PHP** >= 8.2 (with BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, and XML extensions)
* **Composer** (PHP dependency manager)
* **Node.js & NPM** (for compiling Tailwind CSS and Vite assets)
* **Database Server** (MySQL, MariaDB, PostgreSQL, or SQLite)

---

## Installation & Setup

1. **Clone the Repository**
   ```bash
   git clone <repository-url>
   cd HEAL-hospital-management-system-main
   ```

2. **Install Backend & Frontend Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment Variables**
   Copy the example environment file and generate an application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update the database credentials (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) inside `.env`.

4. **Run Database Migrations & Seeders**
   Create the database tables and load the demo accounts and sample data (`DemoDataSeeder`):
   ```bash
   php artisan migrate --seed
   ```

5. **Link Storage & Build Frontend Assets**
   ```bash
   php artisan storage:link
   npm run build
   ```
   *(For active development with hot-reloading, run `npm run dev` instead.)*

6. **Start the Development Server**
   ```bash
   php artisan serve
   ```
   Access the application in your browser at `http://127.0.0.1:8000`.

---

## Testing

The repository includes feature and unit tests covering authentication, registration, profile updates, two-factor authentication, browser sessions, API token permissions, and an end-to-end hospital workflow test (`tests/Feature/HospitalWorkflowTest.php`: booking, approval, prescriptions, lab tests and report downloads, profiles, medical history, role access and the contact form):

```bash
php artisan test
```

---

## Run with Docker

Runs the production image with PostgreSQL, the same setup as the live demo:

```bash
docker compose up --build
```

Then open `http://localhost:8080` and log in with any demo account above.

---

## Deployment

The live demo runs on Render's free web service (Docker) with a free PostgreSQL database on Neon. Step-by-step instructions are in [DEPLOYMENT.md](DEPLOYMENT.md).

---

## License

Released under the [MIT license](https://opensource.org/licenses/MIT).
