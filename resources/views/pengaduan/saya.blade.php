@extends('layouts.app')

@section('title', 'Pengaduan Saya')

@section('content')
<div class="d-flex justify-between align-items-center mb-3">
    <div>
        <h2 class="fw-bold mb-1">📋 Pengaduan Saya</h2>
        <p class="text-muted mb-0">Lihat status pengaduan Anda</p>
    </div>
    <a href="{{ route('pengaduan.create') }}" class="btn btn-primary">
        ✏️ Buat Pengaduan
    </a>
</div>

<div class="card fade-in">
    <div class="card-body" style="padding: 0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Foto</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Tanggapan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengaduans as $p)
                        <tr>
                            <td>{{ $p->id_pengaduan }}</td>
                            <td class="fw-semibold">{{ Str::limit($p->judul, 35) }}</td>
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
                            <td>
                                @if($p->tanggapan)
                                    <span class="small">{{ Str::limit($p->tanggapan, 40) }}</span>
                                @else
                                    <span class="text-muted small">Belum ada tanggapan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center" style="padding: 60px;">
                                <div class="empty-state">
                                    <div class="empty-state-icon">📭</div>
                                    <div class="empty-state-title">Belum ada pengaduan</div>
                                    <a href="{{ route('pengaduan.create') }}" class="btn btn-primary btn-sm mt-2">Buat Pengaduan</a>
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
