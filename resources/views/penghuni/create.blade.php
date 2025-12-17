@extends('layouts.app')

@section('title', 'Tambah Penghuni')

@section('content')
<div class="mb-3">
    <a href="{{ route('penghuni.index') }}" class="btn btn-secondary btn-sm">
        ← Kembali
    </a>
</div>

<div class="card fade-in" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title">➕ Tambah Penghuni Baru</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('penghuni.store') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Nama Penghuni *</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
            </div>
            
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3">{{ old('alamat') }}</textarea>
            </div>
            
            <div class="section-divider">
                <span>Akun Login (Opsional)</span>
            </div>
            
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" value="{{ old('username') }}" placeholder="Kosongkan jika tidak buat akun">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 4 karakter">
                </div>
            </div>
            
            <p class="small text-muted mb-3">* Isi username dan password untuk membuat akun login penghuni</p>
            
            <div class="d-flex gap-1">
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
                <a href="{{ route('penghuni.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
