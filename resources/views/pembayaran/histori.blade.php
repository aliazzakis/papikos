@extends('layouts.app')

@section('title', 'Riwayat Pembayaran')

@section('content')
<div class="d-flex justify-between align-items-center mb-3">
    <div>
        <h2 class="fw-bold mb-1">📜 Riwayat Pembayaran</h2>
        <p class="text-muted mb-0">Lihat histori pembayaran Anda</p>
    </div>
    <a href="{{ route('pembayaran.create') }}" class="btn btn-primary">
        💳 Bayar Kos
    </a>
</div>

<div class="card fade-in">
    <div class="card-body" style="padding: 0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kamar</th>
                        <th>Bulan</th>
                        <th>Jumlah</th>
                        <th>Tanggal Bayar</th>
                        <th>Status</th>
                        <th>Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayarans as $p)
                        <tr>
                            <td>{{ $p->id_pembayaran }}</td>
                            <td>{{ $p->sewaKamar->no_kamar ?? '-' }}</td>
                            <td>{{ $p->bulan_tahun }}</td>
                            <td>Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                            <td>{{ $p->tgl_bayar ? $p->tgl_bayar->format('d/m/Y') : '-' }}</td>
                            <td>
                                @if($p->status == 'pending')
                                    <span class="badge badge-warning">Menunggu Konfirmasi</span>
                                @elseif($p->status == 'terkonfirmasi')
                                    <span class="badge badge-success">Terkonfirmasi</span>
                                @else
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($p->bukti_transfer)
                                    <a href="{{ asset('uploads/' . $p->bukti_transfer) }}" target="_blank" class="btn btn-sm btn-secondary">
                                        📎 Lihat
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center" style="padding: 60px;">
                                <div class="empty-state">
                                    <div class="empty-state-icon">💳</div>
                                    <div class="empty-state-title">Belum ada riwayat pembayaran</div>
                                    <a href="{{ route('pembayaran.create') }}" class="btn btn-primary btn-sm mt-2">Bayar Sekarang</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
