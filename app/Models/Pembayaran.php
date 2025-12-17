<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pembayaran extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_sewa',
        'bulan_tahun',
        'jumlah_bayar',
        'metode',
        'status',
        'bukti_transfer',
        'tgl_bayar',
    ];

    protected $casts = [
        'tgl_bayar' => 'date',
    ];

    public function sewaKamar()
    {
        return $this->belongsTo(SewaKamar::class, 'id_sewa', 'id_sewa');
    }
}
