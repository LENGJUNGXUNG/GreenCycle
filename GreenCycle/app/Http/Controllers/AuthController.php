<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Zone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    /**
     * Load zones for registration form; tolerate missing tables during early setup.
     */
    public function showRegister(): View
    {
        try {
            $zones = Zone::orderBy('name')->get();
        } catch (Throwable $exception) {
            $zones = collect();
        }

        return view('auth.register', [
            'zones' => $zones,
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['required', 'string', 'max:25'],
            'address' => ['required', 'string', 'max:500'],
            'zone_id' => ['required', 'exists:zones,id'],
        ]);

        // All self-registered accounts default to resident role.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'zone_id' => $validated['zone_id'],
            'role' => 'resident',
        ]);

        Auth::login($user);

        return $this->redirectByRole($user->role);
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
        }

        // Regenerate session ID after login to prevent fixation attacks.
        $request->session()->regenerate();

        return $this->redirectByRole(Auth::user()->role);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function dashboardRedirect(): RedirectResponse
    {
        return $this->redirectByRole(Auth::user()->role);
    }

    private function redirectByRole(string $role): RedirectResponse
    {
        // Centralized role redirect mapping keeps route decisions consistent.
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'staff' => redirect()->route('staff.dashboard'),
            default => redirect()->route('resident.dashboard'),
        };
    }
}
