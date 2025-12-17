@extends('layouts.app')

@section('title', 'Edit Kamar')

@section('content')
<div class="mb-3">
    <a href="{{ route('kamar.index') }}" class="btn btn-secondary btn-sm">
        ← Kembali
    </a>
</div>

<div class="card fade-in" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title">✏️ Edit Kamar {{ $kamar->no_kamar }}</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('kamar.update', $kamar->no_kamar) }}">
            @csrf
            @method('PUT')
            
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">No Kamar</label>
                    <input type="number" class="form-control" value="{{ $kamar->no_kamar }}" disabled>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Lantai *</label>
                    <input type="number" name="lantai" class="form-control" value="{{ old('lantai', $kamar->lantai) }}" required>
                </div>
            </div>
            
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Tipe *</label>
                    <input type="text" name="tipe" class="form-control" value="{{ old('tipe', $kamar->tipe) }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Harga per Bulan *</label>
                    <input type="number" name="harga_per_bulan" class="form-control" value="{{ old('harga_per_bulan', $kamar->harga_per_bulan) }}" required>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Fasilitas</label>
                <textarea name="fasilitas" class="form-control" rows="3">{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Status *</label>
                <select name="status" class="form-control" required>
                    <option value="kosong" {{ old('status', $kamar->status) == 'kosong' ? 'selected' : '' }}>Kosong</option>
                    <option value="terisi" {{ old('status', $kamar->status) == 'terisi' ? 'selected' : '' }}>Terisi</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $kamar->keterangan) }}</textarea>
            </div>
            
            <div class="d-flex gap-1">
                <button type="submit" class="btn btn-primary">💾 Update</button>
                <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
