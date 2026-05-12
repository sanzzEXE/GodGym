@extends('layouts.app')
@section('title', 'Tambah Member')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Member</h1>
        <p class="page-subtitle">Isi data member baru</p>
    </div>
    <a href="{{ route('members.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="form-card">
    <form action="{{ route('members.store') }}" method="POST">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input class="form-control" type="text" name="nama"
                    value="{{ old('nama') }}" placeholder="Nama lengkap" />
                @error('nama')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Umur</label>
                <input class="form-control" type="number" name="umur"
                    value="{{ old('umur') }}" placeholder="Umur" min="1" max="100" />
                @error('umur')<span class="field-error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Gender</label>
                <select class="form-control" name="jenis_kelamin">
                    <option value="">Gender</option>
                    <option value="Laki-laki"  {{ old('jenis_kelamin') === 'Laki-laki'  ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan"   {{ old('jenis_kelamin') === 'Perempuan'   ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">No HP</label>
                <input class="form-control" type="text" name="no_hp"
                    value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" />
                @error('no_hp')<span class="field-error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Paket Membership</label>
            <select class="form-control" name="paket">
                <option value="">Pilih paket</option>
                @foreach(['1 Bulan','2 Bulan','5 Bulan','1 Tahun'] as $p)
                    <option value="{{ $p }}" {{ old('paket') === $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
            </select>
            @error('paket')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Simpan Member</button>
            <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection