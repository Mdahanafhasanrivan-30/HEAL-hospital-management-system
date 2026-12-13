<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentRequest;
use App\Models\User;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    /**
     * Display patient appointments
     */
    public function patientAppointments()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isPatient()) {
            abort(403, 'Access denied');
        }

        $appointments = Appointment::where('patient_id', $user->id)
            ->with(['doctor', 'doctorProfile', 'prescription'])
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->get();

        $pendingRequests = AppointmentRequest::where('patient_id', $user->id)
            ->where('status', 'pending')
            ->with(['doctor', 'doctorProfile'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('patient.appointments', compact('appointments', 'pendingRequests'));
    }

    /**
     * Show appointment request form for patients
     */
    public function showBookingForm()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isPatient()) {
            abort(403, 'Access denied');
        }

        $doctors = User::where('user_type', 'doctor')
            ->with('doctorProfile')
            ->orderBy('name', 'asc')
            ->get();

        return view('patient.book-appointment', compact('doctors'));
    }

    /**
     * Store patient appointment request
     */
    public function storeAppointmentRequest(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isPatient()) {
            abort(403, 'Access denied');
        }

        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'preferred_date' => 'required|date|after_or_equal:today',
            'preferred_time' => 'required|date_format:H:i',
            'reason' => 'required|string|max:500'
        ]);

        // Check if doctor exists and has doctor role
        $doctor = User::where('id', $request->doctor_id)
            ->where('user_type', 'doctor')
            ->first();

        if (!$doctor) {
            return redirect()->back()->withErrors(['doctor_id' => 'Selected doctor is not valid.']);
        }

        AppointmentRequest::create([
            'patient_id' => $user->id,
            'doctor_id' => $request->doctor_id,
            'preferred_date' => $request->preferred_date,
            'preferred_time' => $request->preferred_date . ' ' . $request->preferred_time,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return redirect()->route('patient.appointments')->with('success', 'Appointment request submitted successfully! Please wait for admin approval.');
    }

    /**
     * Display doctor appointments
     */
    public function doctorAppointments()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isDoctor()) {
            abort(403, 'Access denied');
        }

        $appointments = Appointment::where('doctor_id', $user->id)
            ->with(['patient', 'patientProfile', 'prescription'])
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->get();

        return view('doctor.appointments', compact('appointments'));
    }

    /**
     * Mark appointment as attended by patient
     */
    public function markAttended(Request $request, $id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $appointment = Appointment::where('id', $id)
            ->where('patient_id', $user->id)
            ->firstOrFail();

        $appointment->update(['patient_attended' => true]);

        return redirect()->back()->with('success', 'Appointment marked as attended!');
    }

    /**
     * Mark appointment as visited by doctor
     */
    public function markVisited(Request $request, $id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $appointment = Appointment::where('id', $id)
            ->where('doctor_id', $user->id)
            ->firstOrFail();

        $appointment->update(['doctor_visited' => true]);

        return redirect()->back()->with('success', 'Patient visit confirmed!');
    }

    /**
     * Display admin appointment requests
     */
    public function adminAppointmentRequests()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            abort(403, 'Access denied');
        }

        $pendingRequests = AppointmentRequest::pending()
            ->with(['patient', 'doctor', 'patientProfile', 'doctorProfile'])
            ->orderBy('created_at', 'desc')
            ->get();

        $approvedRequests = AppointmentRequest::approved()
            ->with(['patient', 'doctor', 'patientProfile', 'doctorProfile'])
            ->orderBy('approved_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.appointment-requests', compact('pendingRequests', 'approvedRequests'));
    }

    /**
     * Approve appointment request and create appointment
     */
    public function approveAppointmentRequest(Request $request, $id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            abort(403, 'Access denied');
        }

        $appointmentRequest = AppointmentRequest::findOrFail($id);

        if ($appointmentRequest->status !== 'pending') {
            return redirect()->back()->withErrors(['error' => 'This request has already been processed.']);
        }

        $request->validate([
            'admin_notes' => 'nullable|string|max:500'
        ]);

        // Create the actual appointment
        Appointment::create([
            'patient_id' => $appointmentRequest->patient_id,
            'doctor_id' => $appointmentRequest->doctor_id,
            'appointment_date' => $appointmentRequest->preferred_date,
            'appointment_time' => $appointmentRequest->preferred_time,
            'reason' => $appointmentRequest->reason,
            'patient_attended' => false,
            'doctor_visited' => false
        ]);

        // Update the request status
        $appointmentRequest->update([
            'status' => 'approved',
            'processed_by' => $user->id,
            'approved_at' => now(),
            'admin_notes' => $request->admin_notes
        ]);

        return redirect()->route('admin.appointment-requests')->with('success', 'Appointment request approved and appointment created successfully!');
    }

    /**
     * Reject appointment request
     */
    public function rejectAppointmentRequest(Request $request, $id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            abort(403, 'Access denied');
        }

        $appointmentRequest = AppointmentRequest::findOrFail($id);

        if ($appointmentRequest->status !== 'pending') {
            return redirect()->back()->withErrors(['error' => 'This request has already been processed.']);
        }

        $request->validate([
            'admin_notes' => 'required|string|max:500'
        ]);

        $appointmentRequest->update([
            'status' => 'rejected',
            'processed_by' => $user->id,
            'rejected_at' => now(),
            'admin_notes' => $request->admin_notes
        ]);

        return redirect()->route('admin.appointment-requests')->with('success', 'Appointment request rejected.');
    }

    /**
     * Create a new appointment (for admin direct creation)
     */
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:users,id',
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'reason' => 'nullable|string|max:500'
        ]);

        Appointment::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_date . ' ' . $request->appointment_time,
            'reason' => $request->reason,
            'patient_attended' => false,
            'doctor_visited' => false
        ]);

        return redirect()->back()->with('success', 'Appointment created successfully!');
    }

    /**
     * Show appointment creation form (for admin)
     */
    public function create()
    {
        $patients = User::where('user_type', 'patient')->get();
        $doctors = User::where('user_type', 'doctor')->get();
        
        return view('admin.create-appointment', compact('patients', 'doctors'));
    }

    /**
     * Show the prescription form for a completed appointment.
     */
    public function createPrescription($appointmentId)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isDoctor()) {
            abort(403, 'Access denied');
        }

        $appointment = Appointment::with(['patient', 'patientProfile', 'doctor'])->findOrFail($appointmentId);
        
        if (!$appointment->isCompleted() || $appointment->prescription) {
            abort(403, 'Prescription can only be issued for completed visits without an existing prescription.');
        }

        if ((int) $appointment->doctor_id !== (int) $user->id) {
            abort(403, 'You can only create prescriptions for your own patients.');
        }

        return view('doctor.prescriptions.create', compact('appointment'));
    }

    /**
     * Store the prescription and update appointment status.
     */
    public function storePrescription(Request $request, $appointmentId)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isDoctor()) {
            abort(403, 'Access denied');
        }

        $appointment = Appointment::with(['patient', 'doctor'])->findOrFail($appointmentId);
        
        if (!$appointment->isCompleted() || $appointment->prescription) {
            abort(403, 'Prescription can only be issued for completed visits without an existing prescription.');
        }

        if ((int) $appointment->doctor_id !== (int) $user->id) {
            abort(403, 'You can only create prescriptions for your own patients.');
        }

        $request->validate([
            'diagnosis' => 'required|string',
            'revisit_date' => 'nullable|date|after_or_equal:today',
            'advised_tests' => 'nullable|string',
            'therapy_type' => 'nullable|string|max:255',
            'therapy_session' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $prescription = Prescription::create([
            'appointment_id' => $appointment->id,
            'doctor_id' => $appointment->doctor_id,
            'patient_id' => $appointment->patient_id,
            'diagnosis' => $request->diagnosis,
            'revisit_date' => $request->revisit_date,
            'advised_tests' => $request->advised_tests,
            'therapy_type' => $request->therapy_type,
            'therapy_session' => $request->therapy_session,
            'notes' => $request->notes,
        ]);

        return redirect()->route('doctor.appointments')->with('success', 'Prescription issued successfully!');
    }

    /**
     * Show prescription to patient.
     */
    public function showPrescription($appointmentId)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $appointment = Appointment::with(['prescription', 'doctor', 'patient'])->findOrFail($appointmentId);
        
        if (!$appointment->prescription) {
            abort(404, 'No prescription found for this appointment.');
        }

        // Only allow patient or doctor to view
        if ((int) $user->id !== (int) $appointment->patient_id && (int) $user->id !== (int) $appointment->doctor_id) {
            abort(403, 'Access denied');
        }

        return view('patient.prescriptions.show', ['appointment' => $appointment, 'prescription' => $appointment->prescription]);
    }
}
