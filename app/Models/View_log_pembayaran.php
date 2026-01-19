<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class View_log_pembayaran extends Model
{
    protected $table = 'view_log_pembayaran';
    public $timestamps = false; // Views don't have timestamps typically handled by Eloquent
}
