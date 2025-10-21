<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beranda;
use App\Models\Kontak;
use App\Models\Projek;

class BerandaController extends Controller
{
    public function index()
    {
        $beranda = Beranda::where('is_active', true)->first();
        $kontak = Kontak::where('is_active', true)->get();
        
        if (!$beranda) {
            // Fallback data jika tidak ada data di database
            $beranda = (object) [
                'greeting' => 'Hello I\'m Fauzan Hadi',
                'title' => 'Front End Developer',
                'description' => 'An Informatics student at Universitas Diponegoro with a strong competence in front-end development. I am dedicated to applying computer science principles to create functional and impactful technological solutions. My focus is on building attractive and responsive user interfaces using modern technologies. I have skills in HTML, CSS, JavaScript, and frameworks such as Laravel. Furthermore, I have experience using tools like Figma and Framer for UI/UX design. I view every challenge as an opportunity for innovation and professional growth. I am ready to continuously learn and adapt to new challenges and technologies to make a significant contribution to the development of user-friendly and high-quality web applications in a dynamic technology industry.',
                'contact_button_text' => 'Hubungi Saya',
                'cv_button_text' => 'Unduh CV',
                'cv_file_path' => null,
                'profile_image' => 'profil/profileF.jpg',
                'instagram_url' => 'https://www.instagram.com/fauzanhadiiiii',
                'linkedin_url' => 'https://linkedin.com/in/fauzanhadii',
                'github_url' => 'https://github.com/fauzanhadi44',
                'is_active' => true
            ];
        }
        
        // Ambil data proyek yang aktif
        $projeks = Projek::where('is_active', true)
                        ->orderBy('tanggal_projek', 'desc')
                        ->get();
        
        return view('pages.beranda', compact('beranda', 'kontak', 'projeks'));
    }
}
