@extends('layouts.app')

@section('title', 'Pengaduan Penghuni')

@section('content')
<div class="d-flex justify-between align-items-center mb-3">
    <div>
        <h2 class="fw-bold mb-1">📩 Pengaduan Penghuni</h2>
        <p class="text-muted mb-0">Kelola pengaduan dari penghuni</p>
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
                        <th>Judul</th>
                        <th>Foto</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengaduans as $p)
                        <tr>
                            <td>{{ $p->id_pengaduan }}</td>
                            <td class="fw-semibold">{{ $p->penghuni->nama ?? '-' }}</td>
                            <td>{{ Str::limit($p->judul, 40) }}</td>
                            <td>
                                @if($p->foto)
                                    <a href="{{ asset('uploads/pengaduan/' . $p->foto) }}" target="_blank">
                                        <img src="{{ asset('uploads/pengaduan/' . $p->foto) }}" alt="Foto" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $p->tgl_pengaduan ? $p->tgl_pengaduan->format('d/m/Y') : '-' }}</td>
                            <td>
                                @if($p->status == 'baru')
                                    <span class="badge badge-info">Baru</span>
                                @elseif($p->status == 'diproses')
                                    <span class="badge badge-warning">Diproses</span>
                                @else
                                    <span class="badge badge-success">Selesai</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('pengaduan.tanggapi', $p->id_pengaduan) }}" class="btn btn-sm btn-primary">
                                    👁️ Lihat / Tanggapi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center" style="padding: 60px;">
                                <div class="empty-state">
                                    <div class="empty-state-icon">📭</div>
                                    <div class="empty-state-title">Belum ada pengaduan</div>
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
