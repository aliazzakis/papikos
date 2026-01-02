<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\SewaKamar;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create Sample Rooms
        $kamars = [
            ['no_kamar' => 101, 'lantai' => 1, 'tipe' => 'Standard', 'harga_per_bulan' => 800000, 'fasilitas' => 'AC, Wifi, Kamar Mandi Dalam', 'status' => 'kosong'],
            ['no_kamar' => 102, 'lantai' => 1, 'tipe' => 'Standard', 'harga_per_bulan' => 800000, 'fasilitas' => 'AC, Wifi, Kamar Mandi Dalam', 'status' => 'kosong'],
            ['no_kamar' => 103, 'lantai' => 1, 'tipe' => 'Deluxe', 'harga_per_bulan' => 1200000, 'fasilitas' => 'AC, Wifi, Kamar Mandi Dalam, TV, Lemari', 'status' => 'kosong'],
            ['no_kamar' => 201, 'lantai' => 2, 'tipe' => 'Standard', 'harga_per_bulan' => 850000, 'fasilitas' => 'AC, Wifi, Kamar Mandi Dalam', 'status' => 'terisi'],
            ['no_kamar' => 202, 'lantai' => 2, 'tipe' => 'Deluxe', 'harga_per_bulan' => 1250000, 'fasilitas' => 'AC, Wifi, Kamar Mandi Dalam, TV, Lemari', 'status' => 'terisi'],
            ['no_kamar' => 203, 'lantai' => 2, 'tipe' => 'Suite', 'harga_per_bulan' => 1500000, 'fasilitas' => 'AC, Wifi, Kamar Mandi Dalam, TV, Lemari, Kulkas, Meja Kerja', 'status' => 'kosong'],
            ['no_kamar' => 301, 'lantai' => 3, 'tipe' => 'Standard', 'harga_per_bulan' => 900000, 'fasilitas' => 'AC, Wifi, Kamar Mandi Dalam', 'status' => 'kosong'],
            ['no_kamar' => 302, 'lantai' => 3, 'tipe' => 'Suite', 'harga_per_bulan' => 1600000, 'fasilitas' => 'AC, Wifi, Kamar Mandi Dalam, TV, Lemari, Kulkas, Meja Kerja', 'status' => 'kosong'],
        ];

        foreach ($kamars as $kamar) {
            Kamar::create($kamar);
        }

        // Create Sample Penghuni with User accounts
        $penghuniData = [
            ['nama' => 'Budi Santoso', 'no_hp' => '081234567890', 'alamat' => 'Jl. Merdeka No. 10, Jakarta', 'username' => 'budi', 'password' => 'budi123'],
            ['nama' => 'Siti Rahayu', 'no_hp' => '082345678901', 'alamat' => 'Jl. Sudirman No. 25, Bandung', 'username' => 'siti', 'password' => 'siti123'],
        ];

        foreach ($penghuniData as $data) {
            $user = User::create([
                'nama' => $data['nama'],
                'username' => $data['username'],
                'password' => Hash::make($data['password']),
                'role' => 'penghuni',
            ]);

            $penghuni = Penghuni::create([
                'id_user' => $user->id_user,
                'nama' => $data['nama'],
                'no_hp' => $data['no_hp'],
                'alamat' => $data['alamat'],
                'status' => 'aktif',
                'tgl_daftar' => now()->subMonths(rand(1, 6)),
            ]);
        }

        // Create sample sewa for penghuni 1 (Budi - room 201)
        $penghuni1 = Penghuni::where('nama', 'Budi Santoso')->first();
        SewaKamar::create([
            'id_penghuni' => $penghuni1->id_penghuni,
            'no_kamar' => 201,
            'tgl_mulai' => now()->subMonths(3),
            'tarif_bulanan' => 850000,
            'total_terbayar' => 0,
            'status_lunas' => 'belum_lunas',
            'status' => 'aktif',
            'catatan' => 'Mahasiswa semester 5',
        ]);

        // Create sample sewa for penghuni 2 (Siti - room 202)
        $penghuni2 = Penghuni::where('nama', 'Siti Rahayu')->first();
        SewaKamar::create([
            'id_penghuni' => $penghuni2->id_penghuni,
            'no_kamar' => 202,
            'tgl_mulai' => now()->subMonths(2),
            'tarif_bulanan' => 1250000,
            'total_terbayar' => 0,
            'status_lunas' => 'belum_lunas',
            'status' => 'aktif',
            'catatan' => 'Karyawan swasta',
        ]);
    }
}
