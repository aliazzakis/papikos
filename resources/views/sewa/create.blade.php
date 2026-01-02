@extends('layouts.app')

@section('title', 'Tambah Sewa Kamar')

@section('content')
<div class="mb-3">
    <a href="{{ route('sewa.index') }}" class="btn btn-secondary btn-sm">
        ← Kembali
    </a>
</div>

<div class="card fade-in" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title">➕ Tambah Sewa Kamar</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('sewa.store') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Penghuni *</label>
                <select name="id_penghuni" class="form-control" required>
                    <option value="">-- Pilih Penghuni --</option>
                    @foreach($penghunis as $penghuni)
                        <option value="{{ $penghuni->id_penghuni }}" {{ old('id_penghuni') == $penghuni->id_penghuni ? 'selected' : '' }}>
                            {{ $penghuni->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Kamar *</label>
                <select name="no_kamar" class="form-control" id="kamarSelect" required onchange="setTarif()">
                    <option value="" data-tarif="0">-- Pilih Kamar Kosong --</option>
                    @foreach($kamars as $kamar)
                        <option value="{{ $kamar->no_kamar }}" data-tarif="{{ $kamar->harga_per_bulan }}" {{ old('no_kamar') == $kamar->no_kamar ? 'selected' : '' }}>
                            No {{ $kamar->no_kamar }} - {{ $kamar->tipe }} (Rp {{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}/bulan)
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Tarif Bulanan</label>
                <div id="tarifDisplay" style="font-size: 1.25rem; font-weight: bold; color: #10b981; padding: 12px; background: rgba(16, 185, 129, 0.1); border-radius: 8px;">
                    Pilih kamar terlebih dahulu
                </div>
                <small class="text-muted">Tarif diambil otomatis dari harga kamar yang dipilih</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">Tanggal Mulai Sewa *</label>
                <input type="date" name="tgl_mulai" class="form-control" value="{{ old('tgl_mulai', date('Y-m-d')) }}" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Catatan</label>
                <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
            </div>
            
            <div style="background: rgba(59, 130, 246, 0.1); padding: 12px; border-radius: 8px; margin-bottom: 15px;">
                <div class="small" style="color: #3b82f6;">
                    ℹ️ <strong>Info:</strong> Sistem penyewaan berlanjut tanpa batas waktu. Penghuni dapat membayar untuk bulan yang diinginkan kapan saja.
                </div>
            </div>
            
            <div class="d-flex gap-1">
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
                <a href="{{ route('sewa.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function setTarif() {
    var select = document.getElementById('kamarSelect');
    var tarif = parseInt(select.options[select.selectedIndex].getAttribute('data-tarif')) || 0;
    var tarifDisplay = document.getElementById('tarifDisplay');
    
    if (tarif > 0) {
        tarifDisplay.textContent = 'Rp ' + tarif.toLocaleString('id-ID') + ' / bulan';
    } else {
        tarifDisplay.textContent = 'Pilih kamar terlebih dahulu';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    setTarif();
});
</script>
@endpush
@endsection
