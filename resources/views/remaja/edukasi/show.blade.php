@extends('layouts.app')

@section('title', $edukasi->judul . ' - Smart TTD')

@section('content')

    <div style="margin-bottom:16px;">
        <a href="{{ route('remaja.edukasi.index') }}" class="btn btn-outline btn-sm">
            &larr; Kembali ke Daftar Edukasi
        </a>
    </div>

    <!-- Article Content Card -->
    <div class="card" style="padding:32px; border-radius:22px; border:1px solid var(--border-card);">
        <div style="margin-bottom:20px; padding-bottom:18px; border-bottom:1px solid #D9EFE6;">
            <div style="display:flex; gap:8px; align-items:center; margin-bottom:8px;">
                <span class="badge" style="background:#D9EFE6; color:#145845; font-size:12px; font-weight:700;">
                    MODUL {{ $edukasi->urutan }}
                </span>
                <span style="font-size:13px; color:#6C8078;">&bull; Panduan Kesehatan SMART-TTD</span>
            </div>

            <h1 style="font-size:26px; font-weight:800; color:var(--wine); line-height:1.3; margin-bottom:10px;">
                {{ $edukasi->judul }}
            </h1>

            @if($edukasi->ringkasan)
                <p style="font-size:15px; color:#40544B; line-height:1.6; font-style:italic;">
                    {{ $edukasi->ringkasan }}
                </p>
            @endif
        </div>

        @if($edukasi->gambar_url)
            <img src="{{ $edukasi->gambar_url }}" alt="Foto {{ $edukasi->judul }}" style="width:100%; max-height:380px; object-fit:cover; border-radius:18px; border:1px solid var(--line); margin-bottom:26px;">
        @endif

        <!-- Render Markdown Content -->
        <div class="article-body" style="font-size:15px; line-height:1.75; color:#40544B;">
            {!! \Illuminate\Support\Str::markdown($edukasi->isi) !!}
        </div>

        <!-- Rujukan Resmi Footer Box -->
        <div style="margin-top:36px; padding:18px; border-radius:14px; background:#F4F8F6; border:1px solid #DDE8E2; font-size:13px; color:#6C8078;">
            <div style="font-weight:700; color:#145845; margin-bottom:4px; display:flex; align-items:center; gap:6px;">
                <span>Sumber rujukan resmi:</span>
            </div>
            <p>Materi disadur dari Panduan Resmi SMART-TTD, Kementerian Kesehatan Republik Indonesia (Kemenkes RI), dan Pedoman Suplementasi Zat Besi Organisasi Kesehatan Dunia (WHO).</p>
        </div>
    </div>

    <!-- Modul Lainnya -->
    @if(isset($materisLain) && $materisLain->count() > 0)
        <div style="margin-top:32px;">
            <h3 class="section-title">
                Pelajari Modul Lainnya
            </h3>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:16px;">
                @foreach($materisLain as $lain)
                    <div class="card" style="margin-bottom:0; padding:18px; border:1px solid var(--border-card);">
                        <span class="badge" style="background:#EEF8F3; color:#1F7A63; font-size:11px; margin-bottom:6px;">
                            Modul {{ $lain->urutan }}
                        </span>
                        <h4 style="font-size:15px; font-weight:700; color:#12211C; margin-bottom:6px; line-height:1.3;">
                            {{ $lain->judul }}
                        </h4>
                        <p style="font-size:12.5px; color:#6C8078; line-height:1.5; margin-bottom:12px;">
                            {{ Str::limit($lain->ringkasan, 80) }}
                        </p>
                        <a href="{{ route('remaja.edukasi.show', $lain->slug) }}" class="btn btn-outline btn-sm" style="width:100%;">
                            Baca Modul Ini &rarr;
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

@endsection
