<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show Register Form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle Register Logic
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password, // auto-hashed by your User model
        ]);

        Auth::login($user); // auto login after registration

        return redirect()->route('dashboard');
    }

    // Show Login Form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle Login Logic
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // prevent session fixation
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ]);
    }

    // Dashboard (only for logged-in users)
    public function dashboard()
    {
        return view('dashboard'); // create a dashboard.blade.php
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.form');
    }
  
// Show user edit form
public function edit($id)
{
    $user = User::findOrFail($id);
    return view('auth.edit', compact('user'));
}

// Handle user update
public function update(Request $request, $id)
{
    $request->validate([
        'email'    => 'required|email|unique:users,email,' . $id,
        'password' => 'nullable|min:6|confirmed',
    ]);

    $user = User::findOrFail($id);
    $user->email = $request->email;

    // Update password only if provided
    if ($request->filled('password')) {
        $user->password = $request->password; // auto-hashed in User model
    }

    $user->save();

    return redirect()->route('dashboard')->with('success', 'User updated successfully!');
}

// Delete user
public function destroy($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('dashboard')->with('success', 'User deleted successfully!');
}

    

}
