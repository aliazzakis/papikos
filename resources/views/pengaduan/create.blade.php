@extends('layouts.app')

@section('title', 'Buat Pengaduan')

@section('content')
<div class="mb-3">
    <a href="{{ route('pengaduan.saya') }}" class="btn btn-secondary btn-sm">
        ← Kembali
    </a>
</div>

<div class="card fade-in" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title">✏️ Buat Pengaduan Baru</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('pengaduan.store') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Judul Pengaduan *</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" placeholder="contoh: AC Kamar Tidak Dingin" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Isi Pengaduan *</label>
                <textarea name="isi" class="form-control" rows="6" placeholder="Jelaskan secara detail keluhan atau pengaduan Anda..." required>{{ old('isi') }}</textarea>
            </div>
            
            <div class="d-flex gap-1">
                <button type="submit" class="btn btn-primary">📤 Kirim Pengaduan</button>
                <a href="{{ route('pengaduan.saya') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
