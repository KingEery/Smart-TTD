<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(Auth::user()->isAdmin() || Auth::user()->isSchoolOperator(), 403);
        $schoolId = Auth::user()->school_id;
        $status = $request->string('status')->toString();
        $search = trim($request->string('q')->toString());
        $statusValid = ['belum_terhubung', 'menunggu', 'disetujui', 'ditolak'];

        if (! in_array($status, $statusValid, true)) {
            $status = '';
        }

        $students = User::query()
            ->where('role', 'remaja')
            ->with('school')
            ->when($schoolId, fn ($query) => $query->where('school_id', $schoolId))
            ->when($status !== '', fn ($query) => $query->where('school_status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('kelas', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $studentGroups = $students->getCollection()->groupBy(
            fn (User $student) => $student->school?->nama ?? 'Belum terhubung ke sekolah'
        );

        $counts = User::query()
            ->where('role', 'remaja')
            ->when($schoolId, fn ($query) => $query->where('school_id', $schoolId))
            ->selectRaw('school_status, COUNT(*) as total')
            ->groupBy('school_status')
            ->pluck('total', 'school_status');

        return view('admin.siswa.index', compact('students', 'studentGroups', 'status', 'search', 'counts'));
    }

    public function approve(User $student)
    {
        $this->authorizeStudent($student);

        if (! $student->school_id) {
            return back()->with('error', 'Siswa belum terhubung ke sekolah mana pun.');
        }

        $student->forceFill([
            'school_status' => 'disetujui',
            'school_verified_at' => now(),
            'school_verified_by' => Auth::id(),
            'sekolah' => $student->school?->nama ?? $student->sekolah,
        ])->save();

        return back()->with('success', "Keanggotaan {$student->name} berhasil disetujui.");
    }

    public function reject(User $student)
    {
        $this->authorizeStudent($student);

        $student->forceFill([
            'school_status' => 'ditolak',
            'school_verified_at' => null,
            'school_verified_by' => null,
        ])->save();

        return back()->with('success', "Keanggotaan {$student->name} ditolak. Siswa dapat memakai kode sekolah lain.");
    }

    private function authorizeStudent(User $student): void
    {
        abort_unless(Auth::user()->isSchoolOperator(), 403);
        abort_unless($student->isRemaja(), 404);

        $schoolId = Auth::user()->school_id;

        abort_if($schoolId && $student->school_id !== $schoolId, 403);
    }
}
