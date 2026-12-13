# Changelog

All changes on the `fix/bugs-and-deployment` branch. Existing behaviour and structure were kept; every change is a targeted fix, a finished feature that was only half built, or deployment setup.

## Bug fixes

| File | What changed | Why |
| :--- | :--- | :--- |
| `database/migrations/2025_09_07_000000_add_missing_profile_columns.php` (new) | Adds the columns the profile forms already use: doctor (licence, experience, fee, qualifications, bio, availability), patient (emergency contact, allergies, insurance, ...), staff (employee ID, department, position, hire date, salary, schedule, skills, bio). Original migrations untouched. | Saving a doctor profile crashed with "no column named license_number"; patient, nurse and staff profiles looked saved but most fields were silently dropped. |
| `app/Models/PatientProfile.php`, `NurseProfile.php`, `StaffProfile.php` | Added the new fields to `$fillable` (and `hire_date` date cast for staff). | Same as above: Laravel was discarding the fields. |
| `app/Http/Controllers/StaffController.php` | Name/email/age fields are now optional on profile update, only sent fields are saved, and `work_schedule` is stored. | The staff profile form has no name/email inputs, so validation always failed and the profile could never be saved. |
| `resources/views/admin/users/edit.blade.php` (new) | Edit-user page (same design as "Add user"), password optional. | The "Edit" button on Manage Users crashed with "View [admin.users.edit] not found". |
| `app/Http/Controllers/AdminController.php` | Password confirmation is now checked when creating/editing users; an admin can no longer delete their own account. | The confirm-password field was ignored; self-deletion locked the admin out. |
| `app/Http/Controllers/MedicalTestController.php`, `app/Models/Test.php` | Test reports are read from and deleted on the `public` disk, the same disk they are uploaded to. | Laravel 11+ stores the default disk in `storage/app/private`, so every report download returned 404 "file could not be found". |
| `app/Http/Controllers/MedicalHistoryController.php` | File downloads go through `Storage::disk('public')`. | Works with any storage driver instead of a hard-coded path. |
| `app/Models/AppointmentRequest.php` | `processed_by` and `rejected_at` added to `$fillable`; `approvedBy()` uses `processed_by`. | Who processed a request and when it was rejected were never saved; "approved by" pointed at a column that does not exist. |
| `app/Http/Controllers/AppointmentController.php` | After approving/rejecting a request the admin returns to the requests page. ID comparisons are cast to int. | Approve/reject redirected to the generic Jetstream dashboard; strict `!==` checks can fail when a database driver returns IDs as strings. |
| `app/Http/Middleware/RoleMiddleware.php` (new), `bootstrap/app.php`, `routes/web.php` | New `role:` middleware applied to the doctor, patient, nurse and staff route groups. | Any logged-in user could open other roles' pages, e.g. a patient could open the staff test queue and mark tests completed. |
| `app/Http/Controllers/Auth/CustomAuthController.php`, `resources/views/auth/custom-register.blade.php` | Public registration no longer offers or accepts the Admin role. | Anyone could register as an admin and manage or delete every account. |
| `resources/views/contact.blade.php` | The form script targets the contact form by id. | The script grabbed the first `<form>` on the page, which for logged-in users is the navbar Logout form, so Logout did nothing on the Contact page. |
| `resources/views/doctor/appointments.blade.php`, `resources/views/admin/appointment-requests.blade.php` | Patient age and phone come from the user record. | They read non-existent profile fields and always showed "N/A". |
| `resources/views/auth/custom-login.blade.php`, `custom-register.blade.php` | "Forgot your password?", "Terms" and "Privacy Policy" link to real pages. | They were `href="#"` dead links. |
| `app/Http/Controllers/Auth/CustomAuthController.php` | Patients go straight to `/patient/dashboard` after login or sign-up. | They were sent to the generic `/dashboard`, which loaded a second page and redirected with JavaScript. |
| `tests/Feature/AuthenticationTest.php` | Expects the patient dashboard after login. | Matches the redirect above. |
| `tests/Feature/RegistrationTest.php` | Sends the fields the custom registration form requires. | The stock Jetstream test did not match the app's registration form and failed. |

