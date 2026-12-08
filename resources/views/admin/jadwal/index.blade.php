@extends('layouts.app')

@section('title', 'Kelola Jadwal TTD - Smart TTD')

@section('content')

    <div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div style="display:flex; align-items:center; gap:16px;">
            <div class="feature-icon-box" style="margin-bottom:0; width:48px; height:48px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
            </div>
            <div>
                <h1 style="font-size:22px; font-weight:800; color:var(--maroon); margin-bottom:4px;">
                    Kelola Jadwal Konsumsi TTD
                </h1>
                <p style="font-size:14px; color:var(--text-muted);">
                    Atur kalender dan waktu konsumsi Tablet Tambah Darah untuk seluruh remaja putri.
                </p>
            </div>
        </div>

        <div style="display:flex; gap:10px;">
            <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary btn-sm">
                + Tambah Jadwal Baru
            </a>
            <a href="{{ route('dashboard.admin') }}" class="btn btn-outline btn-sm">
                &larr; Dashboard
            </a>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="card">
        <h2 class="section-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="8" y1="6" x2="21" y2="6"></line>
                <line x1="8" y1="12" x2="21" y2="12"></line>
                <line x1="8" y1="18" x2="21" y2="18"></line>
                <line x1="3" y1="6" x2="3.01" y2="6"></line>
                <line x1="3" y1="12" x2="3.01" y2="12"></line>
                <line x1="3" y1="18" x2="3.01" y2="18"></line>
            </svg>
            Daftar Master Jadwal
        </h2>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width:60px;">No.</th>
                        <th>Hari & Tanggal</th>
                        <th>Waktu (WIB)</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $jadwal)
                        <tr>
                            <td>{{ $jadwals->firstItem() + $loop->index }}</td>
                            <td>
                                <strong>{{ $jadwal->tanggal_jadwal->translatedFormat('l, d F Y') }}</strong>
                            </td>
                            <td>{{ substr($jadwal->jam_jadwal, 0, 5) }} WIB</td>
                            <td>{{ $jadwal->keterangan ?? '-' }}</td>
                            <td>
                                @if($jadwal->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-neutral">Nonaktif</span>
                                @endif
                            </td>
                            <td style="text-align:right; white-space:nowrap;">
                                <div style="display:inline-flex; gap:8px;">
                                    <a href="{{ route('admin.jadwal.edit', $jadwal) }}" class="btn btn-outline btn-sm">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.jadwal.destroy', $jadwal) }}"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini? Data konsumsi terkait mungkin terpengaruh.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:36px; color:#6C8078;">
                                
                                <strong>Belum ada jadwal TTD yang dibuat.</strong>
                                <p style="font-size:13px; margin-top:4px;">Klik tombol "+ Tambah Jadwal Baru" di atas untuk memulai.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:24px;">
            {{ $jadwals->links() }}
        </div>
    </div>

@endsection
