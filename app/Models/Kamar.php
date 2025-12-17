<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kamar extends Model
{
    use HasFactory;

    protected $primaryKey = 'no_kamar';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'no_kamar',
        'lantai',
        'tipe',
        'harga_per_bulan',
        'fasilitas',
        'status',
        'keterangan',
    ];

    public function sewaKamars()
    {
        return $this->hasMany(SewaKamar::class, 'no_kamar', 'no_kamar');
    }

    // Get current active rental with penghuni info
    public function sewaAktif()
    {
        return $this->hasOne(SewaKamar::class, 'no_kamar', 'no_kamar')
                    ->where('status', 'aktif')
                    ->with('penghuni');
    }
}
