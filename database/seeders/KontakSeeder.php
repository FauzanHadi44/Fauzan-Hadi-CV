<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kontak;

class KontakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kontakData = [
            [
                'judul_kotak' => 'Instagram',
                'icon_kotak' => 'bi bi-instagram',
                'description_kotak' => 'Follow my Instagram Account',
                'url_kotak' => 'https://www.instagram.com/fauzanhadiiiii',
                'is_active' => true
            ],
            [
                'judul_kotak' => 'LinkedIn',
                'icon_kotak' => 'bi bi-linkedin',
                'description_kotak' => 'Connect with me on LinkedIn',
                'url_kotak' => 'https://linkedin.com/in/fauzanhadii',
                'is_active' => true
            ],
            [
                'judul_kotak' => 'GitHub',
                'icon_kotak' => 'bi bi-github',
                'description_kotak' => 'Explore my code repositories',
                'url_kotak' => 'https://github.com/FauzanHadi44',
                'is_active' => true
            ],
            [
                'judul_kotak' => 'Email',
                'icon_kotak' => 'bi bi-envelope',
                'description_kotak' => 'Send me an email',
                'url_kotak' => 'mailto:fauzanhadi097@gmail.com',
                'is_active' => true
            ]
        ];

        foreach ($kontakData as $kontak) {
            Kontak::create($kontak);
        }
    }
}