## Finished features

| File | What changed | Why |
| :--- | :--- | :--- |
| `app/Http/Controllers/{Patient,Doctor,Nurse,Staff,Admin}Controller.php`, the matching `dashboard.blade.php` views | Dashboard cards, "Upcoming Appointments" and "Recent Activity" now show real data from the database. | All numbers (e.g. "24 patients", "4.8 rating", "+12% from last month") and activity items were hard-coded placeholders. |
| Same dashboard views | Quick-action buttons that had no target now link to the matching page (medical records, prescriptions, reports, settings); features that do not exist yet (billing, nurse tools, team directory, schedule) are shown as "Coming soon" and disabled. | The buttons did nothing when clicked. |
| `database/migrations/2025_09_07_000001_create_contact_messages_table.php`, `app/Models/ContactMessage.php`, `HomeController@submitContact`, `routes/web.php`, `resources/views/contact.blade.php` | Contact form saves messages (with validation, rate limiting, success message). | The form only showed an alert and threw the message away. |
| `AdminController@messages`, `resources/views/admin/messages.blade.php`, admin dashboard | New "Contact Messages" inbox for admins. | So the saved messages can be read. |
| `resources/views/admin/users/index.blade.php` | Shows error messages as well as success messages. | Needed for the self-delete guard. |
| `config/jetstream.php`, `resources/markdown/terms.md`, `policy.md` | Terms of Service and Privacy Policy pages enabled with real content. | They were Jetstream placeholders and not routed. |

## Demo data, tests and deployment

| File | What changed | Why |
| :--- | :--- | :--- |
| `database/seeders/DemoDataSeeder.php` (new), `DatabaseSeeder.php` | Demo accounts for every role (same logins as `AdminUserSeeder`), doctor/patient/nurse/staff profiles, appointments, a prescription, lab tests, a pending request and a medical history. Safe to run repeatedly. `DatabaseSeeder` now calls it. | Recruiters can log in and see a populated system. |
| `tests/Feature/HospitalWorkflowTest.php` (new) | 11 end-to-end tests covering every role's pages and the full booking, approval, prescription, lab-test and report flow. | Guards all the fixes above. `php artisan test`: 36 passed. |
| `Dockerfile`, `docker/start.sh`, `.dockerignore`, `docker-compose.yml` (new) | Production image (PHP 8.3 + Apache, Vite build), runs migrations and demo seed on start; local stack with PostgreSQL. | Free hosts that support Laravel run Docker. |
| `render.yaml`, `DEPLOYMENT.md` (new) | Render free web service blueprint (cookie sessions and file cache to keep database round trips low) and step-by-step guide using Neon's free PostgreSQL with a direct, non-pooled connection. | Render's own free database is deleted after 30 days; Neon's is not. |
| `bootstrap/app.php`, `app/Providers/AppServiceProvider.php`, `config/database.php` | Trust the host's proxy, force HTTPS links in production, `DB_SSLMODE` setting. | Without these, forms and links break behind Render's HTTPS proxy and Neon requires SSL. |
| `package-lock.json` (new) | Locks front-end dependency versions. | Reproducible builds. |
| `README.md` | Live demo section with demo logins, Docker and deployment sections, corrected model and migration counts and seeding notes; removed the default Laravel boilerplate at the bottom. | Recruiter-facing documentation. |

## Left as is (suggestions)

- `Heal` (an SQLite database file), `fix_migration.php` (empty) and `test_debug.php` in the repository root look like leftovers and could be deleted.
- `app/Http/Controllers/TestController.php` and the `resources/views/*/tests/` views are an older version of the lab-test feature that no route uses.
- `routes/web.php` registers the doctor route group twice; it is harmless.
