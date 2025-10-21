<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontak;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::where('is_active', true)->get();
        
        // Jika tidak ada data di database, gunakan data fallback
        if ($kontak->isEmpty()) {
            $kontak = collect([
                (object) [
                    'judul_kotak' => 'Instagram',
                    'icon_kotak' => 'bi bi-instagram',
                    'description_kotak' => 'Follow my Instagram Account',
                    'url_kotak' => 'https://www.instagram.com/fauzanhadiiiii',
                    'is_active' => true
                ],
                (object) [
                    'judul_kotak' => 'LinkedIn',
                    'icon_kotak' => 'bi bi-linkedin',
                    'description_kotak' => 'Connect with me on LinkedIn',
                    'url_kotak' => 'https://linkedin.com/in/fauzanhadii',
                    'is_active' => true
                ],
                (object) [
                    'judul_kotak' => 'GitHub',
                    'icon_kotak' => 'bi bi-github',
                    'description_kotak' => 'Explore my code repositories',
                    'url_kotak' => 'https://github.com/FauzanHadi44',
                    'is_active' => true
                ],
                (object) [
                    'judul_kotak' => 'Email',
                    'icon_kotak' => 'bi bi-envelope',
                    'description_kotak' => 'Send me an email',
                    'url_kotak' => 'mailto:fauzanhadi097@gmail.com',
                    'is_active' => true
                ]
            ]);
        }
        
        return view('pages.kontak', compact('kontak'));
    }
}
