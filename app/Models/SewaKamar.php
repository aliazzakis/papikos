<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SewaKamar extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_sewa';

    protected $fillable = [
        'id_penghuni',
        'no_kamar',
        'tgl_mulai',
        'tgl_selesai_rencana',
        'tarif_bulanan',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tgl_mulai' => 'date',
        'tgl_selesai_rencana' => 'date',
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
}
