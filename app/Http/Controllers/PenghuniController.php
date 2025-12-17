<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PenghuniController extends Controller
{
    public function index()
    {
        $penghunis = Penghuni::with('user')
            ->orderBy('id_penghuni', 'desc')
            ->get();
            
        return view('penghuni.index', compact('penghunis'));
    }

    public function create()
    {
        return view('penghuni.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'nama' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ];

        // Only validate username/password if at least one is filled
        if ($request->filled('username') || $request->filled('password')) {
            $rules['username'] = 'required|string|max:50|unique:users,username';
            $rules['password'] = 'required|string|min:4';
        }

        $request->validate($rules);

        DB::transaction(function () use ($request) {
            $id_user = null;

            if ($request->filled('username') && $request->filled('password')) {
                $user = User::create([
                    'nama' => $request->nama,
                    'username' => $request->username,
                    'password' => Hash::make($request->password),
                    'role' => 'penghuni',
                ]);
                $id_user = $user->id_user;
            }

            Penghuni::create([
                'id_user' => $id_user,
                'nama' => $request->nama,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'status' => $request->status,
                'tgl_daftar' => now(),
            ]);
        });

        return redirect()->route('penghuni.index')
            ->with('success', 'Penghuni berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $penghuni = Penghuni::with('user')->findOrFail($id);
        return view('penghuni.edit', compact('penghuni'));
    }

    public function update(Request $request, $id)
    {
        $penghuni = Penghuni::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $penghuni->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'status' => $request->status,
        ]);

        if ($penghuni->user) {
            $penghuni->user->update(['nama' => $request->nama]);
        }

        return redirect()->route('penghuni.index')
            ->with('success', 'Penghuni berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $penghuni = Penghuni::findOrFail($id);
        
        if ($penghuni->user) {
            $penghuni->user->delete();
        }
        
        $penghuni->delete();

        return redirect()->route('penghuni.index')
            ->with('success', 'Penghuni berhasil dihapus.');
    }
}
