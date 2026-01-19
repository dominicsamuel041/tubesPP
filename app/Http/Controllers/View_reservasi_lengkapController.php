<?php

namespace App\Http\Controllers;

use App\Models\View_reservasi_lengkap;
use Illuminate\Http\Request;

class View_reservasi_lengkapController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservasi_lengkap = View_reservasi_lengkap::all();
        return view('view_admin.view_reservasi_lengkap.index', compact('reservasi_lengkap'));
    }
}
