<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detail_reservasi extends Model
{
    protected $table = 'detail_reservasi';
    protected $primaryKey = 'id_detail';
    public $timestamps = false;
    protected $fillable = [
        'id_reservasi',
        'id_kursi',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi', 'id_reservasi');
    }

    public function kursi()
    {
        return $this->belongsTo(Kursi::class, 'id_kursi', 'id_kursi');
    }
}
