<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'semua');
        
        $query = Kamar::query();
        
        if ($status !== 'semua') {
            $query->where('status', $status);
        }
        
        $kamars = $query->with('sewaAktif')->orderBy('no_kamar')->get();
        
        return view('kamar.index', compact('kamars', 'status'));
    }

    public function create()
    {
        return view('kamar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_kamar' => 'required|integer|unique:kamars,no_kamar',
            'lantai' => 'required|integer|min:1',
            'tipe' => 'required|string|max:50',
            'harga_per_bulan' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:kosong,terisi',
            'keterangan' => 'nullable|string',
        ]);

        Kamar::create($request->all());

        return redirect()->route('kamar.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit($no_kamar)
    {
        $kamar = Kamar::findOrFail($no_kamar);
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, $no_kamar)
    {
        $kamar = Kamar::findOrFail($no_kamar);

        $request->validate([
            'lantai' => 'required|integer|min:1',
            'tipe' => 'required|string|max:50',
            'harga_per_bulan' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:kosong,terisi',
            'keterangan' => 'nullable|string',
        ]);

        $kamar->update($request->except('no_kamar'));

        return redirect()->route('kamar.index')
            ->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy($no_kamar)
    {
        $kamar = Kamar::findOrFail($no_kamar);
        $kamar->delete();

        return redirect()->route('kamar.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }
}
