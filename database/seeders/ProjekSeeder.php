<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Projek;
use Carbon\Carbon;

class ProjekSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projeks = [
            [
                'tanggal_projek' => '2024-11-15',
                'judul_projek' => 'Educational Game Development: "Coloring and Learning Fruit Colors"',
                'description_projek' => 'Applied interaction design principles (Nielsen\'s, Shneiderman\'s, and Norman\'s) to develop Hierarchical Task Analysis (HTA) and construct comprehensive interactive prototypes in Figma, including Class of Interactions. Through a cycle of respondent validation evaluation and iterative refinements, ensured the development of an effective, intuitive, and user-centric game design.',
                'url_projek' => 'https://www.figma.com/proto/KUAo8NTIW7a0HEiPmq6iuj/PROYEKIMK?page-id=0%3A1&node-id=10-204&p=f&viewport=1658%2C1939%2C0.23&t=ozUBA7GsgS2Miyap-1&scaling=scale-down&content-scaling=fixed&starting-point-node-id=10%3A204',
                'is_active' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'tanggal_projek' => '2025-05-15',
                'judul_projek' => 'Company Profile Website for CV ASRI 1188',
                'description_projek' => 'Led end-to-end front-end development, from concept to release, for CV ASRI 1188\'s company profile website. By implementing responsive UI/UX designs using HTML5, CSS3, and JavaScript, this digital platform was designed for online publication to build a strong digital presence, enhance visibility and credibility, and present core information supporting the company\'s marketing and communication strategies.',
                'url_projek' => 'https://asri1188.com/',
                'is_active' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ];

        foreach ($projeks as $projek) {
            Projek::create($projek);
        }
    }
}