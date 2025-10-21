<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProjekController;
use App\Http\Controllers\Admin\BerandaAdminController;
use App\Http\Controllers\Admin\KontakAdminController;
use App\Http\Controllers\Admin\ProjekAdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

Route::get('/projek', [ProjekController::class, 'index'])->name('projek');

Route::get('/cv', function () {
    return view('pages.cv');
})->name('cv');

Route::get('/cv/view', function () {
    $pdfPath = public_path('dokumen/CV_Fauzan_Hadi.pdf');
    if (file_exists($pdfPath)) {
        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="CV_Fauzan_Hadi.pdf"'
        ]);
    }
    abort(404, 'CV file not found');
})->name('cv.view');

Route::get('/cv/download', function () {
    $pdfPath = public_path('dokumen/CV_Fauzan_Hadi.pdf');
    if (file_exists($pdfPath)) {
        return response()->download($pdfPath, 'CV_Fauzan_Hadi.pdf');
    }
    abort(404, 'CV file not found');
})->name('cv.download');

Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
})->name('login');

Route::post('/proseslogin', [AuthController::class, 'proseslogin'])->name('login.proses');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    
    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('beranda', BerandaAdminController::class);
        Route::resource('kontak', KontakAdminController::class);
        Route::resource('projek', ProjekAdminController::class);
        Route::patch('kontak/{id}/toggle-status', [KontakAdminController::class, 'toggleStatus'])->name('kontak.toggle-status');
        Route::patch('projek/{id}/toggle-status', [ProjekAdminController::class, 'toggleStatus'])->name('projek.toggle-status');
    });
});