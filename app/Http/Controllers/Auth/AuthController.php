<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'phone'    => 'required|string',
            'password' => 'required|string',
        ]);

        // Allow login with phone OR email
        $user = User::where('phone', $credentials['phone'])
            ->orWhere('email', $credentials['phone'])
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['phone' => __('messages.invalid_credentials')])
                ->withInput($request->only('phone'));
        }

        Auth::login($user, $request->boolean('remember'));

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->intended(route('home'))->with('success', __('messages.welcome_back', ['name' => $user->name]));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:120',
            'phone'       => 'required|string|unique:users,phone|max:20',
            'email'       => 'nullable|email|max:120',
            'password'    => 'required|string|min:6|confirmed',
            'address'     => 'nullable|string|max:500',
            'city'        => 'nullable|string|max:60',
            'district'    => 'nullable|string|max:60',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'phone'    => $validated['phone'],
            'email'    => $validated['email'] ?? null,
            'password' => $validated['password'],
            'address'  => $validated['address'] ?? null,
            'city'     => $validated['city'] ?? null,
            'district' => $validated['district'] ?? null,
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', __('messages.account_created', ['name' => $user->name]));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', __('messages.logged_out'));
    }
}
