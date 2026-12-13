<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\AppointmentRequest;
use App\Models\Test as MedicalTest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * End-to-end checks of the main hospital workflows for every role.
 */
class HospitalWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $type, array $attrs = []): User
    {
        return User::factory()->create(array_merge([
            'user_type' => $type,
            'age' => 30,
            'contact_no' => '01700000000',
            'gender' => 'male',
            'birth_date' => '1995-01-01',
        ], $attrs));
    }

    public function test_public_pages_load(): void
    {
        foreach (['/', '/about', '/services', '/contact', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_each_role_can_log_in_and_open_dashboard(): void
    {
        $map = [
            'admin' => '/admin/dashboard',
            'doctor' => '/doctor/dashboard',
            'patient' => '/patient/dashboard',
            'nurse' => '/nurse/dashboard',
            'staff' => '/staff/dashboard',
        ];

        foreach ($map as $type => $dashboard) {
            $user = $this->makeUser($type);
            $response = $this->post('/login', ['email' => $user->email, 'password' => 'password']);
            $response->assertRedirect();
            $this->followingRedirects()->get($dashboard)->assertOk();
            $this->post('/logout');
        }
    }

    public function test_role_pages_load(): void
    {
        $admin = $this->makeUser('admin');
        $doctor = $this->makeUser('doctor');
        $patient = $this->makeUser('patient');
        $nurse = $this->makeUser('nurse');
        $staff = $this->makeUser('staff');

        $pages = [
            [$admin, ['/admin/dashboard', '/admin/users', '/admin/users/create', "/admin/users/{$patient->id}/edit", '/admin/appointments/create', '/admin/appointment-requests', '/dashboard']],
            [$doctor, ['/doctor/dashboard', '/doctor/profile/edit', '/doctor/appointments', '/doctor/medical-tests', "/doctor/medical-history/{$patient->id}", "/doctor/medical-tests/{$patient->id}/create"]],
            [$patient, ['/patient/dashboard', '/patient/profile/edit', '/patient/appointments', '/patient/book-appointment', '/patient/medical-history', '/patient/medical-history/edit', '/patient/medical-tests']],
            [$nurse, ['/nurse/dashboard', '/nurse/profile/edit']],
            [$staff, ['/staff/dashboard', '/staff/profile/edit', '/staff/medical-tests']],
        ];

        foreach ($pages as [$user, $urls]) {
            foreach ($urls as $url) {
                $this->actingAs($user)->get($url)->assertOk();
            }
        }
    }

    public function test_full_appointment_prescription_and_test_flow(): void
    {
        Storage::fake('public');

        $admin = $this->makeUser('admin');
        $doctor = $this->makeUser('doctor');
        $patient = $this->makeUser('patient');
        $staff = $this->makeUser('staff');

        // Patient requests an appointment for today.
        $this->actingAs($patient)->post('/patient/appointment-request', [
            'doctor_id' => $doctor->id,
            'preferred_date' => now()->addDay()->toDateString(),
            'preferred_time' => '10:30',
            'reason' => 'Headache',
        ])->assertRedirect(route('patient.appointments'));

        $request = AppointmentRequest::firstOrFail();
        $this->actingAs($patient)->get('/patient/appointments')->assertOk()->assertSee('Headache');
        $this->actingAs($admin)->get('/admin/appointment-requests')->assertOk()->assertSee($patient->name);

        // Admin approves it.
        $this->actingAs($admin)->post("/admin/appointment-requests/{$request->id}/approve", ['admin_notes' => 'ok'])
            ->assertRedirect();
        $this->assertSame('approved', $request->fresh()->status);
        $this->assertSame($admin->id, (int) $request->fresh()->processed_by);

        $appointment = Appointment::firstOrFail();
        $this->actingAs($doctor)->get('/doctor/appointments')->assertOk()->assertSee($patient->name);
        $this->actingAs($patient)->get('/patient/appointments')->assertOk();

        // Both sides confirm the visit, doctor prescribes.
        $this->actingAs($patient)->post("/patient/appointments/{$appointment->id}/attended")->assertRedirect();
        $this->actingAs($doctor)->post("/doctor/appointments/{$appointment->id}/visited")->assertRedirect();
        $this->assertTrue($appointment->fresh()->isCompleted());

        $this->actingAs($doctor)->get("/doctor/prescriptions/create/{$appointment->id}")->assertOk();
        $this->actingAs($doctor)->post("/doctor/prescriptions/store/{$appointment->id}", [
            'diagnosis' => 'Migraine',
            'notes' => 'Rest',
        ])->assertRedirect(route('doctor.appointments'));

        $this->actingAs($patient)->get("/patient/prescriptions/{$appointment->id}")->assertOk()->assertSee('Migraine');
        $this->actingAs($doctor)->get('/doctor/appointments')->assertOk();

        // Doctor orders a test, staff completes it and uploads a report.
        $this->actingAs($doctor)->post('/doctor/medical-tests', [
            'patient_id' => $patient->id,
            'test_name' => 'CBC',
            'test_description' => 'Blood count',
        ])->assertRedirect();
        $test = MedicalTest::firstOrFail();

        $this->actingAs($staff)->get('/staff/medical-tests')->assertOk()->assertSee('CBC');
        $this->actingAs($staff)->post("/staff/medical-tests/{$test->id}/confirm")->assertRedirect();
        $this->actingAs($staff)->post("/staff/medical-tests/{$test->id}/upload-report", [
            'report_file' => UploadedFile::fake()->create('report.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $test->refresh();
        $this->assertSame('completed', $test->status);
        $this->assertNotNull($test->report_file_path);
        Storage::disk('public')->assertExists($test->report_file_path);

        $this->actingAs($doctor)->get('/doctor/medical-tests')->assertOk()->assertSee('CBC');
        $this->actingAs($doctor)->get("/doctor/medical-tests/{$test->id}")->assertOk();
        $this->actingAs($doctor)->get("/doctor/medical-tests/{$test->id}/download-report")->assertOk();

        $this->actingAs($patient)->get('/patient/medical-tests')->assertOk()->assertSee('CBC');
        $this->actingAs($patient)->get("/patient/medical-tests/{$test->id}")->assertOk();
        $this->actingAs($patient)->get("/patient/medical-tests/{$test->id}/direct-download")->assertOk();
    }

    public function test_admin_can_reject_request(): void
    {
        $admin = $this->makeUser('admin');
        $doctor = $this->makeUser('doctor');
        $patient = $this->makeUser('patient');

        $request = AppointmentRequest::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'preferred_date' => now()->addDay()->toDateString(),
            'preferred_time' => '09:00',
            'reason' => 'Checkup',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->post("/admin/appointment-requests/{$request->id}/reject", ['admin_notes' => 'Doctor unavailable'])
            ->assertRedirect();
        $request->refresh();
        $this->assertSame('rejected', $request->status);
        $this->assertNotNull($request->rejected_at);
    }

    public function test_admin_can_create_edit_and_delete_users_and_appointments(): void
    {
        $admin = $this->makeUser('admin');
        $doctor = $this->makeUser('doctor');
        $patient = $this->makeUser('patient');

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'New Nurse',
            'email' => 'nurse.new@example.com',
            'password' => 'Secret@123',
            'password_confirmation' => 'Secret@123',
            'age' => 28,
            'contact_no' => '0123',
            'gender' => 'female',
            'birth_date' => '1997-02-02',
            'user_type' => 'nurse',
        ])->assertRedirect(route('admin.users'));

        $nurse = User::where('email', 'nurse.new@example.com')->firstOrFail();

        $this->actingAs($admin)->put("/admin/users/{$nurse->id}", [
            'name' => 'Edited Nurse',
            'email' => 'nurse.new@example.com',
            'age' => 29,
            'contact_no' => '0123',
            'gender' => 'female',
            'birth_date' => '1997-02-02',
            'user_type' => 'nurse',
        ])->assertRedirect(route('admin.users'));
        $this->assertSame('Edited Nurse', $nurse->fresh()->name);

        $this->actingAs($admin)->delete("/admin/users/{$nurse->id}")->assertRedirect(route('admin.users'));
        $this->assertNull(User::find($nurse->id));

        $this->actingAs($admin)->post('/admin/appointments', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => now()->addDays(2)->toDateString(),
            'appointment_time' => '11:00',
            'reason' => 'Follow up',
        ])->assertRedirect();
        $this->assertSame(1, Appointment::count());
        $this->actingAs($patient)->get('/patient/appointments')->assertOk();
        $this->actingAs($doctor)->get('/doctor/appointments')->assertOk();
    }

    public function test_profiles_save_every_field(): void
    {
        $doctor = $this->makeUser('doctor');
        $this->actingAs($doctor)->put('/doctor/profile', [
            'name' => $doctor->name, 'email' => $doctor->email,
            'specialization' => 'Cardiology', 'department' => 'Heart',
            'license_number' => 'LIC-1', 'years_of_experience' => 10,
            'bio' => 'Doctor bio', 'available_days' => 'Sun-Thu',
        ])->assertRedirect();
        $p = $doctor->fresh()->doctorProfile;
        $this->assertSame('Cardiology', $p->specialization);
        $this->assertSame('LIC-1', $p->license_number);
        $this->assertSame('Doctor bio', $p->bio);

        $patient = $this->makeUser('patient');
        $this->actingAs($patient)->put('/patient/profile', [
            'name' => $patient->name, 'email' => $patient->email,
            'blood_group' => 'O+', 'emergency_contact' => 'Mom', 'emergency_phone' => '0111',
            'allergies' => 'Peanuts', 'insurance_provider' => 'MetLife',
        ])->assertRedirect();
        $p = $patient->fresh()->patientProfile;
        $this->assertSame('O+', $p->blood_group);
        $this->assertSame('Mom', $p->emergency_contact);
        $this->assertSame('Peanuts', $p->allergies);

        $nurse = $this->makeUser('nurse');
        $this->actingAs($nurse)->put('/nurse/profile', [
            'name' => $nurse->name, 'email' => $nurse->email,
            'license_number' => 'N-1', 'department' => 'ICU', 'shift_preference' => 'night',
        ])->assertRedirect();
        $p = $nurse->fresh()->nurseProfile;
        $this->assertSame('N-1', $p->license_number);
        $this->assertSame('night', $p->shift_preference);

        $staff = $this->makeUser('staff');
        $this->actingAs($staff)->put('/staff/profile', [
            'name' => $staff->name, 'email' => $staff->email,
            'employee_id' => 'E-1', 'department' => 'Lab', 'position' => 'Technician',
        ])->assertRedirect();
        $p = $staff->fresh()->staffProfile;
        $this->assertSame('E-1', $p->employee_id);
        $this->assertSame('Technician', $p->position);

        foreach ([[$doctor, '/doctor/dashboard'], [$patient, '/patient/dashboard'], [$nurse, '/nurse/dashboard'], [$staff, '/staff/dashboard']] as [$u, $url]) {
            $this->actingAs($u->fresh())->get($url)->assertOk();
        }
    }

    public function test_patient_medical_history_with_file(): void
    {
        Storage::fake('public');
        $patient = $this->makeUser('patient');
        $doctor = $this->makeUser('doctor');

        $this->actingAs($patient)->post('/patient/medical-history', [
            'chief_complaint' => 'Back pain',
            'allergies' => 'Dust',
            'medical_file' => UploadedFile::fake()->create('xray.pdf', 50, 'application/pdf'),
        ])->assertRedirect(route('patient.medical-history.show'));

        $patient = $patient->fresh();
        $this->actingAs($patient)->get('/patient/medical-history')->assertOk()->assertSee('Back pain');
        $this->actingAs($patient)->get('/patient/medical-history/printable')->assertOk();
        $this->actingAs($patient)->get('/patient/medical-history/download-file')->assertOk();

        $this->actingAs($doctor)->get("/doctor/medical-history/{$patient->id}")->assertOk()->assertSee('Back pain');
        $this->actingAs($doctor)->get("/doctor/medical-history/{$patient->id}/printable")->assertOk();
        $this->actingAs($doctor)->get("/doctor/medical-history/{$patient->id}/download-file")->assertOk();
    }

    public function test_roles_cannot_open_other_role_areas(): void
    {
        $patient = $this->makeUser('patient');
        $this->actingAs($patient)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($patient)->get('/doctor/appointments')->assertForbidden();
        $this->actingAs($patient)->get('/staff/medical-tests')->assertForbidden();
    }

    public function test_public_registration_cannot_create_admin(): void
    {
        $this->post('/register', [
            'name' => 'Sneaky', 'email' => 'sneaky@example.com',
            'password' => 'Secret@123', 'password_confirmation' => 'Secret@123',
            'age' => 30, 'contact_no' => '0', 'gender' => 'male', 'birth_date' => '1990-01-01',
            'user_type' => 'admin',
        ]);
        $this->assertNull(User::where('email', 'sneaky@example.com')->where('user_type', 'admin')->first());
    }

    public function test_contact_form_saves_message_and_admin_can_read_it(): void
    {
        $this->post('/contact', [
            'first_name' => 'Ada', 'last_name' => 'Lovelace', 'email' => 'ada@example.com',
            'subject' => 'demo', 'message' => 'Please show me a demo', 'newsletter' => 'on',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contact_messages', ['email' => 'ada@example.com', 'newsletter' => true]);

        $admin = $this->makeUser('admin');
        $this->actingAs($admin)->get('/admin/messages')->assertOk()->assertSee('Please show me a demo');
        $this->get('/terms-of-service')->assertOk();
        $this->get('/privacy-policy')->assertOk();
    }
}
