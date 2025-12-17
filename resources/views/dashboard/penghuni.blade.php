@extends('layouts.app')

@section('title', 'Dashboard Penghuni')

@section('content')
<!-- Hero Section -->
<div class="hero-card slide-up">
    <div class="d-flex justify-between align-items-center">
        <div>
            <h1 class="hero-title">Selamat Datang, {{ auth()->user()->nama }}! 👋</h1>
            <p class="hero-subtitle">Kos Noor - Tempat Tinggal Nyaman untuk Anda</p>
            
            @if($sewa_aktif)
                <div style="margin-top: 16px; padding: 16px; background: rgba(99, 102, 241, 0.1); border-radius: 12px; border: 1px solid rgba(99, 102, 241, 0.2);">
                    <div class="small text-muted mb-1">Kamar Anda</div>
                    <div class="fw-bold" style="font-size: 1.25rem;">
                        🚪 Kamar {{ $sewa_aktif->no_kamar }} - {{ $sewa_aktif->kamar->tipe ?? '' }}
                    </div>
                    <div class="small text-muted mt-1">
                        Tarif: Rp {{ number_format($sewa_aktif->tarif_bulanan, 0, ',', '.') }}/bulan
                    </div>
                </div>
            @endif
            
            <div class="d-flex gap-1" style="margin-top: 20px;">
                <a href="{{ route('pembayaran.create') }}" class="btn btn-primary">
                    💳 Bayar Kos
                </a>
                <a href="{{ route('pengaduan.create') }}" class="btn btn-secondary">
                    ✏️ Buat Pengaduan
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card success">
        <div class="stat-icon">🚪</div>
        <div class="stat-value">{{ $kamar_kosong }}</div>
        <div class="stat-label">Kamar Tersedia</div>
    </div>
    
    @if($sewa_aktif)
        <div class="stat-card info">
            <div class="stat-icon">📅</div>
            <div class="stat-value">{{ $sewa_aktif->tgl_mulai->format('d/m/Y') }}</div>
            <div class="stat-label">Tanggal Mulai Sewa</div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">⏰</div>
            <div class="stat-value">{{ $sewa_aktif->tgl_selesai_rencana->format('d/m/Y') }}</div>
            <div class="stat-label">Berakhir Rencana</div>
        </div>
    @endif
</div>

<!-- Recent Activity -->
<div class="grid-2">
    <!-- Recent Payments -->
    <div class="card fade-in">
        <div class="card-header">
            <h3 class="card-title">💰 Pembayaran Terakhir</h3>
            <a href="{{ route('pembayaran.histori') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding: 0;">
            @if($pembayaran_terakhir && $pembayaran_terakhir->count() > 0)
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pembayaran_terakhir as $p)
                                <tr>
                                    <td>{{ $p->bulan_tahun }}</td>
                                    <td>Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                                    <td>
                                        @if($p->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($p->status == 'terkonfirmasi')
                                            <span class="badge badge-success">Terkonfirmasi</span>
                                        @else
                                            <span class="badge badge-danger">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">💳</div>
                    <div class="empty-state-title">Belum ada pembayaran</div>
                    <a href="{{ route('pembayaran.create') }}" class="btn btn-primary btn-sm mt-2">Bayar Sekarang</a>
                </div>
            @endif
        </div>
    </div>
    
    <!-- My Complaints -->
    <div class="card fade-in">
        <div class="card-header">
            <h3 class="card-title">📩 Pengaduan Saya</h3>
            <a href="{{ route('pengaduan.saya') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding: 0;">
            @if($pengaduan_saya->count() > 0)
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengaduan_saya as $p)
                                <tr>
                                    <td>{{ Str::limit($p->judul, 35) }}</td>
                                    <td>
                                        @if($p->status == 'baru')
                                            <span class="badge badge-info">Baru</span>
                                        @elseif($p->status == 'diproses')
                                            <span class="badge badge-warning">Diproses</span>
                                        @else
                                            <span class="badge badge-success">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <div class="empty-state-title">Belum ada pengaduan</div>
                    <a href="{{ route('pengaduan.create') }}" class="btn btn-secondary btn-sm mt-2">Buat Pengaduan</a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Quick Info -->
<div class="card mt-3 fade-in">
    <div class="card-header">
        <h3 class="card-title">📋 Panduan Singkat</h3>
    </div>
    <div class="card-body">
        <ul style="margin: 0; padding-left: 20px; color: var(--text-secondary);">
            <li>Cek riwayat pembayaran di menu <strong>Riwayat Pembayaran</strong>.</li>
            <li>Lakukan pembayaran bulanan di menu <strong>Bayar Kos</strong>.</li>
            <li>Sampaikan keluhan di menu <strong>Pengaduan Saya</strong> atau <strong>Buat Pengaduan</strong>.</li>
        </ul>
    </div>
</div>
@endsection
