<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Show login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect based on role
            if ($user->isSuperadmin()) {
                return redirect()->intended(route('superadmin.dashboard'));
            }

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            if ($user->isManager()) {
                return redirect()->intended(route('manager.dashboard'));
            }

            return redirect()->intended(route('staff.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Show invitation acceptance form.
     */
    public function showAcceptInvitation(string $token)
    {
        $user = User::where('invitation_token', $token)->first();

        if (!$user || !$user->hasValidInvitation()) {
            return redirect()->route('login')
                ->with('error', 'This invitation link is invalid or has expired.');
        }

        return view('auth.accept-invitation', compact('user', 'token'));
    }

    /**
     * Accept invitation and set password.
     */
    public function acceptInvitation(Request $request, string $token)
    {
        $user = User::where('invitation_token', $token)->first();

        if (!$user || !$user->hasValidInvitation()) {
            return redirect()->route('login')
                ->with('error', 'This invitation link is invalid or has expired.');
        }

        $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->acceptInvitation($request->password);

        Auth::login($user);

        return redirect()->route('staff.dashboard')
            ->with('success', 'Welcome! Your account has been activated.');
    }
}
