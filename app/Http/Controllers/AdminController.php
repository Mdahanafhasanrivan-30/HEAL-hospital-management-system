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
        
        return view('admin.dashboard', compact('totalUsers', 'usersByType'));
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
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully!');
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
