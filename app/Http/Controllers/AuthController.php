<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // Menampilkan halaman registrasi
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses registrasi remaja
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'kelas' => 'required|string|max:50',
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'school_code' => 'nullable|string|max:20',
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka, spasi, tanda +, atau -.',
        ]);

        $school = null;

        if (! empty($validated['school_code'])) {
            $school = School::query()
                ->where('kode_unik', strtoupper(trim($validated['school_code'])))
                ->where('is_active', true)
                ->first();

            if (! $school) {
                return back()
                    ->withErrors(['school_code' => 'Kode sekolah tidak valid atau sudah tidak aktif.'])
                    ->withInput();
            }
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'kelas' => $validated['kelas'],
            'sekolah' => $school?->nama,
            'school_id' => $school?->id,
            'school_status' => $school ? 'menunggu' : 'belum_terhubung',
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

    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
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
            if ($user->isPetugas()) {
                $user->forceFill(['email_verified_at' => now()])->save();
            } else {
                return redirect()->route('verification.notice');
            }
        }

        if ($user->role === 'petugas') {
            return redirect()->route('dashboard.admin');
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
