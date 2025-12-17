@extends('layouts.app')

@section('title', 'Edit Penghuni')

@section('content')
<div class="mb-3">
    <a href="{{ route('penghuni.index') }}" class="btn btn-secondary btn-sm">
        ← Kembali
    </a>
</div>

<div class="card fade-in" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title">✏️ Edit Penghuni</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('penghuni.update', $penghuni->id_penghuni) }}">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">Nama Penghuni *</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $penghuni->nama) }}" required>
            </div>
            
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $penghuni->no_hp) }}">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="aktif" {{ old('status', $penghuni->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $penghuni->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $penghuni->alamat) }}</textarea>
            </div>
            
            @if($penghuni->user)
                <div class="alert alert-info">
                    <strong>Akun Login:</strong> {{ $penghuni->user->username }}
                </div>
            @endif
            
            <div class="d-flex gap-1">
                <button type="submit" class="btn btn-primary">💾 Update</button>
                <a href="{{ route('penghuni.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
