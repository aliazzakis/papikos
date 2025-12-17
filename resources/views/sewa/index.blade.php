@extends('layouts.app')

@section('title', 'Data Sewa Kamar')

@section('content')
<div class="d-flex justify-between align-items-center mb-3">
    <div>
        <h2 class="fw-bold mb-1">📋 Data Sewa Kamar</h2>
        <p class="text-muted mb-0">Kelola data penyewaan kamar</p>
    </div>
    <a href="{{ route('sewa.create') }}" class="btn btn-primary">
        ➕ Tambah Sewa
    </a>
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
                        <th>Tipe</th>
                        <th>Tgl Mulai</th>
                        <th>Tgl Selesai</th>
                        <th>Tarif/Bulan</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sewas as $sewa)
                        <tr>
                            <td>{{ $sewa->id_sewa }}</td>
                            <td class="fw-semibold">{{ $sewa->penghuni->nama ?? '-' }}</td>
                            <td>{{ $sewa->no_kamar }}</td>
                            <td>{{ $sewa->kamar->tipe ?? '-' }}</td>
                            <td>{{ $sewa->tgl_mulai->format('d/m/Y') }}</td>
                            <td>{{ $sewa->tgl_selesai_rencana->format('d/m/Y') }}</td>
                            <td>Rp {{ number_format($sewa->tarif_bulanan, 0, ',', '.') }}</td>
                            <td>
                                @if($sewa->status == 'aktif')
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Selesai</span>
                                @endif
                            </td>
                            <td class="text-right">
                                @if($sewa->status == 'aktif')
                                    <form action="{{ route('sewa.selesai', $sewa->id_sewa) }}" method="POST" style="display: inline;" onsubmit="return confirm('Tandai sewa ini selesai?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-warning">
                                            ✅ Selesai
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center" style="padding: 60px;">
                                <div class="empty-state">
                                    <div class="empty-state-icon">📋</div>
                                    <div class="empty-state-title">Belum ada data sewa</div>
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
