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
        <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Judul Pengaduan *</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" placeholder="contoh: AC Kamar Tidak Dingin" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Isi Pengaduan *</label>
                <textarea name="isi" class="form-control" rows="6" placeholder="Jelaskan secara detail keluhan atau pengaduan Anda..." required>{{ old('isi') }}</textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Foto Pendukung (Opsional)</label>
                <div class="file-input-wrapper">
                    <input type="file" name="foto" id="fotoInput" accept="image/*" onchange="showFotoName(this)">
                    <div class="file-input-label" id="fotoLabel">
                        📷 Klik untuk upload foto pendukung (JPG, PNG - Max 2MB)
                    </div>
                </div>
                <div id="selectedFotoName" style="margin-top: 8px; padding: 10px; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 8px; display: none;">
                    <span style="color: #10b981;">✅ Foto dipilih:</span> 
                    <strong id="fotoNameText"></strong>
                </div>
                <small class="text-muted">Upload foto sebagai bukti pendukung pengaduan Anda</small>
            </div>
            
            <div class="d-flex gap-1">
                <button type="submit" class="btn btn-primary">📤 Kirim Pengaduan</button>
                <a href="{{ route('pengaduan.saya') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function showFotoName(input) {
    var fileName = input.files[0] ? input.files[0].name : '';
    var fileNameDiv = document.getElementById('selectedFotoName');
    var fileNameText = document.getElementById('fotoNameText');
    
    if (fileName) {
        fileNameText.textContent = fileName;
        fileNameDiv.style.display = 'block';
    } else {
        fileNameDiv.style.display = 'none';
    }
}
</script>
@endpush
@endsection
