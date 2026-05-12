@extends('layouts.app')
@section('title', 'Members')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Members</h1>
        <p class="page-subtitle">{{ $members->count() }} total member terdaftar</p>
    </div>
    <div style="display:flex; gap:10px; align-items:center;">
        <form method="GET" action="{{ route('members.index') }}">
            <div class="search-wrap">
                <span class="search-icon">🔍</span>
                <input class="search-input" type="text" name="search"
                    value="{{ request('search') }}" placeholder="Cari member..."
                    onchange="this.form.submit()" />
            </div>
        </form>
        <a href="{{ route('members.create') }}" class="btn btn-primary">+ Tambah Member</a>
    </div>
</div>
<div class="stats-grid">

   <a href="{{ route('members.index', ['paket' => '1 Bulan']) }}">
    <div class="stat-card">
        <p class="stat-label">Paket 1 Bulan</p>
        <p class="stat-value">{{ $byPaket['1 Bulan'] ?? 0 }}</p>
        <span class="stat-badge badge-blue">Member</span>
    </div>
</a>

   <a href="{{ route('members.index', ['paket' => '2 Bulan']) }}">
    <div class="stat-card">
        <p class="stat-label">Paket 2 Bulan</p>
        <p class="stat-value">{{ $byPaket['2 Bulan'] ?? 0 }}</p>
        <span class="stat-badge badge-green">Member</span>
    </div>
</a>
   <a href="{{ route('members.index', ['paket' => '5 Bulan']) }}">
    <div class="stat-card">
        <p class="stat-label">Paket 5 Bulan</p>
        <p class="stat-value">{{ $byPaket['5 Bulan'] ?? 0 }}</p>
        <span class="stat-badge badge-coral">Member</span>
    </div>
</a>
 <a href="{{ route('members.index', ['paket' => '1 Tahun']) }}">
    <div class="stat-card">
        <p class="stat-label">Paket 1 Tahun</p>
        <p class="stat-value">{{ $byPaket['1 Tahun'] ?? 0 }}</p>
        <span class="stat-badge badge-purple">Member</span>
    </div>
</a>
    <a href="{{ route('members.index') }}" class="btn btn-secondary">
    Reset
</a>
</div>

<div class="table-card">
    <div class="table-card-header">
        <span class="table-card-title">Daftar Member</span>
        @if(request('search'))
            <span class="text-muted" style="font-size:13px;">
                {{ $members->count() }} hasil untuk "{{ request('search') }}"
                <a href="{{ route('members.index') }}" style="color:var(--text-muted); margin-left:8px;">✕ Reset</a>
            </span>
        @endif
    </div>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Umur</th>
                <th>Gender</th>
                <th>No HP</th>
                <th>Paket</th>
                <th>Expired</th>
                <th>Sisa Hari</th>
                <th>Aksi</th>

               
            </tr>
        </thead>
        <tbody>
            @forelse($members as $m)
                @php
                    $inisial = collect(explode(' ', $m->nama))->take(2)->map(fn($w) => strtoupper($w[0]))->join('');
                    $avClass = $m->jenis_kelamin === 'Laki-laki' ? 'av-m' : 'av-f';
                    $paketClass = match($m->paket) {
                        '1 Bulan' => 'p1',
                        '2 Bulan' => 'p2',
                        '5 Bulan' => 'p5',
                        default   => 'p12',
                        
                    };
                @endphp
                <tr>
                    <td>
                        <span class="avatar {{ $avClass }}">{{ $inisial }}</span>
                        {{ $m->nama }}
                    </td>
                    <td>{{ $m->umur }}</td>
                    <td>{{ $m->jenis_kelamin }}</td>
                    <td class="text-muted">{{ $m->no_hp }}</td>
               <td>
    <span class="paket-badge {{ $paketClass }}">
        {{ $m->paket }}
    </span>
</td>

<td>
    @if($m->expired_at)
        {{ \Carbon\Carbon::parse($m->expired_at)->format('d M Y') }}
    @else
        -
    @endif
</td>

<td>
    @if($m->expired_at)

        @php
          
   $sisaHari = intval(now()->diffInDays($m->expired_at, false) - 1);
        @endphp

        @if($sisaHari > 0)
            <span style="color:#6dd28a; font-weight:600;">
                {{ $sisaHari }} hari
            </span>
        @else
            <span style="color:#ff8875; font-weight:600;">
                Expired
            </span>
        @endif

    @else
        -
    @endif
</td>
                    <td>
                        <div class="actions-cell">
                            <a href="{{ route('members.edit', $m->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <form action="{{ route('members.destroy', $m->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus member ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">Belum ada member terdaftar.</div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection