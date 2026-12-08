@extends('layouts.app')

@section('title', 'Kelola Materi Edukasi - Smart TTD')

@section('content')

    <div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div style="display:flex; align-items:center; gap:16px;">
            <div class="feature-icon-box" style="margin-bottom:0; width:48px; height:48px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
            </div>
            <div>
                <h1 style="font-size:22px; font-weight:800; color:var(--maroon); margin-bottom:4px;">
                    Kelola Materi Edukasi Anemia & TTD
                </h1>
                <p style="font-size:14px; color:var(--text-muted);">
                    Atur konten panduan kesehatan, pencegahan anemia, dan aturan konsumsi TTD untuk seluruh pengguna.
                </p>
            </div>
        </div>

        <div style="display:flex; gap:10px;">
            <a href="{{ route('admin.edukasi.create') }}" class="btn btn-primary btn-sm">
                + Tambah Materi Baru
            </a>
            <a href="{{ route('dashboard.admin') }}" class="btn btn-outline btn-sm">
                &larr; Dashboard Admin
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span>{{ session('success') }}</span>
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
            Daftar Modul Edukasi
        </h2>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width:60px;">Urutan</th>
                        <th>Judul Materi</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materis as $materi)
                        <tr>
                            <td>
                                <span class="badge" style="background:#EAF3EF; color:#40544B; font-weight:700;">
                                    #{{ $materi->urutan }}
                                </span>
                            </td>
                            <td>
                                <div style="display:flex; align-items:center; gap:12px;">
                                    @if($materi->gambar_url)
                                        <img src="{{ $materi->gambar_url }}" alt="" style="width:52px; height:52px; object-fit:cover; border-radius:12px; border:1px solid var(--line); flex-shrink:0;">
                                    @endif
                                    <div>
                                        <strong>{{ $materi->judul }}</strong>
                                        <div style="font-size:12px; color:#6C8078; margin-top:2px;">
                                            {{ Str::limit($materi->ringkasan, 75) }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge" style="background:#EEF8F3; color:#145845; text-transform:capitalize;">
                                    {{ str_replace('_', ' ', $materi->kategori) }}
                                </span>
                            </td>
                            <td>
                                @if($materi->is_published)
                                    <span class="badge badge-success">Terbit</span>
                                @else
                                    <span class="badge badge-neutral">Draft</span>
                                @endif
                            </td>
                            <td style="text-align:right; white-space:nowrap;">
                                <div style="display:inline-flex; gap:8px;">
                                    <a href="{{ route('edukasi.show', $materi->slug) }}" target="_blank" class="btn btn-outline btn-sm" title="Pratinjau Artikel">
                                        Lihat
                                    </a>
                                    <a href="{{ route('admin.edukasi.edit', $materi) }}" class="btn btn-outline btn-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.edukasi.destroy', $materi) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus materi ini?')">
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
                            <td colspan="5" style="text-align:center; padding:36px; color:#6C8078;">
                                
                                <strong>Belum ada materi edukasi yang dibuat.</strong>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:24px;">
            {{ $materis->links() }}
        </div>
    </div>

@endsection
