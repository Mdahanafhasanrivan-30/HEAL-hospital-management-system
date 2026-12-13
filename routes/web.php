<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\CustomAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\NurseController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AppointmentController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->middleware('throttle:5,1')->name('contact.submit');

// Custom Authentication Routes
Route::get('/login', [CustomAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [CustomAuthController::class, 'login']);
Route::get('/register', [CustomAuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [CustomAuthController::class, 'register']);
Route::post('/logout', [CustomAuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::get('/api/users/{type}', [AdminController::class, 'getUsersByType'])->name('admin.users.by-type');
    Route::get('/messages', [AdminController::class, 'messages'])->name('admin.messages');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('admin.appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('admin.appointments.store');
    Route::get('/appointment-requests', [AppointmentController::class, 'adminAppointmentRequests'])->name('admin.appointment-requests');
    Route::post('/appointment-requests/{id}/approve', [AppointmentController::class, 'approveAppointmentRequest'])->name('admin.appointment-requests.approve');
    Route::post('/appointment-requests/{id}/reject', [AppointmentController::class, 'rejectAppointmentRequest'])->name('admin.appointment-requests.reject');
});

// Doctor Routes
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->group(function () {
    Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('doctor.dashboard');
    Route::get('/profile/edit', [DoctorController::class, 'editProfile'])->name('doctor.profile.edit');
    Route::put('/profile', [DoctorController::class, 'updateProfile'])->name('doctor.profile.update');
    Route::get('/appointments', [AppointmentController::class, 'doctorAppointments'])->name('doctor.appointments');
    Route::post('/appointments/{appointment}/visited', [AppointmentController::class, 'markVisited'])->name('doctor.appointments.visited');
    Route::get('/prescriptions/create/{appointment}', [AppointmentController::class, 'createPrescription'])->name('doctor.prescriptions.create');
    Route::post('/prescriptions/store/{appointment}', [AppointmentController::class, 'storePrescription'])->name('doctor.prescriptions.store');
    
    // Medical History Routes for Doctor
    Route::get('/medical-history/{patient}', [\App\Http\Controllers\MedicalHistoryController::class, 'showForDoctor'])->name('doctor.medical-history.show');
    Route::get('/medical-history/{patient}/printable', [\App\Http\Controllers\MedicalHistoryController::class, 'showPrintableForDoctor'])->name('doctor.medical-history.printable');
    Route::get('/medical-history/{patient}/download-file', [\App\Http\Controllers\MedicalHistoryController::class, 'downloadFileForDoctor'])->name('doctor.medical-history.download-file');
});

// Patient Routes
Route::middleware(['auth', 'role:patient'])->prefix('patient')->group(function () {
    Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('patient.dashboard');
    Route::get('/profile/edit', [PatientController::class, 'editProfile'])->name('patient.profile.edit');
    Route::put('/profile', [PatientController::class, 'updateProfile'])->name('patient.profile.update');
    Route::get('/appointments', [AppointmentController::class, 'patientAppointments'])->name('patient.appointments');
    Route::post('/appointments/{appointment}/attended', [AppointmentController::class, 'markAttended'])->name('patient.appointments.attended');
    Route::get('/book-appointment', [AppointmentController::class, 'showBookingForm'])->name('patient.book-appointment');
    Route::post('/appointment-request', [AppointmentController::class, 'storeAppointmentRequest'])->name('patient.appointment-request');
    Route::get('/prescriptions/{appointment}', [AppointmentController::class, 'showPrescription'])->name('patient.prescriptions.show');
    
    // Medical History Routes
    Route::get('/medical-history', [\App\Http\Controllers\MedicalHistoryController::class, 'show'])->name('patient.medical-history.show');
    Route::get('/medical-history/edit', [\App\Http\Controllers\MedicalHistoryController::class, 'edit'])->name('patient.medical-history.edit');
    Route::post('/medical-history', [\App\Http\Controllers\MedicalHistoryController::class, 'store'])->name('patient.medical-history.store');
    Route::get('/medical-history/printable', [\App\Http\Controllers\MedicalHistoryController::class, 'showPrintable'])->name('patient.medical-history.printable');
    Route::get('/medical-history/download-file', [\App\Http\Controllers\MedicalHistoryController::class, 'downloadFile'])->name('patient.medical-history.download-file');
    
    // Medical Test Routes for Patient
    Route::get('/medical-tests', [\App\Http\Controllers\MedicalTestController::class, 'patientTests'])->name('patient.medical-tests.index');
    Route::get('/medical-tests/{test}', [\App\Http\Controllers\MedicalTestController::class, 'showForPatient'])->name('patient.medical-tests.show');
    Route::get('/medical-tests/{test}/download-report', [\App\Http\Controllers\MedicalTestController::class, 'downloadReport'])->name('patient.medical-tests.download-report');
    Route::get('/medical-tests/{test}/direct-download', [\App\Http\Controllers\MedicalTestController::class, 'directDownload'])->name('patient.medical-tests.direct-download');
});

// Doctor Routes
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->group(function () {
    Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('doctor.dashboard');
    Route::get('/profile/edit', [DoctorController::class, 'editProfile'])->name('doctor.profile.edit');
    Route::put('/profile', [DoctorController::class, 'updateProfile'])->name('doctor.profile.update');
    
    // Medical History Routes for Doctor
    Route::get('/medical-history/{patient}', [\App\Http\Controllers\MedicalHistoryController::class, 'showForDoctor'])->name('doctor.medical-history.show');
    Route::get('/medical-history/{patient}/download-file', [\App\Http\Controllers\MedicalHistoryController::class, 'downloadFileForDoctor'])->name('doctor.medical-history.download-file');
    
    // Medical Test Routes for Doctor
    Route::get('/medical-tests/{patient}/create', [\App\Http\Controllers\MedicalTestController::class, 'create'])->name('doctor.medical-tests.create');
    Route::post('/medical-tests', [\App\Http\Controllers\MedicalTestController::class, 'store'])->name('doctor.medical-tests.store');
    Route::get('/medical-tests', [\App\Http\Controllers\MedicalTestController::class, 'index'])->name('doctor.medical-tests');
    Route::get('/medical-tests/{test}', [\App\Http\Controllers\MedicalTestController::class, 'show'])->name('doctor.medical-tests.show');
    Route::get('/medical-tests/{test}/download-report', [\App\Http\Controllers\MedicalTestController::class, 'downloadReport'])->name('doctor.medical-tests.download-report');
});

// Nurse Routes
Route::middleware(['auth', 'role:nurse'])->prefix('nurse')->group(function () {
    Route::get('/dashboard', [NurseController::class, 'dashboard'])->name('nurse.dashboard');
    Route::get('/profile/edit', [NurseController::class, 'editProfile'])->name('nurse.profile.edit');
    Route::put('/profile', [NurseController::class, 'updateProfile'])->name('nurse.profile.update');
});

// Staff Routes
Route::middleware(['auth', 'role:staff'])->prefix('staff')->group(function () {
    Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('staff.dashboard');
    Route::get('/profile/edit', [StaffController::class, 'editProfile'])->name('staff.profile.edit');
    Route::put('/profile', [StaffController::class, 'updateProfile'])->name('staff.profile.update');
    
    // Medical Test Routes for Staff
    Route::get('/medical-tests', [\App\Http\Controllers\MedicalTestController::class, 'staffTests'])->name('staff.medical-tests.index');
    Route::post('/medical-tests/{test}/confirm', [\App\Http\Controllers\MedicalTestController::class, 'confirmTest'])->name('staff.medical-tests.confirm');
    Route::post('/medical-tests/{test}/upload-report', [\App\Http\Controllers\MedicalTestController::class, 'uploadReport'])->name('staff.medical-tests.upload-report');
});
