<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengaduan extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_pengaduan';

    protected $fillable = [
        'id_penghuni',
        'judul',
        'isi',
        'foto',
        'status',
        'tanggapan',
        'tgl_pengaduan',
    ];

    protected $casts = [
        'tgl_pengaduan' => 'date',
    ];

    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class, 'id_penghuni', 'id_penghuni');
    }
}
