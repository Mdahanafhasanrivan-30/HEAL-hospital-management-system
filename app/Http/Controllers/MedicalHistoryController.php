<?php

namespace App\Http\Controllers;

use App\Models\MedicalHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MedicalHistoryController extends Controller
{
    /**
     * Show the medical history form for the patient.
     */
    public function show()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isPatient()) {
            abort(403, 'Access denied');
        }

        $medicalHistory = $user->medicalHistory ?? new MedicalHistory(['patient_id' => $user->id]);

        return view('patient.medical-history.show', compact('medicalHistory'));
    }

    /**
     * Show the medical history form for editing.
     */
    public function edit()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isPatient()) {
            abort(403, 'Access denied');
        }

        $medicalHistory = $user->medicalHistory ?? new MedicalHistory(['patient_id' => $user->id]);

        return view('patient.medical-history.edit', compact('medicalHistory'));
    }

    /**
     * Store or update the medical history.
     */
    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isPatient()) {
            abort(403, 'Access denied');
        }

        $validatedData = $request->validate([
            'chief_complaint' => 'nullable|string|max:5000',
            'present_illness' => 'nullable|string|max:5000',
            'past_medical_history' => 'nullable|string|max:5000',
            'past_surgical_history' => 'nullable|string|max:5000',
            'family_medical_history' => 'nullable|string|max:5000',
            'social_history' => 'nullable|string|max:5000',
            'allergies' => 'nullable|string|max:2000',
            'current_medications' => 'nullable|string|max:3000',
            'immunization_history' => 'nullable|string|max:3000',
            'review_of_systems' => 'nullable|string|max:5000',
            'medical_file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240', // 10MB max
        ]);

        $medicalHistory = $user->medicalHistory ?? new MedicalHistory();
        
        // Handle file upload
        if ($request->hasFile('medical_file')) {
            // Delete old file if exists
            if ($medicalHistory->uploaded_file_path) {
                Storage::disk('public')->delete($medicalHistory->uploaded_file_path);
            }

            $file = $request->file('medical_file');
            $fileName = time() . '_' . $user->id . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('medical_histories', $fileName, 'public');
            
            $validatedData['uploaded_file_path'] = $filePath;
            $validatedData['uploaded_file_name'] = $file->getClientOriginalName();
        }

        $validatedData['patient_id'] = $user->id;
        $validatedData['last_updated_by_patient'] = now();

        if ($medicalHistory->exists) {
            $medicalHistory->update($validatedData);
        } else {
            $medicalHistory = MedicalHistory::create($validatedData);
        }

        return redirect()->route('patient.medical-history.show')
            ->with('success', 'Medical history updated successfully!');
    }

    /**
     * Show medical history as printable HTML (PDF alternative).
     */
    public function showPrintable()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isPatient()) {
            abort(403, 'Access denied');
        }

        $medicalHistory = $user->medicalHistory;
        
        if (!$medicalHistory || !$medicalHistory->hasContent()) {
            return redirect()->back()->with('error', 'No medical history found to print.');
        }

        return view('patient.medical-history.printable', compact('medicalHistory', 'user'));
    }

    /**
     * Download uploaded medical file.
     */
    public function downloadFile()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isPatient()) {
            abort(403, 'Access denied');
        }

        $medicalHistory = $user->medicalHistory;
        
        if (!$medicalHistory || !$medicalHistory->uploaded_file_path) {
            return redirect()->back()->with('error', 'No uploaded file found.');
        }

        if (!Storage::disk('public')->exists($medicalHistory->uploaded_file_path)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        return response()->download(
            storage_path('app/public/' . $medicalHistory->uploaded_file_path),
            $medicalHistory->uploaded_file_name
        );
    }

    /**
     * Show medical history for doctor view.
     */
    public function showForDoctor($patientId)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isDoctor()) {
            abort(403, 'Access denied');
        }

        $patient = \App\Models\User::findOrFail($patientId);
        
        if (!$patient->isPatient()) {
            abort(404, 'Patient not found');
        }

        $medicalHistory = $patient->medicalHistory;

        return view('doctor.medical-history.show', compact('medicalHistory', 'patient'));
    }

    /**
     * Show medical history as printable HTML for doctor.
     */
    public function showPrintableForDoctor($patientId)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isDoctor()) {
            abort(403, 'Access denied');
        }

        $patient = \App\Models\User::findOrFail($patientId);
        $medicalHistory = $patient->medicalHistory;
        
        if (!$medicalHistory || !$medicalHistory->hasContent()) {
            return redirect()->back()->with('error', 'No medical history found to print.');
        }

        return view('patient.medical-history.printable', compact('medicalHistory', 'patient'));
    }

    /**
     * Download uploaded medical file for doctor.
     */
    public function downloadFileForDoctor($patientId)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isDoctor()) {
            abort(403, 'Access denied');
        }

        $patient = \App\Models\User::findOrFail($patientId);
        $medicalHistory = $patient->medicalHistory;
        
        if (!$medicalHistory || !$medicalHistory->uploaded_file_path) {
            return redirect()->back()->with('error', 'No uploaded file found.');
        }

        if (!Storage::disk('public')->exists($medicalHistory->uploaded_file_path)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        return response()->download(
            storage_path('app/public/' . $medicalHistory->uploaded_file_path),
            $medicalHistory->uploaded_file_name
        );
    }
}
