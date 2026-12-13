<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CustomAuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('auth.custom-login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            
            // Redirect based on user type
            switch ($user->user_type) {
                case 'admin':
                    return redirect()->intended('/admin/dashboard');
                case 'doctor':
                    return redirect()->intended('/doctor/dashboard');
                case 'nurse':
                    return redirect()->intended('/nurse/dashboard');
                case 'staff':
                    return redirect()->intended('/staff/dashboard');
                case 'patient':
                    return redirect()->intended('/patient/dashboard');
                default:
                    return redirect()->intended('/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show the registration form
     */
    public function showRegistrationForm()
    {
        return view('auth.custom-register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/'
            ],
            'password_confirmation' => 'required|same:password',
            'age' => 'required|integer|min:1|max:120',
            'contact_no' => 'required|string|max:20',
            'gender' => 'required|in:male,female,other',
            'birth_date' => 'required|date|before:today',
            // Admin accounts can only be created by an existing admin
            'user_type' => 'required|in:doctor,patient,nurse,staff',
        ], [
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one digit, and one special character.'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'age' => $request->age,
            'contact_no' => $request->contact_no,
            'gender' => $request->gender,
            'birth_date' => $request->birth_date,
            'user_type' => $request->user_type,
        ]);

        Auth::login($user);

        // Redirect based on user type
        switch ($user->user_type) {
            case 'admin':
                return redirect('/admin/dashboard');
            case 'doctor':
                return redirect('/doctor/dashboard');
            case 'nurse':
                return redirect('/nurse/dashboard');
            case 'staff':
                return redirect('/staff/dashboard');
            case 'patient':
                return redirect('/patient/dashboard');
            default:
                return redirect('/dashboard');
        }
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}
