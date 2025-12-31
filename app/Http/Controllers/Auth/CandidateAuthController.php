<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CandidateAuthController extends Controller
{

    protected function redirectTo()
    {
        return route('candidate-login');
    }

    public function register(Request $request){
        $validated = $request->validate([
            'first_name' => 'required|min:2|max:50|regex:/^[a-zA-Z\s]+$/',
            'last_name' => 'required|min:2|max:50|regex:/^[a-zA-Z\s]+$/',
            'phone_number' => 'nullable|min:5|max:50|regex:/^[\d\-\+\(\)\s]+$/',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5|regex:/^[^\s]+$/'
        ],[
            'first_name.regex' => 'First name can only contain letters and spaces.',
            'last_name.regex' => 'Last name can only contain letters and spaces.',
            'phone_number.regex' => 'Phone number can only contain digits, spaces, +, -, and parentheses.',
            'password.regex' => 'Password cannot contain whitespaces or newtabs'
        ]);

        User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone_number' => $validated['phone_number'],
            'company_name' => null,
            'role' => 'candidate'
        ]);

        return redirect()->route('candidate-login')->with('success', 'Registration Successfull!');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:5'
        ]);

        $credentials['role'] = 'candidate';

        if (Auth::attempt($credentials)){
            $request->session()->regenerate();

            return redirect()->route('candidate-dashboard');
        }

        $user = User::where('email', $request->email)->first();
        if ($user && $user->role !== 'candidate'){
            return back()->withInput($request->only('email'))->withErrors(['email' => 'This email is not registered as a candidate']);
        }

        if ($user){
            return back()->withInput($request->only('email'))->withErrors(['password' => 'Incorrect password. Please try again.']);
        }

        return back()->withInput($request->only('email'))->withErrors([
            'email' => 'No account found with this email.',
        ]);
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('candidate-login');
    }
}
