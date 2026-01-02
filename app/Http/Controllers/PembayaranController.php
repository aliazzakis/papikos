<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\SewaKamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    // Admin: List semua pembayaran
    public function index()
    {
        $pembayarans = Pembayaran::with(['sewaKamar.penghuni', 'sewaKamar.kamar'])
            ->orderByRaw("FIELD(status, 'pending', 'terkonfirmasi', 'ditolak')")
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('pembayaran.index', compact('pembayarans'));
    }

    // Admin: Konfirmasi pembayaran
    public function konfirmasi($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update([
            'status' => 'terkonfirmasi',
            'tgl_bayar' => now(),
        ]);

        // Update status lunas pada sewa
        $sewa = $pembayaran->sewaKamar;
        if ($sewa) {
            $sewa->hitungDanUpdateStatus();
        }

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    // Admin: Tolak pembayaran
    public function tolak($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update(['status' => 'ditolak']);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran telah ditolak.');
    }

    // Penghuni: Histori pembayaran
    public function histori()
    {
        $user = Auth::user();
        $penghuni = $user->penghuni;

        if (!$penghuni) {
            return redirect('/')->with('error', 'Data penghuni tidak ditemukan.');
        }

        $pembayarans = Pembayaran::with(['sewaKamar.kamar'])
            ->whereHas('sewaKamar', function ($q) use ($penghuni) {
                $q->where('id_penghuni', $penghuni->id_penghuni);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pembayaran.histori', compact('pembayarans'));
    }

    // Penghuni: Form bayar
    public function create()
    {
        $user = Auth::user();
        $penghuni = $user->penghuni;

        if (!$penghuni) {
            return redirect('/')->with('error', 'Data penghuni tidak ditemukan.');
        }

        $sewa_aktif = SewaKamar::with('kamar')
            ->where('id_penghuni', $penghuni->id_penghuni)
            ->where('status', 'aktif')
            ->get();

        return view('pembayaran.create', compact('sewa_aktif'));
    }

    // Penghuni: Simpan pembayaran
    public function store(Request $request)
    {
        $request->validate([
            'id_sewa' => 'required|exists:sewa_kamars,id_sewa',
            'bulan_tahun' => 'required|string|max:7',
            'jumlah_bulan' => 'required|integer|min:1|max:12',
            'jumlah_bayar' => 'required|integer|min:1',
            'bukti' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $user = Auth::user();
        $penghuni = $user->penghuni;

        // Verify sewa belongs to penghuni
        $sewa = SewaKamar::where('id_sewa', $request->id_sewa)
            ->where('id_penghuni', $penghuni->id_penghuni)
            ->firstOrFail();

        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $filename = 'bukti_' . time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $buktiPath = $filename;
        }

        // Calculate jumlah bayar per bulan
        $jumlahBulan = $request->jumlah_bulan;
        $jumlahBayarPerBulan = $sewa->tarif_bulanan;
        
        // Parse starting month
        $startDate = \Carbon\Carbon::createFromFormat('Y-m', $request->bulan_tahun);
        
        // Create payment records for each month
        for ($i = 0; $i < $jumlahBulan; $i++) {
            $bulanTahun = $startDate->copy()->addMonths($i)->format('Y-m');
            
            Pembayaran::create([
                'id_sewa' => $request->id_sewa,
                'bulan_tahun' => $bulanTahun,
                'jumlah_bayar' => $jumlahBayarPerBulan,
                'metode' => 'transfer',
                'status' => 'pending',
                'bukti_transfer' => $buktiPath,
            ]);
        }

        $bulanText = $jumlahBulan > 1 ? "$jumlahBulan bulan" : "1 bulan";
        
        return redirect()->route('pembayaran.histori')
            ->with('success', "Pembayaran $bulanText berhasil dikirim. Menunggu konfirmasi admin.");
    }
}
