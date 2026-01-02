@extends('layouts.app')

@section('title', 'Detail Sewa Kamar')

@section('content')
<div class="mb-3">
    <a href="{{ route('sewa.index') }}" class="btn btn-secondary btn-sm">
        ← Kembali
    </a>
</div>

<div class="grid-2">
    <!-- Info Sewa -->
    <div class="card fade-in">
        <div class="card-header">
            <h3 class="card-title">📋 Informasi Sewa</h3>
            @if($sewa->status == 'aktif')
                <span class="badge badge-success">Aktif</span>
            @else
                <span class="badge badge-secondary">Selesai</span>
            @endif
        </div>
        <div class="card-body">
            <div class="mb-2">
                <div class="small text-muted">Penghuni</div>
                <div class="fw-semibold">{{ $sewa->penghuni->nama ?? '-' }}</div>
            </div>
            
            <div class="mb-2">
                <div class="small text-muted">No Kamar</div>
                <div class="fw-semibold">{{ $sewa->no_kamar }} - {{ $sewa->kamar->tipe ?? '-' }}</div>
            </div>
            
            <div class="mb-2">
                <div class="small text-muted">Tanggal Mulai Sewa</div>
                <div>{{ $sewa->tgl_mulai->format('d/m/Y') }}</div>
            </div>
            
            <div class="mb-2">
                <div class="small text-muted">Tarif per Bulan</div>
                <div class="fw-semibold" style="color: #10b981;">Rp {{ number_format($sewa->tarif_bulanan, 0, ',', '.') }}</div>
            </div>
            
            <div class="mb-2">
                <div class="small text-muted">Total Bulan Lunas</div>
                <div class="fw-semibold">{{ $sewa->jumlah_bulan_lunas }} Bulan</div>
            </div>
        </div>
    </div>

    <!-- Ringkasan -->
    <div class="card fade-in">
        <div class="card-header">
            <h3 class="card-title">💰 Ringkasan Pembayaran</h3>
        </div>
        <div class="card-body">
            <div class="mb-3" style="text-align: center; padding: 20px; background: rgba(16, 185, 129, 0.1); border-radius: 12px;">
                <div class="small text-muted mb-1">Total Sudah Dibayar</div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #10b981;">
                    Rp {{ number_format($sewa->total_terbayar, 0, ',', '.') }}
                </div>
            </div>
            
            <div style="background: rgba(59, 130, 246, 0.1); padding: 12px; border-radius: 8px;">
                <div class="small" style="color: #3b82f6;">
                    ℹ️ Sistem penyewaan berlanjut. Penghuni bebas membayar untuk bulan yang diinginkan.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Histori Periode Pembayaran -->
<div class="card fade-in mt-3">
    <div class="card-header">
        <h3 class="card-title">📅 Histori Pembayaran per Bulan</h3>
        <span class="small text-muted">12 bulan ke belakang - 12 bulan ke depan</span>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Tarif</th>
                        <th>Status</th>
                        <th>Tanggal Bayar</th>
                        <th>Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($periodeList as $periode)
                        <tr style="{{ $periode['is_current_month'] ? 'background: rgba(59, 130, 246, 0.1);' : '' }}">
                            <td class="fw-semibold">
                                {{ $periode['label'] }}
                                @if($periode['is_current_month'])
                                    <span class="badge badge-info" style="font-size: 0.7rem;">Bulan Ini</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($periode['tarif'], 0, ',', '.') }}</td>
                            <td>
                                @if($periode['status'] == 'lunas')
                                    <span class="badge badge-success">✅ Lunas</span>
                                @elseif($periode['status'] == 'pending')
                                    <span class="badge badge-warning">⏳ Menunggu</span>
                                @elseif($periode['status'] == 'belum_lunas')
                                    <span class="badge badge-danger">❌ Belum Lunas</span>
                                @else
                                    <span class="badge badge-secondary">🕐 Belum Jatuh Tempo</span>
                                @endif
                            </td>
                            <td>
                                @if($periode['pembayaran'] && $periode['pembayaran']->tgl_bayar)
                                    {{ $periode['pembayaran']->tgl_bayar->format('d/m/Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($periode['pembayaran'] && $periode['pembayaran']->bukti_transfer)
                                    <a href="{{ asset('uploads/' . $periode['pembayaran']->bukti_transfer) }}" target="_blank" class="btn btn-sm btn-secondary">
                                        📎 Lihat
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Legend -->
<div class="card fade-in mt-3">
    <div class="card-body">
        <div class="small text-muted mb-2">Keterangan Status:</div>
        <div class="d-flex gap-2" style="flex-wrap: wrap;">
            <span class="badge badge-success">✅ Lunas</span>
            <span class="small">Sudah dikonfirmasi</span>
            
            <span class="badge badge-warning" style="margin-left: 15px;">⏳ Menunggu</span>
            <span class="small">Sedang diverifikasi</span>
            
            <span class="badge badge-danger" style="margin-left: 15px;">❌ Belum Lunas</span>
            <span class="small">Sudah lewat, belum bayar</span>
            
            <span class="badge badge-secondary" style="margin-left: 15px;">🕐 Belum Jatuh Tempo</span>
            <span class="small">Bulan depan</span>
        </div>
    </div>
</div>
@endsection
