<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Beranda;
use App\Models\Kontak;
use App\Models\Projek;

class AuthController extends Controller
{
    //
    public function proseslogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('success', 'Login berhasil! Selamat datang.');
        }

        return redirect()->route('login')->with('error', 'Email atau Password Salah.');
    }
    
    public function dashboard()
    {
        // Statistik data beranda
        $berandaAktif = Beranda::where('is_active', true)->count();
        $berandaTidakAktif = Beranda::where('is_active', false)->count();
        $totalBeranda = Beranda::count();
        
        // Statistik data kontak
        $kontakAktif = Kontak::where('is_active', true)->count();
        $kontakTidakAktif = Kontak::where('is_active', false)->count();
        $totalKontak = Kontak::count();
        
        // Statistik data projek
        $projekAktif = Projek::where('is_active', true)->count();
        $projekTidakAktif = Projek::where('is_active', false)->count();
        $totalProjek = Projek::count();
        
        $stats = [
            'beranda' => [
                'aktif' => $berandaAktif,
                'tidak_aktif' => $berandaTidakAktif,
                'total' => $totalBeranda
            ],
            'kontak' => [
                'aktif' => $kontakAktif,
                'tidak_aktif' => $kontakTidakAktif,
                'total' => $totalKontak
            ],
            'projek' => [
                'aktif' => $projekAktif,
                'tidak_aktif' => $projekTidakAktif,
                'total' => $totalProjek
            ]
        ];
        
        return view('dashboard', compact('stats'));
    }

    public function logout(Request $request)
    {
        Auth::logout(); 
        $request->session()->invalidate();
        $request->session()->regenerateToken(); 
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.'); 
    }
}
