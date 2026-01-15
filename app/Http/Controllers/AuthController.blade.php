<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Show Login Form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Process Login
    public function login(Request $request)
    {
        // Validasi input tidak boleh kosong
        if (empty($request->email) || empty($request->password)) {
            return back()->withErrors(['error' => 'Username/Password incorrect'])->withInput();
        }

        // Validasi format email
        if (!filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
            return back()->withErrors(['error' => 'Username/Password incorrect'])->withInput();
        }

        // Validasi domain email (tidak boleh domain yang tidak valid)
        $email = $request->email;
        $domain = substr(strrchr($email, "@"), 1);
        
        $invalidDomains = ['ganteng.com', 'test.com']; // tambahkan domain invalid lainnya
        if (in_array($domain, $invalidDomains)) {
            return back()->withErrors(['error' => 'Username/Password incorrect'])->withInput();
        }

        // Validasi password minimal 8 karakter
        if (strlen($request->password) < 8) {
            return back()->withErrors(['error' => 'Username/Password incorrect'])->withInput();
        }

        // Cek kredensial di database
        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->hashed_password)) {
            Auth::login($user);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['error' => 'Username/Password incorrect'])->withInput();
    }

    // Show Register Form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Process Register
    public function register(Request $request)
    {
        // Validasi backend
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Username/Password incorrect',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password harus minimal 8 karakter',
            'password.confirmed' => 'Password tidak cocok',
        ]);

        // Validasi domain email
        $email = $request->email;
        $domain = substr(strrchr($email, "@"), 1);
        
        $invalidDomains = ['ganteng.com', 'test.com'];
        if (in_array($domain, $invalidDomains)) {
            return back()->withErrors(['email' => 'Username/Password incorrect'])->withInput();
        }

        // Simpan user dengan hashed password
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'hashed_password' => Hash::make($request->password),
        ]);

        // Auto login setelah register
        Auth::login($user);

        return redirect()->route('admin.dashboard')->with('success', 'Registrasi berhasil!');
    }

    // Show Forgot Password Form
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Process Forgot Password
    public function forgotPassword(Request $request)
    {
        // Validasi email tidak boleh kosong
        if (empty($request->email)) {
            return back()->withErrors(['error' => 'Email tidak boleh kosong'])->withInput();
        }

        // Validasi format email
        if (!filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
            return back()->withErrors(['error' => 'Email Anda Salah'])->withInput();
        }

        // Cek apakah email ada di database
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['error' => 'Email Anda Salah'])->withInput();
        }

        // Generate OTP (6 digit)
        $otp = rand(100000, 999999);
        
        // Generate temporary password
        $tempPassword = Str::random(10);
        
        // Update user dengan OTP dan temporary password
        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(15);
        $user->hashed_password = Hash::make($tempPassword);
        $user->save();

        // Kirim email dengan SMTP
        try {
            Mail::send('emails.forgot-password', [
                'otp' => $otp,
                'tempPassword' => $tempPassword,
                'name' => $user->name
            ], function($message) use ($user) {
                $message->to($user->email);
                $message->subject('Reset Password - Sleepy Panda');
            });

            return back()->with('success', 'Password dan OTP telah dikirim ke email Anda!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal mengirim email. Silakan coba lagi.']);
        }
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}