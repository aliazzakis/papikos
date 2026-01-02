<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    // Admin: List semua pengaduan
    public function index()
    {
        $pengaduans = Pengaduan::with('penghuni')
            ->orderByRaw("FIELD(status, 'baru', 'diproses', 'selesai')")
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('pengaduan.index', compact('pengaduans'));
    }

    // Admin: Form tanggapi
    public function tanggapi($id)
    {
        $pengaduan = Pengaduan::with('penghuni')->findOrFail($id);
        return view('pengaduan.tanggapi', compact('pengaduan'));
    }

    // Admin: Simpan tanggapan
    public function storeTanggapan(Request $request, $id)
    {
        $request->validate([
            'tanggapan' => 'required|string',
            'status' => 'required|in:diproses,selesai',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update([
            'tanggapan' => $request->tanggapan,
            'status' => $request->status,
        ]);

        return redirect()->route('pengaduan.index')
            ->with('success', 'Tanggapan berhasil disimpan.');
    }

    // Penghuni: List pengaduan sendiri
    public function saya()
    {
        $user = Auth::user();
        $penghuni = $user->penghuni;

        if (!$penghuni) {
            return redirect('/')->with('error', 'Data penghuni tidak ditemukan.');
        }

        $pengaduans = Pengaduan::where('id_penghuni', $penghuni->id_penghuni)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pengaduan.saya', compact('pengaduans'));
    }

    // Penghuni: Form buat pengaduan
    public function create()
    {
        return view('pengaduan.create');
    }

    // Penghuni: Simpan pengaduan
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:200',
            'isi' => 'required|string',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        $penghuni = $user->penghuni;

        if (!$penghuni) {
            return redirect('/')->with('error', 'Data penghuni tidak ditemukan.');
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = 'pengaduan_' . time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/pengaduan'), $filename);
            $fotoPath = $filename;
        }

        Pengaduan::create([
            'id_penghuni' => $penghuni->id_penghuni,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'foto' => $fotoPath,
            'status' => 'baru',
            'tgl_pengaduan' => now(),
        ]);

        return redirect()->route('pengaduan.saya')
            ->with('success', 'Pengaduan berhasil dikirim.');
    }
}
