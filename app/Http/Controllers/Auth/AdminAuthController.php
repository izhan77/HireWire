<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{

    protected function redirectTo()
    {
        return route('admin-login');
    }

    public function register(Request $request){
        $validated = $request->validate([
            'first_name' => 'required|min:2|max:50|regex:/^[a-zA-Z\s]+$/',
            'last_name' => 'required|min:2|max:50|regex:/^[a-zA-Z\s]+$/',
            'company_name' => 'nullable|min:2|max:100|regex:/^[a-zA-Z0-9\s\-\(\)\.]*$/',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5|regex:/^[^\s]+$/'
        ],[
            'first_name.regex' => 'First name can only contain letters and spaces.',
            'last_name.regex' => 'Last name can only contain letters and spaces.',
            'company_name.regex' => 'Company name can only contain letters, numbers, spaces, -, ., (, )',
            'password.regex' => 'Password cannot contain whitespaces or newtabs'
        ]);

        User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone_number' => null,
            'company_name' => $validated['company_name'],
            'role' => 'admin'
        ]);

        return redirect()->route('admin-login')->with('success', 'Registration Successfull!');
    }

    public function login(Request $request){
        
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:5'
        ]);

        $credentials['role'] = 'admin';

        if (Auth::attempt($credentials)){
            $request->session()->regenerate();
            
            return redirect()->route('admin-dashboard');
        }

        $user = User::where('email', $request->email)->first();
        if ($user && $user->role !== 'admin'){
            return back()->withInput($request->only('email'))->withErrors(['email' => 'This email is not registered as an admin']);
        }

        if ($user){
            return back()->withInput($request->only('email'))->withErrors(['password' => 'Incorrect Password. Please try again.']);
        }

        return back()->withInput($request->only('email'))->withErrors(['email' => 'No account found with this email.']);
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin-login');
    }
}
