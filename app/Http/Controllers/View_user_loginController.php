<?php

namespace App\Http\Controllers;

use App\Models\View_user_login;
use Illuminate\Http\Request;

class View_user_loginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user_logins = View_user_login::all();
        return view('view_admin.view_user_login.index', compact('user_logins'));
    }
}
