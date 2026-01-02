@extends('layouts.app')

@section('title', 'Perpanjang Sewa')

@section('content')
<div class="mb-3">
    <a href="{{ route('sewa.detail', $sewa->id_sewa) }}" class="btn btn-secondary btn-sm">
        ← Kembali ke Detail
    </a>
</div>

<div class="card fade-in" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title">🔄 Perpanjang Sewa</h3>
    </div>
    <div class="card-body">
        <!-- Info Sewa Saat Ini -->
        <div style="background: var(--bg-input); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <div class="grid-2">
                <div>
                    <div class="small text-muted">Penghuni</div>
                    <div class="fw-semibold">{{ $sewa->penghuni->nama }}</div>
                </div>
                <div>
                    <div class="small text-muted">Kamar</div>
                    <div class="fw-semibold">No. {{ $sewa->no_kamar }} - {{ $sewa->kamar->tipe }}</div>
                </div>
            </div>
            <div class="grid-2 mt-2">
                <div>
                    <div class="small text-muted">Tarif / Bulan</div>
                    <div class="fw-semibold" style="color: #10b981;">Rp {{ number_format($sewa->tarif_bulanan, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="small text-muted">Berakhir Pada</div>
                    <div class="fw-semibold">{{ $sewa->tgl_selesai_rencana->format('d/m/Y') }}</div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('sewa.storePerpanjang', $sewa->id_sewa) }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Perpanjang Durasi *</label>
                <select name="durasi_bulan" id="durasiBulan" class="form-control" required onchange="hitungTanggalBaru()">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}">
                            {{ $i }} Bulan ({{ $i * 30 }} hari)
                        </option>
                    @endfor
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Tanggal Selesai Baru</label>
                <div id="tglSelesaiDisplay" style="font-size: 1.1rem; font-weight: bold; padding: 12px; background: rgba(16, 185, 129, 0.1); border-radius: 8px; color: #10b981;">
                    -
                </div>
                <small class="text-muted">Dihitung otomatis: tanggal selesai lama + (durasi × 30 hari)</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">Tambahan Biaya</label>
                <div id="biayaDisplay" style="font-size: 1.25rem; font-weight: bold; padding: 12px; background: rgba(59, 130, 246, 0.1); border-radius: 8px; color: #3b82f6;">
                    -
                </div>
                <small class="text-muted">Tarif bulanan × durasi perpanjangan</small>
            </div>
            
            <div class="d-flex gap-1">
                <button type="submit" class="btn btn-primary">🔄 Perpanjang Sewa</button>
                <a href="{{ route('sewa.detail', $sewa->id_sewa) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
var tglSelesaiLama = new Date('{{ $sewa->tgl_selesai_rencana->format("Y-m-d") }}');
var tarifBulanan = {{ $sewa->tarif_bulanan }};

function hitungTanggalBaru() {
    var durasiBulan = parseInt(document.getElementById('durasiBulan').value) || 1;
    
    // Hitung tanggal selesai baru (tanggal lama + durasi × 30 hari)
    var tglBaru = new Date(tglSelesaiLama);
    tglBaru.setDate(tglBaru.getDate() + (durasiBulan * 30));
    
    // Format display
    var day = String(tglBaru.getDate()).padStart(2, '0');
    var month = String(tglBaru.getMonth() + 1).padStart(2, '0');
    var year = tglBaru.getFullYear();
    
    document.getElementById('tglSelesaiDisplay').textContent = day + '/' + month + '/' + year;
    
    // Hitung biaya tambahan
    var biaya = tarifBulanan * durasiBulan;
    document.getElementById('biayaDisplay').textContent = 'Rp ' + biaya.toLocaleString('id-ID');
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    hitungTanggalBaru();
});
</script>
@endpush
@endsection
