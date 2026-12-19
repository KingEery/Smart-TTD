<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // Menampilkan halaman registrasi
    public function showRegister()
    {
        return view('auth.register', ['type' => request()->routeIs('register.pengurus') || request()->string('type')->toString() === 'pengurus' ? 'pengurus' : 'siswa']);
    }

    // Proses registrasi remaja
    public function register(Request $request)
    {
        if ($request->string('account_type')->toString() === 'pengurus') {
            return $this->registerPengurus($request);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'kelas' => 'required|string|max:50',
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'school_code' => 'required|string|max:20',
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka, spasi, tanda +, atau -.',
        ]);

        $school = null;

        $school = School::query()
            ->where('kode_unik', strtoupper(trim($validated['school_code'])))
            ->where('is_active', true)
            ->first();

        if (! $school) {
            return back()
                ->withErrors(['school_code' => 'Kode sekolah tidak valid atau sudah tidak aktif.'])
                ->withInput();
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'kelas' => $validated['kelas'],
            'sekolah' => $school->nama,
            'school_id' => $school->id,
            'school_status' => 'menunggu',
            'no_hp' => $validated['no_hp'],
            'password' => Hash::make($validated['password']),
        ]);

        $emailGagalDikirim = false;

        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $exception) {
            report($exception);
            $emailGagalDikirim = true;
        }

        Auth::login($user);

        $request->session()->regenerate();

        if ($emailGagalDikirim) {
            return redirect()->route('verification.notice')
                ->with('error', 'Akun berhasil dibuat, tetapi email verifikasi gagal dikirim. Klik kirim ulang.');
        }

        return redirect()->route('verification.notice')
            ->with('status', 'Akun berhasil dibuat. Cek email kamu untuk tautan verifikasi.');
    }

    private function registerPengurus(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'school_name' => 'required|string|max:255',
            'school_address' => 'nullable|string|max:255',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = new User([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'password' => Hash::make($validated['password']),
            'pengurus_status' => 'menunggu',
            'sekolah' => $validated['school_name'],
            'pengurus_school_address' => $validated['school_address'] ?? null,
        ]);
        $user->forceFill(['role' => 'petugas'])->save();

        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $exception) {
            report($exception);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('verification.notice')
            ->with('status', 'Pendaftaran pengurus berhasil. Verifikasi email, lalu tunggu persetujuan admin.');
    }

    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $validated = $request->validate(['email' => 'required|email']);

        $status = PasswordBroker::sendResetLink($validated);

        if ($status === PasswordBroker::RESET_LINK_SENT) {
            return back()->with('status', 'Link reset password sudah dikirim ke email kamu.');
        }

        return back()->withErrors(['email' => 'Email tersebut belum terdaftar.']);
    }

    public function showResetPassword(string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => request()->string('email')->toString(),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $status = PasswordBroker::reset(
            $validated,
            function (User $user, string $password): void {
                $user->forceFill(['password' => $password])->save();
            }
        );

        if ($status === PasswordBroker::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Password berhasil diubah. Silakan login.');
        }

        return back()->withErrors(['email' => 'Link reset password tidak valid atau sudah kedaluwarsa.']);
    }

    // Proses login

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if (! $user->hasVerifiedEmail()) {
            // Akun petugas dibuat manual oleh pengelola dan dianggap tepercaya.
            if ($user->isAdmin() || $user->isSchoolOperator()) {
                $user->forceFill(['email_verified_at' => now()])->save();
            } else {
                return redirect()->route('verification.notice');
            }
        }

        if ($user->isAdmin()) {
            return redirect()->route('dashboard.admin');
        }

        if ($user->isSchoolOperator()) {
            return redirect()->route('dashboard.admin');
        }

        if ($user->isPetugas()) {
            return redirect()->route($user->dashboardRoute());
        }

        if ($user->role === 'remaja') {
            return redirect()->route('dashboard.remaja');
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors([
                'email' => 'Role akun tidak valid. Hubungi petugas.',
            ]);
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout.');
    }
}
