<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    /**
     * Halaman pemberitahuan bahwa email belum diverifikasi.
     */
    public function notice(Request $request)
    {
        $user = $request->user();

        if (! $user->hasVerifiedEmail() && $user->isPetugas()) {
            // Akun petugas dibuat manual dan dianggap tepercaya.
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($this->dashboardRoute($user));
        }

        return view('auth.verify-email', compact('user'));
    }

    /**
     * Menandai email terverifikasi saat tautan bertanda tangan diklik.
     */
    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($this->dashboardRoute($user))
                ->with('success', 'Email kamu sudah terverifikasi.');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return redirect()->route($this->dashboardRoute($user))
            ->with('success', 'Email berhasil diverifikasi. Selamat datang!');
    }

    /**
     * Mengirim ulang tautan verifikasi.
     */
    public function send(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($this->dashboardRoute($user));
        }

        $user->sendEmailVerificationNotification();

        return back()->with('status', 'Tautan verifikasi baru sudah dikirim ke email kamu.');
    }

    private function dashboardRoute($user): string
    {
        return $user->role === 'petugas'
            ? 'dashboard.admin'
            : 'dashboard.remaja';
    }
}
