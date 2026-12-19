<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SchoolController extends Controller
{
    public function edit()
    {
        $school = Auth::user()->school;

        return view('admin.sekolah.edit', compact('school'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        abort_unless($user->isSchoolOperator(), 403);

        if ($user->school_id) {
            return redirect()
                ->route('admin.sekolah.edit')
                ->with('error', 'Akun ini sudah terhubung ke sekolah.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($validated, $user) {
            $school = School::create([
                'nama' => $validated['nama'],
                'alamat' => $validated['alamat'] ?? null,
                'kode_unik' => School::generateKodeUnik(),
                'is_active' => true,
                'created_by' => $user->id,
            ]);

            $user->forceFill([
                'school_id' => $school->id,
                'school_status' => 'disetujui',
                'sekolah' => $school->nama,
                'school_verified_at' => now(),
                'school_verified_by' => $user->id,
            ])->save();
        });

        return redirect()
            ->route('admin.sekolah.edit')
            ->with('success', 'Sekolah berhasil dibuat. Bagikan kode undangan ke siswa.');
    }

    public function update(Request $request, School $school)
    {
        $this->authorizeSchool($school);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:500',
        ]);

        $school->update($validated);

        User::query()
            ->where('school_id', $school->id)
            ->update(['sekolah' => $school->nama]);

        return redirect()
            ->route('admin.sekolah.edit')
            ->with('success', 'Profil sekolah berhasil diperbarui.');
    }

    public function regenerateToken(School $school)
    {
        $this->authorizeSchool($school);

        $school->update(['kode_unik' => School::generateKodeUnik()]);

        return redirect()
            ->route('admin.sekolah.edit')
            ->with('success', 'Kode undangan baru berhasil dibuat. Kode lama tidak berlaku lagi.');
    }

    public function toggleActive(School $school)
    {
        $this->authorizeSchool($school);

        $school->update(['is_active' => ! $school->is_active]);

        return redirect()
            ->route('admin.sekolah.edit')
            ->with(
                'success',
                $school->is_active
                    ? 'Sekolah diaktifkan kembali.'
                    : 'Sekolah dinonaktifkan. Siswa baru tidak bisa memakai kodenya.'
            );
    }

    private function authorizeSchool(School $school): void
    {
        $user = Auth::user();

        abort_unless($user->isSchoolOperator(), 403);
        abort_if($user->school_id && $user->school_id !== $school->id, 403);
    }
}
