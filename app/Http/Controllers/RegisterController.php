<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function index()
    {
        return view('auth.register');
    }

    /**
     * Handle a registration request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users', 'unique:pelanggan'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:15'],
            'alamat' => ['required', 'string'],
        ]);

        // Create the user
        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pelanggan',
        ]);

        // Create the pelanggan profile
        Pelanggan::create([
            'id_user' => $user->id_user,
            'nama_pelanggan' => $request->nama_pelanggan,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        // Log the user in
        Auth::login($user);

        return redirect()->route('user.dashboard')->with('success', 'Pendaftaran berhasil! Selamat datang di Drivo.');
    }
}
