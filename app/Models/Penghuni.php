<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penghuni extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_penghuni';

    protected $fillable = [
        'id_user',
        'nama',
        'no_hp',
        'alamat',
        'status',
        'tgl_daftar',
    ];

    protected $casts = [
        'tgl_daftar' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function sewaKamars()
    {
        return $this->hasMany(SewaKamar::class, 'id_penghuni', 'id_penghuni');
    }

    public function sewaAktif()
    {
        return $this->hasOne(SewaKamar::class, 'id_penghuni', 'id_penghuni')
                    ->where('status', 'aktif');
    }

    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class, 'id_penghuni', 'id_penghuni');
    }
}
