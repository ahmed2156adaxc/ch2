<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'security_question' => 'required|string',
            'security_answer' => 'required|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'security_question' => $request->security_question,
            'security_answer' => $request->security_answer, // Storing as plain text for simplicity per lab implication, but hashing is better practice. Sticking to simple for now.
        ]);

        Auth::login($user);

        return redirect()->route('profile.show');
    }

    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('profile');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // Forgot Password Flow

    public function forgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function processForgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        // Store email in session to verify answer later
        session(['reset_email' => $request->email]);

        return redirect()->route('auth.security_question');
    }

    public function securityQuestionForm()
    {
        if (!session('reset_email')) {
            return redirect()->route('login');
        }

        $user = User::where('email', session('reset_email'))->firstOrFail();

        return view('auth.security-question', ['question' => $user->security_question]);
    }

    public function verifySecurityQuestion(Request $request)
    {
        $request->validate(['security_answer' => 'required']);

        if (!session('reset_email')) {
            return redirect()->route('login');
        }

        $user = User::where('email', session('reset_email'))->firstOrFail();

        if ($request->security_answer === $user->security_answer) {
            session(['security_verified' => true]);
            return redirect()->route('auth.reset_password');
        }

        return back()->withErrors(['security_answer' => 'Incorrect answer.']);
    }

    public function resetPasswordForm()
    {
        if (!session('security_verified') || !session('reset_email')) {
            return redirect()->route('login');
        }
        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        if (!session('security_verified') || !session('reset_email')) {
            return redirect()->route('login');
        }

        $request->validate(['password' => 'required|min:8|confirmed']);

        $user = User::where('email', session('reset_email'))->firstOrFail();
        $user->update(['password' => Hash::make($request->password)]);

        // Clean up session
        session()->forget(['reset_email', 'security_verified']);

        return redirect()->route('login')->with('status', 'Password reset successfully!');
    }
}
