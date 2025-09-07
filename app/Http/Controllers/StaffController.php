<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\StaffProfile;

class StaffController extends Controller
{
    /**
     * Display the staff dashboard.
     */
    public function dashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $staffProfile = $user->staffProfile;

        return view('staff.dashboard', compact('user', 'staffProfile'));
    }

    /**
     * Show the form for editing the staff profile.
     */
    public function editProfile()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $staffProfile = $user->staffProfile;

        return view('staff.edit-profile', compact('user', 'staffProfile'));
    }

    /**
     * Update the staff profile.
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
            'employee_id' => 'required|string|max:50',
            'department' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'hire_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'shift_hours' => 'nullable|string|max:100',
            'skills' => 'nullable|string',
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

        // Update or create staff profile
        $user->staffProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'employee_id' => $request->employee_id,
                'department' => $request->department,
                'position' => $request->position,
                'hire_date' => $request->hire_date,
                'salary' => $request->salary,
                'shift_hours' => $request->shift_hours,
                'skills' => $request->skills,
                'bio' => $request->bio,
            ]
        );

        return redirect()->route('staff.profile.edit')->with('success', 'Profile updated successfully!');
    }
}
