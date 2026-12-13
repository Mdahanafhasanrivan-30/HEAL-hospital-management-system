<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MedicalTestController extends Controller
{
    // Doctor creates a medical test for a patient
    public function create($patientId)
    {
        $patient = User::findOrFail($patientId);
        return view('doctor.medical-test.create', compact('patient'));
    }

    // Doctor stores the medical test
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:users,id',
            'test_name' => 'required|string|max:255',
            'test_description' => 'required|string'
        ]);

        Test::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => Auth::id(),
            'test_name' => $request->test_name,
            'test_description' => $request->test_description,
            'status' => 'pending'
        ]);

        return redirect()->route('doctor.appointments')->with('success', 'Medical test assigned successfully!');
    }

    // Show test details for doctor
    // Show test details for patient
    public function showForPatient(Test $test)
    {
        if ((int) $test->patient_id !== (int) Auth::id()) {
            abort(403);
        }

        return view('patient.medical-test.show', compact('test'));
    }

    // Patient's test list
    public function patientTests()
    {
        $tests = Test::with(['doctor'])
            ->where('patient_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('patient.medical-test.index', compact('tests'));
    }

    // Staff view of all tests
    public function staffTests()
    {
        $tests = Test::with(['patient', 'doctor'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('staff.medical-test.index', compact('tests'));
    }

    // Staff confirms test as completed
    public function confirmTest(Test $test)
    {
        $test->update([
            'status' => 'completed',
            'completed_at' => now(),
            'staff_id' => Auth::id()
        ]);

        return redirect()->route('staff.medical-tests.index')
            ->with('success', 'Test confirmed as completed successfully!');
    }

    // Staff uploads test report
    public function uploadReport(Request $request, Test $test)
    {
        $request->validate([
            'report_file' => 'required|file|mimes:pdf|max:10240' // 10MB max
        ]);

        if ($request->hasFile('report_file')) {
            // Delete old report if exists
            if ($test->report_file_path && Storage::disk('public')->exists($test->report_file_path)) {
                Storage::disk('public')->delete($test->report_file_path);
            }

            $file = $request->file('report_file');
            $filename = time() . '_' . $test->patient_id . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('test_reports', $filename, 'public');

            $test->update([
                'report_file_path' => $path,
                'report_file_name' => $file->getClientOriginalName()
            ]);

            return redirect()->route('staff.medical-tests.index')
                ->with('success', 'Test report uploaded successfully!');
        }

        return redirect()->back()->with('error', 'Failed to upload report.');
    }

    // Download test report
    public function downloadReport(Test $test)
    {
        // Check if user has permission to view this test report
        $user = Auth::user();
        $canView = false;
        
        // Use user_type instead of role for authentication
        $userType = $user->user_type ?? null;
        
        if ($userType === 'doctor' && (int) $user->id === (int) $test->doctor_id) {
            $canView = true;
        } elseif ($userType === 'patient' && (int) $user->id === (int) $test->patient_id) {
            $canView = true;
        } elseif ($userType === 'staff') {
            $canView = true;
        }
        
        if (!$canView) {
            abort(403, 'You are not authorized to download this test report.');
        }
        
        // Check if report file exists
        if (!$test->report_file_path) {
            abort(404, 'Test report has not been uploaded yet.');
        }
        
        // Reports are stored on the "public" disk (see uploadReport)
        $filePath = $test->report_file_path;
        
        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'Test report file could not be found.');
        }
        
        // For patients, we need to handle download differently to allow redirect
        if ($userType === 'patient') {
            // Store download information in session for JavaScript handling
            session([
                'download_file_path' => $filePath,
                'download_file_name' => $test->report_file_name,
                'download_success_message' => 'Test report downloaded successfully!'
            ]);
            
            // Redirect back to the medical tests page with download trigger
            return redirect()->route('patient.medical-tests.index')
                ->with('trigger_download', true)
                ->with('download_url', route('patient.medical-tests.direct-download', $test->id));
        }
        
        // For doctors and staff, direct download
        return Storage::disk('public')->download($filePath, $test->report_file_name);
    }
    
    // Direct download method for patients (called via JavaScript)
    public function directDownload(Test $test)
    {
        $user = Auth::user();
        
        // Verify patient access
        if ($user->user_type !== 'patient' || (int) $user->id !== (int) $test->patient_id) {
            abort(403, 'Unauthorized');
        }
        
        if (!$test->report_file_path) {
            abort(404, 'Report not found');
        }
        
        // Reports are stored on the "public" disk (see uploadReport)
        $filePath = $test->report_file_path;
        
        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File not found');
        }
        
        return Storage::disk('public')->download($filePath, $test->report_file_name);
    }

    // Doctor methods
    public function index()
    {
        $user = Auth::user();
        
        if ($user->user_type !== 'doctor') {
            abort(403, 'Unauthorized');
        }
        
        $query = Test::with(['patient', 'staff'])
                    ->where('doctor_id', $user->id);
        
        if (request('status')) {
            $query->where('status', request('status'));
        }
        
        $tests = $query->orderBy('created_at', 'desc')->get();
        
        return view('doctor.medical-test.index', compact('tests'));
    }

    public function show(Test $test)
    {
        // Check if the authenticated doctor is the one who prescribed this test
        if (Auth::user()->user_type !== 'doctor' || (int) Auth::user()->id !== (int) $test->doctor_id) {
            abort(403, 'Unauthorized to view this test');
        }
        
        return view('doctor.medical-test.show', compact('test'));
    }
}
