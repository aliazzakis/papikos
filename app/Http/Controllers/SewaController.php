<?php

namespace App\Http\Controllers;

use App\Models\SewaKamar;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SewaController extends Controller
{
    public function index()
    {
        $sewas = SewaKamar::with(['penghuni', 'kamar'])
            ->orderBy('id_sewa', 'desc')
            ->get();
            
        return view('sewa.index', compact('sewas'));
    }

    public function create()
    {
        $penghunis = Penghuni::where('status', 'aktif')
            ->orderBy('nama')
            ->get();
            
        $kamars = Kamar::where('status', 'kosong')
            ->orderBy('no_kamar')
            ->get();
            
        return view('sewa.create', compact('penghunis', 'kamars'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_penghuni' => 'required|exists:penghunis,id_penghuni',
            'no_kamar' => 'required|exists:kamars,no_kamar',
            'tgl_mulai' => 'required|date',
            'catatan' => 'nullable|string',
        ]);

        // Get tarif from Kamar directly
        $kamar = Kamar::where('no_kamar', $request->no_kamar)->firstOrFail();
        $tarifBulanan = $kamar->harga_per_bulan;

        DB::transaction(function () use ($request, $tarifBulanan) {
            SewaKamar::create([
                'id_penghuni' => $request->id_penghuni,
                'no_kamar' => $request->no_kamar,
                'tgl_mulai' => $request->tgl_mulai,
                'tarif_bulanan' => $tarifBulanan,
                'total_terbayar' => 0,
                'status_lunas' => 'belum_lunas',
                'status' => 'aktif',
                'catatan' => $request->catatan,
            ]);

            Kamar::where('no_kamar', $request->no_kamar)
                ->update(['status' => 'terisi']);
        });

        return redirect()->route('sewa.index')
            ->with('success', 'Sewa kamar berhasil ditambahkan.');
    }

    public function detail($id)
    {
        $sewa = SewaKamar::with(['penghuni', 'kamar', 'pembayarans'])->findOrFail($id);
        $periodeList = $sewa->getPeriodeWithStatus();
        
        return view('sewa.detail', compact('sewa', 'periodeList'));
    }

    public function selesai($id)
    {
        $sewa = SewaKamar::findOrFail($id);

        DB::transaction(function () use ($sewa) {
            $sewa->update(['status' => 'selesai']);
            
            Kamar::where('no_kamar', $sewa->no_kamar)
                ->update(['status' => 'kosong']);
        });

        return redirect()->route('sewa.index')
            ->with('success', 'Sewa kamar telah ditandai selesai.');
    }
}
