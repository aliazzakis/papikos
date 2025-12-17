@extends('layouts.app')

@section('title', 'Data Penghuni')

@section('content')
<div class="d-flex justify-between align-items-center mb-3">
    <div>
        <h2 class="fw-bold mb-1">👥 Data Penghuni</h2>
        <p class="text-muted mb-0">Kelola data penghuni kos</p>
    </div>
    <a href="{{ route('penghuni.create') }}" class="btn btn-primary">
        ➕ Tambah Penghuni
    </a>
</div>

<div class="card fade-in">
    <div class="card-body" style="padding: 0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                        <th>Username</th>
                        <th>Tgl Daftar</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penghunis as $penghuni)
                        <tr>
                            <td>{{ $penghuni->id_penghuni }}</td>
                            <td class="fw-semibold">{{ $penghuni->nama }}</td>
                            <td>{{ $penghuni->no_hp ?: '-' }}</td>
                            <td><span class="small text-muted">{{ Str::limit($penghuni->alamat, 30) }}</span></td>
                            <td>{{ $penghuni->user->username ?? '-' }}</td>
                            <td>{{ $penghuni->tgl_daftar ? $penghuni->tgl_daftar->format('d/m/Y') : '-' }}</td>
                            <td>
                                @if($penghuni->status == 'aktif')
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="actions" style="justify-content: flex-end;">
                                    <a href="{{ route('penghuni.edit', $penghuni->id_penghuni) }}" class="btn btn-sm btn-secondary">
                                        ✏️ Edit
                                    </a>
                                    <form action="{{ route('penghuni.destroy', $penghuni->id_penghuni) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus penghuni ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center" style="padding: 60px;">
                                <div class="empty-state">
                                    <div class="empty-state-icon">👥</div>
                                    <div class="empty-state-title">Belum ada data penghuni</div>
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
