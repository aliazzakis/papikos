<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Pembayaran;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $stats = [
                'total_kamar' => Kamar::count(),
                'kamar_kosong' => Kamar::where('status', 'kosong')->count(),
                'kamar_terisi' => Kamar::where('status', 'terisi')->count(),
                'total_penghuni' => Penghuni::where('status', 'aktif')->count(),
                'pembayaran_pending' => Pembayaran::where('status', 'pending')->count(),
                'pengaduan_baru' => Pengaduan::where('status', 'baru')->count(),
            ];
            
            $pembayaran_terbaru = Pembayaran::with(['sewaKamar.penghuni', 'sewaKamar.kamar'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
                
            $pengaduan_terbaru = Pengaduan::with('penghuni')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            return view('dashboard.admin', compact('stats', 'pembayaran_terbaru', 'pengaduan_terbaru'));
        } else {
            $penghuni = $user->penghuni;
            $sewa_aktif = $penghuni?->sewaAktif;
            $kamar_kosong = Kamar::where('status', 'kosong')->count();
            
            $pembayaran_terakhir = null;
            $pengaduan_saya = collect();
            
            if ($sewa_aktif) {
                $pembayaran_terakhir = Pembayaran::where('id_sewa', $sewa_aktif->id_sewa)
                    ->orderBy('created_at', 'desc')
                    ->limit(3)
                    ->get();
            }
            
            if ($penghuni) {
                $pengaduan_saya = Pengaduan::where('id_penghuni', $penghuni->id_penghuni)
                    ->orderBy('created_at', 'desc')
                    ->limit(3)
                    ->get();
            }

            return view('dashboard.penghuni', compact('penghuni', 'sewa_aktif', 'kamar_kosong', 'pembayaran_terakhir', 'pengaduan_saya'));
        }
    }
}
