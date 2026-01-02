@extends('layouts.app')

@section('title', 'Bayar Kos')

@section('content')
<div class="mb-3">
    <a href="{{ route('pembayaran.histori') }}" class="btn btn-secondary btn-sm">
        ← Kembali ke Riwayat
    </a>
</div>

<div class="card fade-in" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title">💳 Bayar Kos</h3>
    </div>
    <div class="card-body">
        @if($sewa_aktif->count() == 0)
            <div class="alert alert-warning">
                ⚠️ Anda tidak memiliki sewa aktif. Silakan hubungi admin.
            </div>
        @else
            <form method="POST" action="{{ route('pembayaran.store') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Pilih Sewa Aktif *</label>
                    <select name="id_sewa" id="sewaSelect" class="form-control" required onchange="updateTarif()">
                        <option value="" data-tarif="0">-- Pilih --</option>
                        @foreach($sewa_aktif as $sewa)
                            <option value="{{ $sewa->id_sewa }}" data-tarif="{{ $sewa->tarif_bulanan }}" {{ old('id_sewa') == $sewa->id_sewa ? 'selected' : '' }}>
                                Kamar {{ $sewa->no_kamar }} (Tarif: Rp {{ number_format($sewa->tarif_bulanan, 0, ',', '.') }}/bulan)
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Bulan Mulai Bayar *</label>
                    <input type="month" name="bulan_tahun" class="form-control" value="{{ old('bulan_tahun', date('Y-m')) }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Jumlah Bulan Dibayar *</label>
                    <select name="jumlah_bulan" id="jumlahBulan" class="form-control" required onchange="hitungTotal()">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ old('jumlah_bulan', 1) == $i ? 'selected' : '' }}>
                                {{ $i }} Bulan
                            </option>
                        @endfor
                    </select>
                    <small class="text-muted">Pilih berapa bulan yang ingin dibayar sekaligus</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Total yang Harus Dibayar</label>
                    <div id="totalDisplay" style="font-size: 1.5rem; font-weight: bold; color: #10b981; padding: 15px; background: rgba(16, 185, 129, 0.1); border-radius: 8px; text-align: center;">
                        Rp 0
                    </div>
                    <input type="hidden" name="jumlah_bayar" id="jumlahBayarInput" value="0">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Bukti Transfer *</label>
                    <div class="file-input-wrapper">
                        <input type="file" name="bukti" id="buktiInput" accept="image/*,.pdf" required onchange="showFileName(this)">
                        <div class="file-input-label" id="buktiLabel">
                            📤 Klik untuk upload bukti transfer (JPG, PNG, PDF)
                        </div>
                    </div>
                    <div id="selectedFileName" style="margin-top: 8px; padding: 10px; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 8px; display: none;">
                        <span style="color: #10b981;">✅ File dipilih:</span> 
                        <strong id="fileNameText"></strong>
                    </div>
                </div>
                
                <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-primary">💾 Kirim Pembayaran</button>
                    <a href="{{ route('pembayaran.histori') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        @endif
    </div>
</div>

@push('scripts')
<script>
var tarifBulanan = 0;

function updateTarif() {
    var select = document.getElementById('sewaSelect');
    tarifBulanan = parseInt(select.options[select.selectedIndex].getAttribute('data-tarif')) || 0;
    hitungTotal();
}

function hitungTotal() {
    var jumlahBulan = parseInt(document.getElementById('jumlahBulan').value) || 1;
    var total = tarifBulanan * jumlahBulan;
    
    document.getElementById('totalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('jumlahBayarInput').value = total;
}

function showFileName(input) {
    var fileName = input.files[0] ? input.files[0].name : '';
    var fileNameDiv = document.getElementById('selectedFileName');
    var fileNameText = document.getElementById('fileNameText');
    
    if (fileName) {
        fileNameText.textContent = fileName;
        fileNameDiv.style.display = 'block';
    } else {
        fileNameDiv.style.display = 'none';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateTarif();
});
</script>
@endpush
@endsection
