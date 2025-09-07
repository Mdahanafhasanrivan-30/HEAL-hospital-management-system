<?php

namespace App\Http\Controllers;

use App\Models\Test;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TestController extends Controller
{
    // Doctor methods
    public function doctorIndex()
    {
        $tests = Test::with(['patient', 'appointment'])
            ->where('doctor_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('doctor.tests.index', compact('tests'));
    }

    public function create(Request $request)
    {
        $appointmentId = $request->get('appointment_id');
        $appointment = null;
        
        if ($appointmentId) {
            $appointment = Appointment::with('patient')
                ->where('id', $appointmentId)
                ->where('doctor_id', Auth::id())
                ->first();
        }

        $patients = User::whereHas('appointments', function($query) {
            $query->where('doctor_id', Auth::id());
        })->distinct()->get();

        return view('doctor.tests.create', compact('appointment', 'patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:users,id',
            'test_name' => 'required|string|max:255',
            'test_description' => 'nullable|string',
            'test_date' => 'nullable|date|after:today',
            'appointment_id' => 'nullable|exists:appointments,id'
        ]);

        Test::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => Auth::id(),
            'appointment_id' => $request->appointment_id,
            'test_name' => $request->test_name,
            'test_description' => $request->test_description,
            'test_date' => $request->test_date,
            'status' => 'pending'
        ]);

        return redirect()->route('doctor.tests.index')
            ->with('success', 'Test has been prescribed successfully. Patient will be notified.');
    }

    public function show(Test $test)
    {
        if ($test->doctor_id !== Auth::id()) {
            abort(403);
        }
        return view('doctor.tests.show', compact('test'));
    }

    // Patient methods
    public function patientIndex()
    {
        $tests = Test::with(['doctor', 'appointment', 'staff'])
            ->where('patient_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('patient.tests.index', compact('tests'));
    }

    public function patientShow(Test $test)
    {
        if ($test->patient_id !== Auth::id()) {
            abort(403);
        }
        return view('patient.tests.show', compact('test'));
    }

    public function confirmTest(Request $request, Test $test)
    {
        if ($test->patient_id !== Auth::id() || !$test->canBeConfirmedByPatient()) {
            abort(403);
        }

        $request->validate([
            'confirmation' => 'required|in:confirmed,declined',
            'patient_notes' => 'nullable|string|max:500'
        ]);

        $test->update([
            'patient_confirmation' => $request->confirmation,
            'patient_notes' => $request->patient_notes,
            'status' => $request->confirmation === 'confirmed' ? 'confirmed' : 'cancelled'
        ]);

        $message = $request->confirmation === 'confirmed' 
            ? 'Test confirmed successfully. Staff will be notified.'
            : 'Test declined. Doctor will be notified.';

        return redirect()->route('patient.tests.index')->with('success', $message);
    }

    public function downloadReport(Test $test)
    {
        if ($test->patient_id !== Auth::id() && $test->doctor_id !== Auth::id()) {
            abort(403);
        }

        if (!$test->hasReport()) {
            return redirect()->back()->with('error', 'Test report not available.');
        }

        return Storage::download('public/' . $test->report_file_path, $test->report_file_name);
    }

    // Staff methods
    public function staffIndex()
    {
        $tests = Test::with(['patient', 'doctor', 'appointment'])
            ->whereIn('status', ['confirmed', 'ongoing'])
            ->where('patient_confirmation', 'confirmed')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('staff.tests.index', compact('tests'));
    }

    public function staffShow(Test $test)
    {
        if (!in_array($test->status, ['confirmed', 'ongoing', 'completed'])) {
            abort(403);
        }
        return view('staff.tests.show', compact('test'));
    }

    public function startTest(Test $test)
    {
        if (!$test->canBeStartedByStaff()) {
            abort(403);
        }

        $test->update([
            'status' => 'ongoing',
            'staff_id' => Auth::id()
        ]);

        return redirect()->route('staff.tests.show', $test)
            ->with('success', 'Test has been started.');
    }

    public function completeTest(Request $request, Test $test)
    {
        if (!$test->canBeCompletedByStaff()) {
            abort(403);
        }

        $request->validate([
            'report_file' => 'required|file|mimes:pdf|max:10240' // 10MB max
        ]);

        if ($request->hasFile('report_file')) {
            $file = $request->file('report_file');
            $filename = time() . '_' . $test->patient_id . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('test_reports', $filename, 'public');

            $test->update([
                'status' => 'completed',
                'report_file_path' => $path,
                'report_file_name' => $file->getClientOriginalName(),
                'completed_at' => now()
            ]);

            return redirect()->route('staff.tests.index')
                ->with('success', 'Test completed successfully. Report uploaded.');
        }

        return redirect()->back()->with('error', 'Failed to upload report.');
    }
}
