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

        // Real numbers for the dashboard cards (they used to be hard-coded)
        $stats = [
            ['label' => 'Pending Tests', 'value' => \App\Models\Test::where('status', 'pending')->count()],
            ['label' => 'Team Members', 'value' => User::whereIn('user_type', ['doctor', 'nurse', 'staff'])->count()],
            ['label' => 'Completed Tests', 'value' => \App\Models\Test::where('status', 'completed')->count()],
            ['label' => 'Reports Uploaded', 'value' => \App\Models\Test::whereNotNull('report_file_path')->count()],
        ];

        $activity = \App\Models\Test::with('patient')->latest('updated_at')->take(5)->get()
            ->map(fn ($t) => ['icon' => $t->status === 'completed' ? 'fa-check-circle' : 'fa-flask',
                'color' => $t->status === 'completed' ? 'text-green-500' : 'text-orange-500',
                'text' => $t->test_name . ' for ' . optional($t->patient)->name . ' (' . $t->status . ')',
                'time' => $t->updated_at]);

        return view('staff.dashboard', compact('user', 'staffProfile', 'stats', 'activity'));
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
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . Auth::id(),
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
            'work_schedule' => 'nullable|string|max:255',
            'skills' => 'nullable|string',
            'bio' => 'nullable|string',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Update user table (only the account fields that were sent; the staff
        // profile form does not include them)
        $user->update($request->only(['name', 'email', 'contact_no', 'age', 'gender', 'birth_date']));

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
                'work_schedule' => $request->work_schedule,
                'skills' => $request->skills,
                'bio' => $request->bio,
            ]
        );

        return redirect()->route('staff.profile.edit')->with('success', 'Profile updated successfully!');
    }
}
