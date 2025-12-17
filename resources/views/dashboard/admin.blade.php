@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<!-- Hero Section -->
<div class="hero-card slide-up">
    <div class="d-flex justify-between align-items-center">
        <div>
            <h1 class="hero-title">Selamat Datang, {{ auth()->user()->nama }}! 👋</h1>
            <p class="hero-subtitle">Kelola kos Anda dengan mudah dan efisien</p>
            <div class="d-flex gap-1" style="margin-top: 20px;">
                <a href="{{ route('kamar.create') }}" class="btn btn-primary">
                    ➕ Tambah Kamar
                </a>
                <a href="{{ route('penghuni.create') }}" class="btn btn-secondary">
                    👤 Tambah Penghuni
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🏠</div>
        <div class="stat-value">{{ $stats['total_kamar'] }}</div>
        <div class="stat-label">Total Kamar</div>
    </div>
    
    <div class="stat-card success">
        <div class="stat-icon">✅</div>
        <div class="stat-value">{{ $stats['kamar_kosong'] }}</div>
        <div class="stat-label">Kamar Kosong</div>
    </div>
    
    <div class="stat-card warning">
        <div class="stat-icon">🔒</div>
        <div class="stat-value">{{ $stats['kamar_terisi'] }}</div>
        <div class="stat-label">Kamar Terisi</div>
    </div>
    
    <div class="stat-card info">
        <div class="stat-icon">👥</div>
        <div class="stat-value">{{ $stats['total_penghuni'] }}</div>
        <div class="stat-label">Penghuni Aktif</div>
    </div>
    
    <div class="stat-card danger">
        <div class="stat-icon">⏳</div>
        <div class="stat-value">{{ $stats['pembayaran_pending'] }}</div>
        <div class="stat-label">Pembayaran Pending</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">📩</div>
        <div class="stat-value">{{ $stats['pengaduan_baru'] }}</div>
        <div class="stat-label">Pengaduan Baru</div>
    </div>
</div>

<!-- Recent Activity -->
<div class="grid-2">
    <!-- Recent Payments -->
    <div class="card fade-in">
        <div class="card-header">
            <h3 class="card-title">💰 Pembayaran Terbaru</h3>
            <a href="{{ route('pembayaran.index') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding: 0;">
            @if($pembayaran_terbaru->count() > 0)
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Penghuni</th>
                                <th>Kamar</th>
                                <th>Bulan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pembayaran_terbaru as $p)
                                <tr>
                                    <td>{{ $p->sewaKamar->penghuni->nama ?? '-' }}</td>
                                    <td>{{ $p->sewaKamar->no_kamar ?? '-' }}</td>
                                    <td>{{ $p->bulan_tahun }}</td>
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
                </div>
            @endif
        </div>
    </div>
    
    <!-- Recent Complaints -->
    <div class="card fade-in">
        <div class="card-header">
            <h3 class="card-title">📩 Pengaduan Terbaru</h3>
            <a href="{{ route('pengaduan.index') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding: 0;">
            @if($pengaduan_terbaru->count() > 0)
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Penghuni</th>
                                <th>Judul</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengaduan_terbaru as $p)
                                <tr>
                                    <td>{{ $p->penghuni->nama ?? '-' }}</td>
                                    <td>{{ Str::limit($p->judul, 30) }}</td>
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
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
