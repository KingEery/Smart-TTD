<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSchoolApproved
{
    /**
     * Siswa yang belum disetujui petugas sekolah hanya boleh membaca
     * dashboard, edukasi, dan profil. Fitur jadwal & bukti diblokir.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->isPengurus() && ! $user->canManageSchool()) {
            return redirect()->route('pengurus.pending');
        }

        if ($user && $user->isRemaja() && ! $user->isSchoolApproved()) {
            return redirect()
                ->route('dashboard.remaja')
                ->with('error', 'Fitur ini aktif setelah petugas sekolah menyetujui keanggotaanmu.');
        }

        return $next($request);
    }
}
