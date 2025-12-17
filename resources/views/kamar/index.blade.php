@extends('layouts.app')

@section('title', 'Data Kamar')

@section('content')
<div class="d-flex justify-between align-items-center mb-3">
    <div>
        <h2 class="fw-bold mb-1">🚪 Data Kamar</h2>
        <p class="text-muted mb-0">Ketersediaan kamar Kos Noor</p>
    </div>
    <div class="d-flex gap-1 align-items-center">
        <form method="GET" action="{{ route('kamar.index') }}" class="d-flex gap-1 align-items-center">
            <select name="status" class="form-control" onchange="this.form.submit()" style="width: auto;">
                <option value="semua" {{ $status == 'semua' ? 'selected' : '' }}>Semua Status</option>
                <option value="kosong" {{ $status == 'kosong' ? 'selected' : '' }}>Kosong</option>
                <option value="terisi" {{ $status == 'terisi' ? 'selected' : '' }}>Terisi</option>
            </select>
        </form>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('kamar.create') }}" class="btn btn-primary">
                ➕ Tambah Kamar
            </a>
        @endif
    </div>
</div>

<div class="card fade-in">
    <div class="card-body" style="padding: 0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No Kamar</th>
                        <th>Lantai</th>
                        <th>Tipe</th>
                        <th>Harga/Bulan</th>
                        <th>Fasilitas</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        @if(auth()->user()->isAdmin())
                            <th class="text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($kamars as $kamar)
                        <tr>
                            <td class="fw-semibold">{{ $kamar->no_kamar }}</td>
                            <td>{{ $kamar->lantai }}</td>
                            <td>{{ $kamar->tipe }}</td>
                            <td>Rp {{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}</td>
                            <td>
                                <span class="small text-muted">{{ Str::limit($kamar->fasilitas, 40) }}</span>
                            </td>
                            <td>
                                @if($kamar->status == 'kosong')
                                    <span class="badge badge-success">Kosong</span>
                                @else
                                    <span class="badge badge-danger">Terisi</span>
                                    @if($kamar->sewaAktif && $kamar->sewaAktif->penghuni)
                                        <div class="small mt-1" style="color: var(--text-secondary);">
                                            👤 {{ $kamar->sewaAktif->penghuni->nama }}
                                        </div>
                                    @endif
                                @endif
                            </td>
                            <td>
                                <span class="small text-muted">{{ Str::limit($kamar->keterangan, 30) }}</span>
                            </td>
                            @if(auth()->user()->isAdmin())
                                <td class="text-right">
                                    <div class="actions" style="justify-content: flex-end;">
                                        <a href="{{ route('kamar.edit', $kamar->no_kamar) }}" class="btn btn-sm btn-secondary">
                                            ✏️ Edit
                                        </a>
                                        <form action="{{ route('kamar.destroy', $kamar->no_kamar) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus kamar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                🗑️ Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" class="text-center" style="padding: 60px;">
                                <div class="empty-state">
                                    <div class="empty-state-icon">🏠</div>
                                    <div class="empty-state-title">Belum ada data kamar</div>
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
