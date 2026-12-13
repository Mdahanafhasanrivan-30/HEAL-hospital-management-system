<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\NurseProfile;

class NurseController extends Controller
{
    /**
     * Display the nurse dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        $nurseProfile = $user->nurseProfile;

        // Real numbers for the dashboard cards (they used to be hard-coded)
        $stats = [
            ['label' => 'Registered Patients', 'value' => User::where('user_type', 'patient')->count()],
            ['label' => "Today's Appointments", 'value' => \App\Models\Appointment::whereDate('appointment_date', today())->count()],
            ['label' => 'Shift', 'value' => ucfirst($nurseProfile->shift_preference ?? 'Not set')],
            ['label' => 'Experience (years)', 'value' => $nurseProfile->years_of_experience ?? 0],
        ];

        $activity = \App\Models\Appointment::with(['patient', 'doctor'])
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')->orderBy('appointment_time')
            ->take(5)->get()
            ->map(fn ($a) => ['icon' => 'fa-user-injured', 'color' => 'text-blue-500',
                'text' => optional($a->patient)->name . ' with ' . optional($a->doctor)->name . ' on ' . $a->appointment_date->format('M d, Y'),
                'time' => $a->created_at]);

        return view('nurse.dashboard', compact('user', 'nurseProfile', 'stats', 'activity'));
    }

    /**
     * Show the form for editing the nurse profile.
     */
    public function editProfile()
    {
        $user = Auth::user();
        $nurseProfile = $user->nurseProfile;

        return view('nurse.edit-profile', compact('user', 'nurseProfile'));
    }

    /**
     * Update the nurse profile.
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            'contact_no' => 'nullable|string|max:20',
            'age' => 'nullable|integer|min:18|max:70',
            'gender' => 'nullable|in:male,female,other',
            'birth_date' => 'nullable|date',
            'license_number' => 'required|string|max:100',
            'specialization' => 'nullable|string|max:255',
            'years_of_experience' => 'nullable|integer|min:0|max:50',
            'department' => 'nullable|string|max:255',
            'shift_preference' => 'nullable|in:day,night,rotating',
            'certifications' => 'nullable|string',
            'bio' => 'nullable|string',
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

        // Update or create nurse profile
        $user->nurseProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'license_number' => $request->license_number,
                'specialization' => $request->specialization,
                'years_of_experience' => $request->years_of_experience,
                'department' => $request->department,
                'shift_preference' => $request->shift_preference,
                'certifications' => $request->certifications,
                'bio' => $request->bio,
            ]
        );

        return redirect()->route('nurse.profile.edit')->with('success', 'Profile updated successfully!');
    }
}
