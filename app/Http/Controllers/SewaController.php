<?php

namespace App\Http\Controllers;

use App\Models\SewaKamar;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            'tgl_selesai_rencana' => 'required|date|after:tgl_mulai',
            'tarif_bulanan' => 'required|integer|min:0',
            'catatan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            SewaKamar::create([
                'id_penghuni' => $request->id_penghuni,
                'no_kamar' => $request->no_kamar,
                'tgl_mulai' => $request->tgl_mulai,
                'tgl_selesai_rencana' => $request->tgl_selesai_rencana,
                'tarif_bulanan' => $request->tarif_bulanan,
                'status' => 'aktif',
                'catatan' => $request->catatan,
            ]);

            Kamar::where('no_kamar', $request->no_kamar)
                ->update(['status' => 'terisi']);
        });

        return redirect()->route('sewa.index')
            ->with('success', 'Sewa kamar berhasil ditambahkan.');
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
