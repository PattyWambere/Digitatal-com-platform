<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;
use App\Models\Province;
use App\Models\District;
use App\Models\Sector;
use App\Models\Cell;
use App\Models\Village;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get location IDs using first() instead of where()->first()
        $kigali = Province::first();
        $northern = Province::skip(1)->first();
        
        $gasabo = District::first();
        $musanze = District::skip(1)->first();
        
        $kacyiru = Sector::first();
        $musanzeSector = Sector::skip(1)->first();
        
        $kacyiruCell = Cell::first();
        $musanzeCell = Cell::skip(1)->first();
        
        $kacyiruVillage = Village::first();
        $musanzeVillage = Village::skip(1)->first();

        $announcements = [
            // Province-level announcements
            [
                'title' => 'Kigali City Development Meeting',
                'date' => '2025-07-10',
                'time' => '14:00:00',
                'location' => 'Kigali Convention Center',
                'details' => 'Important meeting about Kigali City development projects. All district leaders and community representatives are invited to attend. Topics include infrastructure development, housing projects, and urban planning.',
                'helpline' => '0788111111',
                'province_id' => $kigali->id,
                'district_id' => null,
                'sector_id' => null,
                'cell_id' => null,
                'village_id' => null,
            ],
            [
                'title' => 'Northern Province Agricultural Fair',
                'date' => '2025-07-20',
                'time' => '10:00:00',
                'location' => 'Musanze Stadium',
                'details' => 'Annual agricultural fair showcasing local produce, farming techniques, and agricultural innovations. Farmers from all districts are welcome to participate and showcase their products.',
                'helpline' => '0788222222',
                'province_id' => $northern->id,
                'district_id' => null,
                'sector_id' => null,
                'cell_id' => null,
                'village_id' => null,
            ],

            // District-level announcements
            [
                'title' => 'Gasabo District Community Meeting',
                'date' => '2025-07-08',
                'time' => '16:00:00',
                'location' => 'Gasabo District Office',
                'details' => 'Monthly community meeting to discuss local issues, development projects, and community concerns. All residents are welcome to attend and voice their opinions.',
                'helpline' => '0788333333',
                'province_id' => $kigali->id,
                'district_id' => $gasabo->id,
                'sector_id' => null,
                'cell_id' => null,
                'village_id' => null,
            ],
            [
                'title' => 'Musanze District Tourism Workshop',
                'date' => '2025-07-12',
                'time' => '13:00:00',
                'location' => 'Musanze District Hall',
                'details' => 'Workshop on tourism development and hospitality services. Learn about sustainable tourism practices, customer service, and business opportunities in the tourism sector.',
                'helpline' => '0788444444',
                'province_id' => $northern->id,
                'district_id' => $musanze->id,
                'sector_id' => null,
                'cell_id' => null,
                'village_id' => null,
            ],

            // Sector-level announcements
            [
                'title' => 'Kacyiru Sector Health Campaign',
                'date' => '2025-07-05',
                'time' => '08:30:00',
                'location' => 'Kacyiru Health Center',
                'details' => 'Free health check-up campaign including blood pressure, diabetes screening, and general health consultation. All residents of Kacyiru sector are encouraged to attend.',
                'helpline' => '0788555555',
                'province_id' => $kigali->id,
                'district_id' => $gasabo->id,
                'sector_id' => $kacyiru->id,
                'cell_id' => null,
                'village_id' => null,
            ],
            [
                'title' => 'Musanze Sector Youth Training',
                'date' => '2025-07-18',
                'time' => '09:00:00',
                'location' => 'Musanze Sector Office',
                'details' => 'Youth skills training program covering computer literacy, entrepreneurship, and vocational skills. Open to all youth aged 18-35 in Musanze sector.',
                'helpline' => '0788666666',
                'province_id' => $northern->id,
                'district_id' => $musanze->id,
                'sector_id' => $musanzeSector->id,
                'cell_id' => null,
                'village_id' => null,
            ],

            // Cell-level announcements
            [
                'title' => 'Kacyiru Cell Security Meeting',
                'date' => '2025-07-03',
                'time' => '19:00:00',
                'location' => 'Kacyiru Cell Office',
                'details' => 'Community security meeting to discuss neighborhood watch programs, crime prevention strategies, and emergency response procedures. All cell residents should attend.',
                'helpline' => '0788777777',
                'province_id' => $kigali->id,
                'district_id' => $gasabo->id,
                'sector_id' => $kacyiru->id,
                'cell_id' => $kacyiruCell->id,
                'village_id' => null,
            ],
            [
                'title' => 'Musanze Cell Environmental Cleanup',
                'date' => '2025-07-25',
                'time' => '07:00:00',
                'location' => 'Musanze Cell Center',
                'details' => 'Community environmental cleanup initiative. Volunteers needed to clean public spaces, plant trees, and promote environmental awareness. All residents are encouraged to participate.',
                'helpline' => '0788888888',
                'province_id' => $northern->id,
                'district_id' => $musanze->id,
                'sector_id' => $musanzeSector->id,
                'cell_id' => $musanzeCell->id,
                'village_id' => null,
            ],

            // Village-level announcements
            [
                'title' => 'Kacyiru Village Community Meeting',
                'date' => '2025-07-15',
                'time' => '17:00:00',
                'location' => 'Kacyiru Village Hall',
                'details' => 'Monthly village community meeting to discuss local issues, upcoming events, and community development projects. All village residents are welcome to attend.',
                'helpline' => '0788999999',
                'province_id' => $kigali->id,
                'district_id' => $gasabo->id,
                'sector_id' => $kacyiru->id,
                'cell_id' => $kacyiruCell->id,
                'village_id' => $kacyiruVillage->id,
            ],
            [
                'title' => 'Musanze Village Cultural Festival',
                'date' => '2025-07-30',
                'time' => '15:00:00',
                'location' => 'Musanze Village Square',
                'details' => 'Annual cultural festival celebrating local traditions, music, dance, and cuisine. Traditional performances, food stalls, and cultural exhibitions. All are welcome to attend and celebrate our heritage.',
                'helpline' => '0788000000',
                'province_id' => $northern->id,
                'district_id' => $musanze->id,
                'sector_id' => $musanzeSector->id,
                'cell_id' => $musanzeCell->id,
                'village_id' => $musanzeVillage->id,
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::create($announcement);
        }

        $this->command->info('Announcements seeded successfully!');
    }
} 