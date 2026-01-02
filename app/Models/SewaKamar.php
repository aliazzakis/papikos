<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class SewaKamar extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_sewa';

    protected $fillable = [
        'id_penghuni',
        'no_kamar',
        'tgl_mulai',
        'tarif_bulanan',
        'total_terbayar',
        'status_lunas',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tgl_mulai' => 'date',
    ];

    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class, 'id_penghuni', 'id_penghuni');
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'no_kamar', 'no_kamar');
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'id_sewa', 'id_sewa');
    }

    /**
     * Update total_terbayar berdasarkan pembayaran yang terkonfirmasi
     */
    public function hitungDanUpdateStatus()
    {
        $totalTerbayar = $this->pembayarans()
            ->where('status', 'terkonfirmasi')
            ->sum('jumlah_bayar');

        $this->total_terbayar = $totalTerbayar;
        $this->save();
    }

    /**
     * Generate list periode: 12 bulan ke belakang + 12 bulan ke depan dari sekarang
     */
    public function getPeriodeList()
    {
        $periodes = [];
        $now = Carbon::now();
        
        // 12 bulan ke belakang + bulan ini + 11 bulan ke depan = 24 bulan
        $start = $now->copy()->subMonths(12)->startOfMonth();
        $end = $now->copy()->addMonths(11)->endOfMonth();
        
        $current = $start->copy();
        while ($current <= $end) {
            $periodes[] = $current->format('Y-m');
            $current->addMonth();
        }

        return $periodes;
    }

    /**
     * Get status pembayaran untuk bulan tertentu
     */
    public function getStatusPeriode($bulanTahun)
    {
        // Cek apakah ada pembayaran terkonfirmasi untuk bulan ini
        $pembayaran = $this->pembayarans()
            ->where('bulan_tahun', $bulanTahun)
            ->where('status', 'terkonfirmasi')
            ->first();

        if ($pembayaran) {
            return 'lunas';
        }

        // Cek apakah ada pembayaran pending
        $pending = $this->pembayarans()
            ->where('bulan_tahun', $bulanTahun)
            ->where('status', 'pending')
            ->first();

        if ($pending) {
            return 'pending';
        }

        // Cek sudah jatuh tempo atau belum
        $periodeEnd = Carbon::createFromFormat('Y-m', $bulanTahun)->endOfMonth();
        
        if ($periodeEnd < Carbon::now()) {
            return 'belum_lunas'; // Sudah lewat
        }

        return 'belum_jatuh_tempo'; // Masa depan
    }

    /**
     * Get list periode dengan status lengkap
     */
    public function getPeriodeWithStatus()
    {
        $periodes = $this->getPeriodeList();
        $result = [];

        foreach ($periodes as $bulanTahun) {
            $status = $this->getStatusPeriode($bulanTahun);
            
            $pembayaran = $this->pembayarans()
                ->where('bulan_tahun', $bulanTahun)
                ->first();

            $carbonDate = Carbon::createFromFormat('Y-m', $bulanTahun);

            $result[] = [
                'bulan_tahun' => $bulanTahun,
                'label' => $carbonDate->translatedFormat('F Y'),
                'is_current_month' => $carbonDate->format('Y-m') === Carbon::now()->format('Y-m'),
                'status' => $status,
                'pembayaran' => $pembayaran,
                'tarif' => $this->tarif_bulanan,
            ];
        }

        return $result;
    }

    /**
     * Hitung jumlah bulan yang sudah lunas
     */
    public function getJumlahBulanLunasAttribute()
    {
        return $this->pembayarans()
            ->where('status', 'terkonfirmasi')
            ->count();
    }
}
