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

        if (! $user->hasVerifiedEmail() && ($user->isAdmin() || $user->isSchoolOperator())) {
            // Akun petugas dibuat manual dan dianggap tepercaya.
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->dashboardRoute());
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
            return redirect()->route($user->dashboardRoute())
                ->with('success', 'Email kamu sudah terverifikasi.');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return redirect()->route($user->dashboardRoute())
            ->with('success', 'Email berhasil diverifikasi. Selamat datang!');
    }

    /**
     * Mengirim ulang tautan verifikasi.
     */
    public function send(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->dashboardRoute());
        }

        $user->sendEmailVerificationNotification();

        return back()->with('status', 'Tautan verifikasi baru sudah dikirim ke email kamu.');
    }
}
