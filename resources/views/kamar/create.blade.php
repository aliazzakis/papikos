@extends('layouts.app')

@section('title', 'Tambah Kamar')

@section('content')
<div class="mb-3">
    <a href="{{ route('kamar.index') }}" class="btn btn-secondary btn-sm">
        ← Kembali
    </a>
</div>

<div class="card fade-in" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title">➕ Tambah Kamar Baru</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('kamar.store') }}">
            @csrf
            
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">No Kamar *</label>
                    <input type="number" name="no_kamar" class="form-control" value="{{ old('no_kamar') }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Lantai *</label>
                    <input type="number" name="lantai" class="form-control" value="{{ old('lantai') }}" required>
                </div>
            </div>
            
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Tipe *</label>
                    <input type="text" name="tipe" class="form-control" value="{{ old('tipe') }}" placeholder="contoh: Standard, Deluxe, Suite" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Harga per Bulan *</label>
                    <input type="number" name="harga_per_bulan" class="form-control" value="{{ old('harga_per_bulan') }}" required>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Fasilitas</label>
                <textarea name="fasilitas" class="form-control" rows="3" placeholder="contoh: AC, Wifi, Kamar Mandi Dalam">{{ old('fasilitas') }}</textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Status *</label>
                <select name="status" class="form-control" required>
                    <option value="kosong" {{ old('status') == 'kosong' ? 'selected' : '' }}>Kosong</option>
                    <option value="terisi" {{ old('status') == 'terisi' ? 'selected' : '' }}>Terisi</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan') }}</textarea>
            </div>
            
            <div class="d-flex gap-1">
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
                <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
