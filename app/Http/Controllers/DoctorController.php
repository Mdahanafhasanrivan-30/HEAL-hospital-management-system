<?php

namespace App\Http\Controllers;

use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    /**
     * Display the doctor dashboard
     */
    public function dashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        try {
            $doctorProfile = $user->doctorProfile;
        } catch (\Exception $e) {
            // Handle case where table doesn't exist yet
            $doctorProfile = null;
        }
        
        return view('doctor.dashboard', compact('user', 'doctorProfile'));
    }

    /**
     * Show the profile edit form
     */
    public function editProfile()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        try {
            $doctorProfile = $user->doctorProfile;
        } catch (\Exception $e) {
            // Handle case where table doesn't exist yet
            $doctorProfile = null;
        }
        
        return view('doctor.edit-profile', compact('user', 'doctorProfile'));
    }

    /**
     * Update the doctor profile
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            'contact_no' => 'nullable|string|max:20',
            'age' => 'nullable|integer|min:25|max:100',
            'gender' => 'nullable|in:male,female,other',
            'birth_date' => 'nullable|date',
            'designation' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'visiting_fee' => 'nullable|numeric|min:0|max:99999.99',
            'checkup_time' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:100',
            'years_of_experience' => 'nullable|integer|min:0|max:50',
            'consultation_fee' => 'nullable|numeric|min:0',
            'qualifications' => 'nullable|string',
            'bio' => 'nullable|string',
            'available_days' => 'nullable|string|max:255',
            'available_hours' => 'nullable|string|max:255',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Update user table
        /** @var \App\Models\User $user */
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'contact_no' => $request->contact_no,
            'age' => $request->age,
            'gender' => $request->gender,
            'birth_date' => $request->birth_date,
        ]);
        
        $profile = $user->doctorProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'designation' => $request->designation,
                'department' => $request->department,
                'specialization' => $request->specialization,
                'visiting_fee' => $request->visiting_fee,
                'checkup_time' => $request->checkup_time,
                'license_number' => $request->license_number,
                'years_of_experience' => $request->years_of_experience,
                'consultation_fee' => $request->consultation_fee,
                'qualifications' => $request->qualifications,
                'bio' => $request->bio,
                'available_days' => $request->available_days,
                'available_hours' => $request->available_hours,
            ]
        );

        return redirect()->route('doctor.dashboard')->with('success', 'Profile updated successfully!');
    }

    /**
     * Show patients (placeholder for future implementation)
     */
    public function patients()
    {
        return view('doctor.patients');
    }

    /**
     * Show appointments (placeholder for future implementation)
     */
    public function appointments()
    {
        return view('doctor.appointments');
    }

    /**
     * Show medical records (placeholder for future implementation)
     */
    public function medicalRecords()
    {
        return view('doctor.medical-records');
    }
}
