@extends('layouts.app')

@section('title', 'Pembayaran Masuk')

@section('content')
<div class="d-flex justify-between align-items-center mb-3">
    <div>
        <h2 class="fw-bold mb-1">💰 Pembayaran Masuk</h2>
        <p class="text-muted mb-0">Kelola pembayaran dari penghuni</p>
    </div>
</div>

<div class="card fade-in">
    <div class="card-body" style="padding: 0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Penghuni</th>
                        <th>No Kamar</th>
                        <th>Bulan</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Bukti</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayarans as $p)
                        <tr>
                            <td>{{ $p->id_pembayaran }}</td>
                            <td class="fw-semibold">{{ $p->sewaKamar->penghuni->nama ?? '-' }}</td>
                            <td>{{ $p->sewaKamar->no_kamar ?? '-' }}</td>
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
                            <td>
                                @if($p->bukti_transfer)
                                    <a href="{{ asset('uploads/' . $p->bukti_transfer) }}" target="_blank" class="btn btn-sm btn-secondary">
                                        📎 Lihat
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-right">
                                @if($p->status == 'pending')
                                    <div class="actions" style="justify-content: flex-end;">
                                        <form action="{{ route('pembayaran.konfirmasi', $p->id_pembayaran) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                ✅ Konfirmasi
                                            </button>
                                        </form>
                                        <form action="{{ route('pembayaran.tolak', $p->id_pembayaran) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                ❌ Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center" style="padding: 60px;">
                                <div class="empty-state">
                                    <div class="empty-state-icon">💳</div>
                                    <div class="empty-state-title">Belum ada pembayaran</div>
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
