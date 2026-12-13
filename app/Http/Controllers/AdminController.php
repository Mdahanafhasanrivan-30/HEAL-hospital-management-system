<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function dashboard()
    {
        $totalUsers = User::count();
        $usersByType = User::selectRaw('user_type, count(*) as count')
                          ->groupBy('user_type')
                          ->pluck('count', 'user_type')
                          ->toArray();

        // New sign-ups this month, per role (replaces the old hard-coded percentages)
        $newThisMonth = User::where('created_at', '>=', now()->startOfMonth())
                          ->selectRaw('user_type, count(*) as count')
                          ->groupBy('user_type')
                          ->pluck('count', 'user_type')
                          ->toArray();

        // Latest real events for the "Recent Activity" panel
        $activity = collect();
        foreach (User::latest()->take(3)->get() as $u) {
            $activity->push(['icon' => 'fa-user-plus', 'bg' => 'bg-blue-50', 'color' => 'text-blue-500',
                'text' => 'New ' . $u->user_type . ' registered: ' . $u->name, 'time' => $u->created_at]);
        }
        foreach (\App\Models\Appointment::with(['patient', 'doctor'])->latest()->take(3)->get() as $a) {
            $activity->push(['icon' => 'fa-calendar-check', 'bg' => 'bg-green-50', 'color' => 'text-green-500',
                'text' => 'Appointment scheduled: ' . optional($a->patient)->name . ' with Dr. ' . optional($a->doctor)->name, 'time' => $a->created_at]);
        }
        foreach (\App\Models\AppointmentRequest::with('patient')->latest()->take(3)->get() as $r) {
            $activity->push(['icon' => 'fa-hourglass-half', 'bg' => 'bg-yellow-50', 'color' => 'text-yellow-500',
                'text' => 'Appointment request (' . $r->status . ') from ' . optional($r->patient)->name, 'time' => $r->created_at]);
        }
        $activity = $activity->sortByDesc('time')->take(5)->values();

        return view('admin.dashboard', compact('totalUsers', 'usersByType', 'newThisMonth', 'activity'));
    }

    /**
     * Display all users
     */
    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show form to create new user
     */
    public function createUser()
    {
        return view('admin.users.create');
    }

    /**
     * Store new user
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/'
            ],
            'age' => 'required|integer|min:1|max:120',
            'contact_no' => 'required|string|max:20',
            'gender' => 'required|in:male,female,other',
            'birth_date' => 'required|date|before:today',
            'user_type' => 'required|in:admin,doctor,patient,nurse,staff',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'age' => $request->age,
            'contact_no' => $request->contact_no,
            'gender' => $request->gender,
            'birth_date' => $request->birth_date,
            'user_type' => $request->user_type,
        ]);

        return redirect()->route('admin.users')->with('success', 'User created successfully!');
    }

    /**
     * Show user edit form
     */
    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user
     */
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'age' => 'required|integer|min:1|max:120',
            'contact_no' => 'required|string|max:20',
            'gender' => 'required|in:male,female,other',
            'birth_date' => 'required|date|before:today',
            'user_type' => 'required|in:admin,doctor,patient,nurse,staff',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'age' => $request->age,
            'contact_no' => $request->contact_no,
            'gender' => $request->gender,
            'birth_date' => $request->birth_date,
            'user_type' => $request->user_type,
        ]);

        if ($request->password) {
            $request->validate([
                'password' => [
                    'string',
                    'min:8',
                    'confirmed',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/'
                ],
            ]);
            
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.users')->with('success', 'User updated successfully!');
    }

    /**
     * Delete user
     */
    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users')->with('error', 'You cannot delete your own account.');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully!');
    }

    /**
     * Messages sent from the public contact page
     */
    public function messages()
    {
        $messages = \App\Models\ContactMessage::latest()->paginate(15);

        // Opening the inbox marks everything on this page as read
        \App\Models\ContactMessage::whereIn('id', $messages->pluck('id'))->whereNull('read_at')->update(['read_at' => now()]);

        return view('admin.messages', compact('messages'));
    }

    /**
     * Get users by type (AJAX)
     */
    public function getUsersByType($type)
    {
        $users = User::where('user_type', $type)->get();
        return response()->json($users);
    }
}
