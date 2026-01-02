@extends('layouts.app')

@section('title', 'Tanggapi Pengaduan')

@section('content')
<div class="mb-3">
    <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary btn-sm">
        ← Kembali
    </a>
</div>

<div class="grid-2">
    <!-- Detail Pengaduan -->
    <div class="card fade-in">
        <div class="card-header">
            <h3 class="card-title">📋 Detail Pengaduan</h3>
            @if($pengaduan->status == 'baru')
                <span class="badge badge-info">Baru</span>
            @elseif($pengaduan->status == 'diproses')
                <span class="badge badge-warning">Diproses</span>
            @else
                <span class="badge badge-success">Selesai</span>
            @endif
        </div>
        <div class="card-body">
            <div class="mb-2">
                <div class="small text-muted">Penghuni</div>
                <div class="fw-semibold">{{ $pengaduan->penghuni->nama ?? '-' }}</div>
            </div>
            
            <div class="mb-2">
                <div class="small text-muted">Tanggal Pengaduan</div>
                <div>{{ $pengaduan->tgl_pengaduan ? $pengaduan->tgl_pengaduan->format('d F Y') : '-' }}</div>
            </div>
            
            <div class="mb-2">
                <div class="small text-muted">Judul</div>
                <div class="fw-semibold">{{ $pengaduan->judul }}</div>
            </div>
            
            <div class="mb-2">
                <div class="small text-muted">Isi Pengaduan</div>
                <div style="background: var(--bg-input); padding: 12px; border-radius: 8px; margin-top: 8px;">
                    {!! nl2br(e($pengaduan->isi)) !!}
                </div>
            </div>
            
            @if($pengaduan->foto)
                <div class="mb-2">
                    <div class="small text-muted">Foto Pendukung</div>
                    <div style="margin-top: 8px;">
                        <a href="{{ asset('uploads/pengaduan/' . $pengaduan->foto) }}" target="_blank">
                            <img src="{{ asset('uploads/pengaduan/' . $pengaduan->foto) }}" alt="Foto Pengaduan" style="max-width: 100%; max-height: 300px; border-radius: 8px; cursor: pointer;">
                        </a>
                    </div>
                </div>
            @endif
            
            @if($pengaduan->tanggapan)
                <div class="mt-3">
                    <div class="small text-muted">Tanggapan Admin</div>
                    <div style="background: rgba(16, 185, 129, 0.1); padding: 12px; border-radius: 8px; margin-top: 8px; border: 1px solid rgba(16, 185, 129, 0.2);">
                        {!! nl2br(e($pengaduan->tanggapan)) !!}
                    </div>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Form Tanggapi -->
    <div class="card fade-in">
        <div class="card-header">
            <h3 class="card-title">✏️ Beri Tanggapan</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('pengaduan.storeTanggapan', $pengaduan->id_pengaduan) }}">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Tanggapan *</label>
                    <textarea name="tanggapan" class="form-control" rows="6" required>{{ old('tanggapan', $pengaduan->tanggapan) }}</textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Ubah Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="diproses" {{ old('status', $pengaduan->status) == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ old('status', $pengaduan->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">💾 Simpan Tanggapan</button>
            </form>
        </div>
    </div>
</div>
@endsection
