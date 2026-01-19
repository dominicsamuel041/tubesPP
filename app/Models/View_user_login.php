<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class View_user_login extends Model
{
    protected $table = 'view_user_login';
    public $timestamps = false;
    protected $primaryKey = 'id_user'; // Assuming id_user is unique here
}
