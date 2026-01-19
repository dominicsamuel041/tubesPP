<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log_pembayaran extends Model
{
    protected $table = 'log_pembayaran';
    protected $primaryKey = 'id_log';
    protected $fillable = [
        'id_pembayaran',
        'waktu_log',
        'status_lama',
        'status_baru',
        'keterangan',
    ];
}
