<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $primaryKey = 'id_jadwal';
    public $timestamps = false;
    protected $fillable = [
        'id_bus',
        'asal',
        'tujuan',
        'tanggal',
        'jam_berangkat',
        'harga',
    ];

    public function bus()
    {
        return $this->belongsTo(Bus::class, 'id_bus', 'id_bus');
    }

    public function reservasis()
    {
        return $this->hasMany(Reservasi::class, 'id_jadwal', 'id_jadwal');
    }

    public function titikJemput()
    {
        return $this->hasMany(TitikJemput::class, 'id_jadwal', 'id_jadwal')->orderBy('urutan');
    }

    public function getSisaKursiAttribute()
    {
        // Count reservations that are not cancelled
        $bookedSeats = $this->reservasis()->whereIn('status', ['pending', 'lunas'])->count();

        // Calculate remaining seats
        $totalCapacity = $this->bus->kapasitas ?? 0;
        $sisaKursi = $totalCapacity - $bookedSeats;

        return max(0, $sisaKursi); // Ensure it doesn't go negative
    }
}
