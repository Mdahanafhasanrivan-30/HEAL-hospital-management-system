<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\PatientProfile;

class PatientController extends Controller
{
    /**
     * Display the patient dashboard.
     */
    public function dashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $patientProfile = $user->patientProfile;

        return view('patient.dashboard', compact('user', 'patientProfile'));
    }

    /**
     * Show the form for editing the patient profile.
     */
    public function editProfile()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $patientProfile = $user->patientProfile;

        return view('patient.edit-profile', compact('user', 'patientProfile'));
    }

    /**
     * Update the patient profile.
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            'contact_no' => 'nullable|string|max:20',
            'age' => 'nullable|integer|min:1|max:120',
            'gender' => 'nullable|in:male,female,other',
            'birth_date' => 'nullable|date',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'allergies' => 'nullable|string',
            'medical_history' => 'nullable|string',
            'current_medications' => 'nullable|string',
            'insurance_provider' => 'nullable|string|max:255',
            'insurance_number' => 'nullable|string|max:255',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Update user table
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'contact_no' => $request->contact_no,
            'age' => $request->age,
            'gender' => $request->gender,
            'birth_date' => $request->birth_date,
        ]);

        // Update or create patient profile
        $user->patientProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'blood_group' => $request->blood_group,
                'emergency_contact' => $request->emergency_contact,
                'emergency_phone' => $request->emergency_phone,
                'address' => $request->address,
                'allergies' => $request->allergies,
                'medical_history' => $request->medical_history,
                'current_medications' => $request->current_medications,
                'insurance_provider' => $request->insurance_provider,
                'insurance_number' => $request->insurance_number,
            ]
        );

        return redirect()->route('patient.profile.edit')->with('success', 'Profile updated successfully!');
    }
}
