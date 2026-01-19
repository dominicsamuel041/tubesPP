<?php

namespace App\Http\Controllers;

use App\Models\View_log_pembayaran;
use Illuminate\Http\Request;

class View_log_pembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $logs = View_log_pembayaran::all();
        return view('view_admin.view_log_pembayaran.index', compact('logs'));
    }
}
