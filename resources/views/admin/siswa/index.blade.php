@extends('layouts.app')

@section('title', 'Siswa - Smart TTD')

@section('content')

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap;">
            <div>
                <span class="kicker">Verifikasi siswa</span>
                <h1 class="section-title" style="margin-bottom:4px;">Siswa sekolah</h1>
                <p class="page-caption" style="margin-bottom:0;">
                    Setujui siswa yang memakai kode sekolahmu. Sebelum disetujui, fitur jadwal dan bukti mereka terkunci.
                </p>
            </div>

            <a href="{{ route('admin.sekolah.edit') }}" class="btn btn-outline btn-sm">
                Lihat kode sekolah
            </a>
        </div>

        <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:18px;">
            @php
                $totalSemua = $counts->sum();
            @endphp
            <span class="badge badge-neutral">Semua {{ $totalSemua }}</span>
            <span class="badge badge-warning">Menunggu {{ $counts['menunggu'] ?? 0 }}</span>
            <span class="badge badge-success">Disetujui {{ $counts['disetujui'] ?? 0 }}</span>
            <span class="badge badge-danger">Ditolak {{ $counts['ditolak'] ?? 0 }}</span>
            <span class="badge badge-neutral">Belum terhubung {{ $counts['belum_terhubung'] ?? 0 }}</span>
        </div>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('admin.siswa.index') }}" class="filter-bar" style="margin-bottom:18px;">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, atau kelas..." style="flex:1; min-width:220px;">
            <select name="status">
                <option value="">Semua status</option>
                <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="disetujui" {{ $status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="belum_terhubung" {{ $status === 'belum_terhubung' ? 'selected' : '' }}>Belum terhubung</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
            @if($search !== '' || $status !== '')
                <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Sekolah</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>
                                <strong>{{ $student->name }}</strong>
                                <div style="font-size:12px; color:var(--muted); margin-top:2px;">{{ $student->email }}</div>
                                @if($student->no_hp)
                                    <div style="font-size:12px; color:var(--muted);">{{ $student->no_hp }}</div>
                                @endif
                            </td>
                            <td>{{ $student->kelas ?: '-' }}</td>
                            <td>{{ $student->school?->nama ?? $student->sekolah ?? '-' }}</td>
                            <td>
                                @php
                                    $badge = match ($student->school_status) {
                                        'disetujui' => 'badge-success',
                                        'ditolak' => 'badge-danger',
                                        'menunggu' => 'badge-warning',
                                        default => 'badge-neutral',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ $student->schoolStatusLabel() }}</span>
                            </td>
                            <td style="text-align:right; white-space:nowrap;">
                                @if($student->school_status !== 'disetujui')
                                    <form action="{{ route('admin.siswa.approve', $student) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm" @disabled(! $student->school_id)>Setujui</button>
                                    </form>
                                @endif

                                @if($student->school_status !== 'ditolak')
                                    <form action="{{ route('admin.siswa.reject', $student) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-outline btn-sm">Tolak</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.siswa.approve', $student) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary btn-sm" @disabled(! $student->school_id)>Setujui</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:36px; color:var(--muted);">
                                <strong>Belum ada siswa yang cocok.</strong>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $students->links() }}
        </div>
    </div>

@endsection
