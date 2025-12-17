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
                    <option value="">-- Pilih Kamar Kosong --</option>
                    @foreach($kamars as $kamar)
                        <option value="{{ $kamar->no_kamar }}" data-tarif="{{ $kamar->harga_per_bulan }}" {{ old('no_kamar') == $kamar->no_kamar ? 'selected' : '' }}>
                            No {{ $kamar->no_kamar }} - {{ $kamar->tipe }} (Rp {{ number_format($kamar->harga_per_bulan, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Tarif Bulanan *</label>
                <input type="number" name="tarif_bulanan" id="tarifInput" class="form-control" value="{{ old('tarif_bulanan') }}" required>
            </div>
            
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Tanggal Mulai *</label>
                    <input type="date" name="tgl_mulai" class="form-control" value="{{ old('tgl_mulai') }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Tanggal Selesai (Rencana) *</label>
                    <input type="date" name="tgl_selesai_rencana" class="form-control" value="{{ old('tgl_selesai_rencana') }}" required>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Catatan</label>
                <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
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
    var tarif = select.options[select.selectedIndex].getAttribute('data-tarif') || '';
    document.getElementById('tarifInput').value = tarif;
}
</script>
@endpush
@endsection
