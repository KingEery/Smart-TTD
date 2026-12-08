<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna yang sedang login.
     */
    public function edit(Request $request)
    {
        return view('profil.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Memperbarui data profil. Perubahan email pada akun remaja
     * mengharuskan verifikasi ulang.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ];

        if ($user->isRemaja()) {
            $rules['kelas'] = 'required|string|max:50';
            $rules['no_hp'] = ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{9,20}$/'];
        }

        $validated = $request->validate($rules, [
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka, spasi, tanda +, atau -.',
        ]);

        $emailBerubah = strcasecmp($validated['email'], $user->email) !== 0;

        $user->fill($validated);

        if ($emailBerubah && $user->isRemaja()) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailBerubah && $user->isRemaja()) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (\Throwable $exception) {
                report($exception);

                return redirect()->route('verification.notice')
                    ->with('error', 'Email diperbarui, tetapi tautan verifikasi gagal dikirim. Klik kirim ulang.');
            }

            return redirect()->route('verification.notice')
                ->with('status', 'Email diperbarui. Cek inbox email baru kamu untuk verifikasi.');
        }

        return redirect()->route('profil.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Memasukkan kode undangan sekolah untuk akun remaja.
     */
    public function joinSchool(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->isRemaja(), 403);

        $validated = $request->validate([
            'school_code' => 'required|string|max:20',
        ]);

        if ($user->isSchoolApproved() && $user->hasSchool()) {
            return back()->withErrors([
                'school_code' => 'Akunmu sudah terverifikasi di sekolah. Hubungi petugas untuk perubahan.',
            ]);
        }

        $school = School::query()
            ->where('kode_unik', strtoupper(trim($validated['school_code'])))
            ->where('is_active', true)
            ->first();

        if (! $school) {
            return back()
                ->withErrors(['school_code' => 'Kode sekolah tidak valid atau sudah tidak aktif.'])
                ->withInput();
        }

        $user->forceFill([
            'school_id' => $school->id,
            'school_status' => 'menunggu',
            'sekolah' => $school->nama,
            'school_verified_at' => null,
            'school_verified_by' => null,
        ])->save();

        return redirect()->route('dashboard.remaja')->with(
            'success',
            'Kode sekolah diterima. Tunggu verifikasi petugas sekolah sebelum mengirim bukti.'
        );
    }

    /**
     * Mengganti kata sandi dengan verifikasi kata sandi lama.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->forceFill([
            'password' => $validated['password'],
        ])->save();

        return redirect()->route('profil.edit')
            ->with('success', 'Kata sandi berhasil diubah.');
    }
}
