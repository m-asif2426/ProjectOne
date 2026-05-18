<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    
    // 1. Login/Signup Page Dikhao
   // Upar wale hissay same rahenge...

public function showLogin()
{
    if(Auth::check()){
        return redirect()->route('welcome');
    }
    return view('auth.login'); // Sirf Login view
}

// *** YE NAYA FUNCTION ADD KAREIN ***
public function showRegister()
{
    if(Auth::check()){
        return redirect()->route('welcome');
    }
    return view('auth.register'); // Sirf Register view
}

public function showAdminRegister()
{
    if(Auth::check()){
        return redirect()->route('welcome');
    }
    return view('auth.admin-register');
}

// Baaki register(), login(), logout() functions wese hi rahenge...
    // 2. Register Logic
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->username, // Filhal name ko username rakh rahe hain
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer'
        ]);

        Auth::login($user); // Register hote hi login kar do

        return redirect()->route('welcome')->with('success', 'Account created successfully!');
    }

    public function adminRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,super_admin',
            'cnic' => 'nullable|string|max:20',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('profile_images', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'cnic' => $request->cnic,
            'profile_image' => $imagePath,
        ]);

        Auth::login($user);

        return redirect()->route('admin.dashboard')->with('success', 'Admin account created successfully!');
    }

    // 3. Login Logic
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        // Check karo ke input Email hai ya Username
        $fieldType = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$fieldType => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            
            // Agar Admin hai to Dashboard, warna Home
            if(Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // Agar user Cart se aya tha to Checkout par bhejo
            // Login success hone par
return redirect()->intended(route('welcome'))->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()->withErrors(['email' => 'Invalid credentials provided.']);
    }

    // 4. Logout Logic
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('welcome')->with('success', 'Logged out successfully');
    }
}