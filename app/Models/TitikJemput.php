<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TitikJemput extends Model
{
    protected $table = 'titik_jemput';
    protected $primaryKey = 'id_titik';
    public $timestamps = false;

    protected $fillable = [
        'id_jadwal',
        'nama_titik',
        'alamat',
        'tipe',
        'jam',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    // Relationships
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal', 'id_jadwal');
    }

    public function reservasisBerangkat()
    {
        return $this->hasMany(Reservasi::class, 'id_titik_berangkat', 'id_titik');
    }

    public function reservasisTiba()
    {
        return $this->hasMany(Reservasi::class, 'id_titik_tiba', 'id_titik');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('aktif', true);
    }

    public function scopeBerangkat($query)
    {
        return $query->where('tipe', 'berangkat');
    }

    public function scopeTiba($query)
    {
        return $query->where('tipe', 'tiba');
    }
}
