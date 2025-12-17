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
                    <select name="id_sewa" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach($sewa_aktif as $sewa)
                            <option value="{{ $sewa->id_sewa }}" {{ old('id_sewa') == $sewa->id_sewa ? 'selected' : '' }}>
                                Kamar {{ $sewa->no_kamar }} (Tarif: Rp {{ number_format($sewa->tarif_bulanan, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Bulan yang Dibayar *</label>
                    <input type="month" name="bulan_tahun" class="form-control" value="{{ old('bulan_tahun') }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Jumlah Bayar *</label>
                    <input type="number" name="jumlah_bayar" class="form-control" value="{{ old('jumlah_bayar') }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Bukti Transfer *</label>
                    <div class="file-input-wrapper">
                        <input type="file" name="bukti" accept="image/*,.pdf" required>
                        <div class="file-input-label">
                            📤 Klik untuk upload bukti transfer (JPG, PNG, PDF)
                        </div>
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
@endsection
