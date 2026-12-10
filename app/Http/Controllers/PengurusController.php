<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengurusController extends Controller
{
    public function pending(Request $request): RedirectResponse|View
    {
        $user = $request->user();

        if (! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        if ($user->canManageSchool()) {
            return redirect()->route('dashboard.pengurus');
        }

        return view('pengurus.pending', ['ditolak' => $user->pengurus_status === 'ditolak']);
    }

    public function index(): View
    {
        $pengurus = User::query()
            ->where('role', 'pengurus')
            ->where('pengurus_status', 'menunggu')
            ->latest()
            ->paginate(15);

        return view('admin.pengurus.index', compact('pengurus'));
    }

    public function approve(User $user): RedirectResponse
    {
        abort_unless($user->isPengurus() && $user->pengurus_status === 'menunggu', 404);

        DB::transaction(function () use ($user): void {
            $school = School::create([
                'nama' => $user->sekolah,
                'alamat' => $user->pengurus_school_address,
                'kode_unik' => School::generateKodeUnik(),
                'is_active' => true,
                'created_by' => $user->id,
            ]);

            $user->forceFill([
                'pengurus_status' => 'disetujui',
                'pengurus_approved_at' => now(),
                'pengurus_approved_by' => Auth::id(),
                'school_id' => $school->id,
                'school_status' => 'disetujui',
                'school_verified_at' => now(),
                'school_verified_by' => Auth::id(),
            ])->save();
        });

        return redirect()->route('admin.pengurus.index')
            ->with('success', "Pengurus {$user->name} disetujui dan token sekolah dibuat.");
    }

    public function reject(User $user): RedirectResponse
    {
        abort_unless($user->isPengurus() && $user->pengurus_status === 'menunggu', 404);

        $user->forceFill(['pengurus_status' => 'ditolak'])->save();

        return redirect()->route('admin.pengurus.index')
            ->with('success', "Pendaftaran pengurus {$user->name} ditolak.");
    }
}
