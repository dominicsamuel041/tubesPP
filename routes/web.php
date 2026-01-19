<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\usersController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\pelangganController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KursiController;
use App\Http\Controllers\reservasiController;
use App\Http\Controllers\pembayaranController;
use App\Http\Controllers\Detail_reservasiController;
use App\Http\Controllers\View_log_pembayaranController;
use App\Http\Controllers\View_reservasi_lengkapController;
use App\Http\Controllers\View_user_loginController;
use App\Http\Controllers\TitikJemputController;
use Illuminate\Support\Facades\Route;


// Default redirect
Route::get("/", function () {
    if (auth()->check()) {
        if (in_array(auth()->user()->role, ['admin', 'petugas'])) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/register', [\App\Http\Controllers\RegisterController::class, 'index'])->name('register');
Route::post('/register', [\App\Http\Controllers\RegisterController::class, 'store']);

Route::middleware(['auth'])->group(function () {

    // --- ADMIN ROUTES ---
    Route::group([
        'prefix' => 'admin',
        'middleware' => function ($request, $next) {
            if (!in_array(auth()->user()->role, ['admin', 'petugas'])) {
                return redirect()->route('user.dashboard');
            }
            return $next($request);
        }
    ], function () {

        Route::get('/dashboard', function () {
            return view('view_admin.dashboard_admin');
        })->name('admin.dashboard');

        Route::resource('users', usersController::class);
        Route::resource('bus', BusController::class);
        Route::resource('pelanggan', pelangganController::class);
        Route::resource('jadwal', JadwalController::class);
        Route::resource('kursi', KursiController::class);
        Route::resource('reservasi', reservasiController::class);
        Route::resource('pembayaran', pembayaranController::class);
        Route::resource('detail_reservasi', Detail_reservasiController::class);
        Route::resource('titik_jemput', TitikJemputController::class);

        Route::get('logs/pembayaran', [View_log_pembayaranController::class, 'index'])->name('view_log_pembayaran.index');
        Route::get('reports/reservasi-lengkap', [View_reservasi_lengkapController::class, 'index'])->name('view_reservasi_lengkap.index');
        Route::get('reports/user-login', [View_user_loginController::class, 'index'])->name('view_user_login.index');
    });

    // --- USER ROUTES ---
    Route::group([
        'prefix' => 'user',
        'middleware' => function ($request, $next) {
            if (auth()->user()->role !== 'pelanggan') {
                return redirect()->route('admin.dashboard');
            }
            return $next($request);
        }
    ], function () {

        Route::get('/dashboard', [\App\Http\Controllers\UserDashboardController::class, 'index'])->name('user.dashboard');

        Route::get('/reservasi', [\App\Http\Controllers\UserReservasiController::class, 'index'])->name('user.reservasi.index');
        Route::get('/reservasi/create', [\App\Http\Controllers\UserReservasiController::class, 'create'])->name('user.reservasi.create');
        Route::post('/reservasi', [\App\Http\Controllers\UserReservasiController::class, 'store'])->name('user.reservasi.store');
        Route::get('/reservasi/{id}', [\App\Http\Controllers\UserReservasiController::class, 'show'])->name('user.reservasi.show');
        Route::delete('/reservasi/{id}', [\App\Http\Controllers\UserReservasiController::class, 'destroy'])->name('user.reservasi.destroy');

        // Payment routes for user
        Route::get('/pembayaran/{id}', [\App\Http\Controllers\UserPembayaranController::class, 'show'])->name('user.pembayaran.show');
    });

});
