@extends('layouts.app')

@section('title', 'Approval Pengurus')

@section('content')
<div class="card">
    <h1>Approval Pengurus Sekolah</h1>
    <p class="page-caption">Setujui pendaftaran untuk membuat sekolah dan token siswa secara otomatis.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="table-responsive"><table><thead><tr><th>Pengurus</th><th>Sekolah</th><th>Email</th><th>Aksi</th></tr></thead><tbody>
    @forelse($pengurus as $item)
        <tr><td><strong>{{ $item->name }}</strong><div>{{ $item->no_hp }}</div></td><td>{{ $item->sekolah }}<div>{{ $item->pengurus_school_address }}</div></td><td>{{ $item->email }}</td><td style="display:flex;gap:8px"><form action="{{ route('admin.pengurus.approve', $item) }}" method="POST">@csrf<button class="btn btn-primary btn-sm">Setujui & Buat Token</button></form><form action="{{ route('admin.pengurus.reject', $item) }}" method="POST">@csrf<button class="btn btn-outline btn-sm">Tolak</button></form></td></tr>
    @empty<tr><td colspan="4">Belum ada pendaftaran pengurus yang menunggu.</td></tr>@endforelse
    </tbody></table></div>
    {{ $pengurus->links() }}
</div>
@endsection
