<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';
    protected $primaryKey = 'id_reservasi';
    public $timestamps = false;
    protected $fillable = [
        'id_pelanggan',
        'id_jadwal',
        'id_titik_berangkat',
        'id_titik_tiba',
        'tanggal_reservasi',
        'total_harga',
        'status',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal', 'id_jadwal');
    }

    public function titikBerangkat()
    {
        return $this->belongsTo(TitikJemput::class, 'id_titik_berangkat', 'id_titik');
    }

    public function titikTiba()
    {
        return $this->belongsTo(TitikJemput::class, 'id_titik_tiba', 'id_titik');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_reservasi', 'id_reservasi');
    }
}
