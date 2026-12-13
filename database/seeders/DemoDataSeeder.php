<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AppointmentRequest;
use App\Models\MedicalHistory;
use App\Models\Prescription;
use App\Models\Test;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo data for the live preview: one account per role (same logins as
 * AdminUserSeeder) plus a few doctors, patients, appointments, prescriptions
 * and lab tests so every screen has something to show.
 *
 * Doctor names are stored without the "Dr." prefix because the views add it.
 *
 * Safe to run more than once: accounts are matched by email, and the sample
 * records are only created when the demo patient has none yet.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $account = function (string $email, array $attrs): User {
            $user = User::firstOrNew(['email' => $email]);
            if (!$user->exists) {
                $user->fill($attrs);
                $user->password = Hash::make($attrs['password']);
                $user->email_verified_at = now();
                $user->save();
            }
            return $user;
        };

        $admin = $account('admin@healandsmile.com', ['name' => 'Admin User', 'password' => 'Admin@123', 'user_type' => 'admin', 'age' => 35, 'contact_no' => '+1-555-000-0001', 'gender' => 'male', 'birth_date' => '1989-01-01']);
        $doctor = $account('doctor@healandsmile.com', ['name' => 'Sarah Johnson', 'password' => 'Doctor@123', 'user_type' => 'doctor', 'age' => 42, 'contact_no' => '+1-555-000-0002', 'gender' => 'female', 'birth_date' => '1982-05-15']);
        $patient = $account('patient@healandsmile.com', ['name' => 'John Doe', 'password' => 'Patient@123', 'user_type' => 'patient', 'age' => 28, 'contact_no' => '+1-555-000-0003', 'gender' => 'male', 'birth_date' => '1996-09-20']);
        $nurse = $account('nurse@healandsmile.com', ['name' => 'Maria Garcia', 'password' => 'Nurse@123', 'user_type' => 'nurse', 'age' => 30, 'contact_no' => '+1-555-000-0004', 'gender' => 'female', 'birth_date' => '1994-12-03']);
        $staff = $account('staff@healandsmile.com', ['name' => 'Michael Chen', 'password' => 'Staff@123', 'user_type' => 'staff', 'age' => 26, 'contact_no' => '+1-555-000-0005', 'gender' => 'male', 'birth_date' => '1998-03-12']);

        $doctor2 = $account('dr.rahman@healandsmile.com', ['name' => 'Arif Rahman', 'password' => 'Doctor@123', 'user_type' => 'doctor', 'age' => 50, 'contact_no' => '+1-555-000-0006', 'gender' => 'male', 'birth_date' => '1975-02-10']);
        $doctor3 = $account('dr.lee@healandsmile.com', ['name' => 'Emily Lee', 'password' => 'Doctor@123', 'user_type' => 'doctor', 'age' => 38, 'contact_no' => '+1-555-000-0007', 'gender' => 'female', 'birth_date' => '1987-07-21']);
        $patient2 = $account('jane.smith@healandsmile.com', ['name' => 'Jane Smith', 'password' => 'Patient@123', 'user_type' => 'patient', 'age' => 34, 'contact_no' => '+1-555-000-0008', 'gender' => 'female', 'birth_date' => '1991-04-02']);

        $doctor->doctorProfile()->updateOrCreate(['user_id' => $doctor->id], [
            'designation' => 'Senior Consultant', 'department' => 'Cardiology', 'specialization' => 'Cardiologist',
            'visiting_fee' => 800, 'consultation_fee' => 800, 'checkup_time' => '10:00 AM - 2:00 PM',
            'license_number' => 'MD-2010-4471', 'years_of_experience' => 15,
            'qualifications' => 'MBBS, MD (Cardiology), FACC',
            'bio' => 'Cardiologist focused on preventive heart care and hypertension management.',
            'available_days' => 'Sunday - Thursday', 'available_hours' => '10:00 AM - 2:00 PM',
        ]);
        $doctor2->doctorProfile()->updateOrCreate(['user_id' => $doctor2->id], [
            'designation' => 'Professor', 'department' => 'Neurology', 'specialization' => 'Neurologist',
            'visiting_fee' => 1200, 'consultation_fee' => 1200, 'checkup_time' => '4:00 PM - 8:00 PM',
            'license_number' => 'MD-1999-1180', 'years_of_experience' => 24,
            'qualifications' => 'MBBS, FCPS (Neurology)', 'available_days' => 'Saturday - Wednesday', 'available_hours' => '4:00 PM - 8:00 PM',
        ]);
        $doctor3->doctorProfile()->updateOrCreate(['user_id' => $doctor3->id], [
            'designation' => 'Consultant', 'department' => 'Pediatrics', 'specialization' => 'Pediatrician',
            'visiting_fee' => 600, 'consultation_fee' => 600, 'checkup_time' => '9:00 AM - 1:00 PM',
            'license_number' => 'MD-2012-5520', 'years_of_experience' => 11,
            'qualifications' => 'MBBS, DCH', 'available_days' => 'Sunday - Thursday', 'available_hours' => '9:00 AM - 1:00 PM',
        ]);

        foreach ([[$patient, 'O+', 'Penicillin'], [$patient2, 'A-', 'None known']] as [$p, $blood, $allergies]) {
            $p->patientProfile()->updateOrCreate(['user_id' => $p->id], [
                'address' => '221B Baker Street, Dhaka', 'blood_group' => $blood,
                'emergency_contact' => 'Family member', 'emergency_phone' => '+1-555-100-0000',
                'allergies' => $allergies, 'insurance_provider' => 'MetLife', 'insurance_number' => 'ML-' . $p->id . '-2026',
            ]);
        }

        $nurse->nurseProfile()->updateOrCreate(['user_id' => $nurse->id], [
            'license_number' => 'RN-55821', 'specialization' => 'Critical Care', 'years_of_experience' => 7,
            'department' => 'ICU', 'shift_preference' => 'rotating', 'certifications' => 'BLS, ACLS',
            'bio' => 'ICU nurse with seven years of critical care experience.',
        ]);

        $staff->staffProfile()->updateOrCreate(['user_id' => $staff->id], [
            'employee_id' => 'EMP-0042', 'department' => 'Laboratory', 'position' => 'Lab Technician',
            'hire_date' => '2023-02-01', 'work_schedule' => 'Mon - Fri, 9 AM - 5 PM', 'skills' => 'Phlebotomy, hematology analyzers',
        ]);

        if (Appointment::where('patient_id', $patient->id)->exists()) {
            return;
        }

        // A finished visit with a prescription and a completed lab test
        $past = now()->subDays(7)->toDateString();
        $done = Appointment::create([
            'patient_id' => $patient->id, 'doctor_id' => $doctor->id,
            'appointment_date' => $past, 'appointment_time' => $past . ' 10:30:00',
            'reason' => 'Chest discomfort after exercise', 'patient_attended' => true, 'doctor_visited' => true,
        ]);
        Prescription::create([
            'appointment_id' => $done->id, 'doctor_id' => $doctor->id, 'patient_id' => $patient->id,
            'diagnosis' => 'Mild stable angina. Blood pressure slightly high.',
            'revisit_date' => now()->addDays(21)->toDateString(),
            'advised_tests' => 'ECG, Lipid profile', 'therapy_type' => 'Lifestyle changes',
            'therapy_session' => '30 minutes walking daily',
            'notes' => 'Aspirin 75 mg once daily after lunch. Reduce salt intake.',
        ]);
        Test::create([
            'patient_id' => $patient->id, 'doctor_id' => $doctor->id, 'appointment_id' => $done->id,
            'test_name' => 'Lipid Profile', 'test_description' => 'Fasting lipid profile (12 hours fasting).',
            'status' => 'completed', 'completed_at' => now()->subDays(5), 'staff_id' => $staff->id,
        ]);
        Test::create([
            'patient_id' => $patient->id, 'doctor_id' => $doctor->id, 'appointment_id' => $done->id,
            'test_name' => 'ECG', 'test_description' => 'Resting 12-lead ECG.', 'status' => 'pending',
        ]);

        // Upcoming appointments
        $soon = now()->addDays(3)->toDateString();
        Appointment::create([
            'patient_id' => $patient->id, 'doctor_id' => $doctor->id,
            'appointment_date' => $soon, 'appointment_time' => $soon . ' 11:00:00',
            'reason' => 'Follow-up on test results',
        ]);
        Appointment::create([
            'patient_id' => $patient2->id, 'doctor_id' => $doctor->id,
            'appointment_date' => $soon, 'appointment_time' => $soon . ' 12:00:00',
            'reason' => 'Palpitations',
        ]);

        // A request waiting for admin approval
        $later = now()->addDays(5)->toDateString();
        AppointmentRequest::create([
            'patient_id' => $patient->id, 'doctor_id' => $doctor2->id,
            'preferred_date' => $later, 'preferred_time' => $later . ' 17:00:00',
            'reason' => 'Recurring headaches for two weeks', 'status' => 'pending',
        ]);

        MedicalHistory::create([
            'patient_id' => $patient->id,
            'chief_complaint' => 'Occasional chest discomfort during exercise.',
            'past_medical_history' => 'Seasonal asthma in childhood.',
            'family_medical_history' => 'Father has hypertension.',
            'social_history' => 'Non-smoker, office job, exercises twice a week.',
            'allergies' => 'Penicillin',
            'current_medications' => 'None',
            'last_updated_by_patient' => now()->subDays(8),
        ]);
    }
}
