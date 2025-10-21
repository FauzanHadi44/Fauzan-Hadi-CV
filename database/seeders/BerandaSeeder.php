<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Beranda;

class BerandaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Beranda::create([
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
        ]);
    }
}
