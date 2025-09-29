<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;

class AuthController extends Controller
{


    public function dashboard()
    {
        
        $students = Student::orderBy('id', 'desc')->paginate(5)->onEachSide(0);

        return view('dashboard',compact('students'));
    }
    public function showRegisterForm()
    {
        return view('signup.register');
    }

    public function register(Request $request)
    {
        // Validate form data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Create user
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registration successful!');
    }


    public function showLoginForm()
    {
        return view('signup.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email:rfc,dns',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Prevent session fixation
            return redirect()->route('dashboard.show')->with('success', 'Login successful!');
        }

        return redirect()->route('login')->withErrors(['Invalid credentials.']);
    }
}
