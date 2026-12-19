@extends('layouts.app')

@section('title', 'Monitoring Petugas Sekolah')

@section('content')
<div class="card">
    <h1>Monitoring Petugas Sekolah</h1>
    <p class="page-caption">Pantau petugas sekolah, sekolah, dan siswa yang berada di bawah tanggung jawabnya.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="table-responsive"><table><thead><tr><th>Pengurus</th><th>Sekolah</th><th>Siswa dalam kepengurusan</th><th>Status / Aksi</th></tr></thead><tbody>
    @forelse($pengurus as $item)
        <tr><td><strong>{{ $item->name }}</strong><div>{{ $item->email }}</div><div>{{ $item->no_hp }}</div></td><td>{{ $item->school?->nama ?? $item->sekolah }}<div>{{ $item->school?->alamat ?? $item->pengurus_school_address }}</div></td><td>@if($item->school?->students?->isNotEmpty())<ul style="margin:0;padding-left:18px;">@foreach($item->school->students as $student)<li>{{ $student->name }}{{ $student->kelas ? ' · '.$student->kelas : '' }}</li>@endforeach</ul>@else<span>Belum ada siswa</span>@endif</td><td>@if($item->pengurus_status === 'menunggu')<div style="display:flex;gap:8px"><form action="{{ route('admin.pengurus.approve', $item) }}" method="POST">@csrf<button class="btn btn-primary btn-sm">Setujui & Buat Token</button></form><form action="{{ route('admin.pengurus.reject', $item) }}" method="POST">@csrf<button class="btn btn-outline btn-sm">Tolak</button></form></div>@else<span class="badge badge-success">{{ ucfirst($item->pengurus_status) }}</span>@endif</td></tr>
    @empty<tr><td colspan="4">Belum ada pengurus terdaftar.</td></tr>@endforelse
    </tbody></table></div>
    {{ $pengurus->links() }}
</div>
@endsection
