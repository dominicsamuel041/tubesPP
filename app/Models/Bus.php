<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    protected $table = 'bus';
    protected $primaryKey = 'id_bus';
    public $timestamps = false;
    protected $fillable = [
        'nama_bus',
        'kelas_bus',
        'kapasitas',
    ];
}
