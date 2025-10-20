<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Leader;
use App\Models\Province;
use App\Models\District;
use App\Models\Sector;
use App\Models\Cell;
use App\Models\Village;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LeaderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some sample locations
        $kigali = Province::first();
        $gasabo = District::first();
        $kacyiru = Sector::first();
        $kacyiruCell = Cell::first();
        $kacyiruVillage = Village::first();

        // Create sample leaders
        $leaders = [
            [
                'full_name' => 'John District Leader',
                'phone' => '+250788123456',
                'password' => Hash::make('1234'),
                'level' => 'district',
                'level_id' => $gasabo->id,
            ],
            [
                'full_name' => 'Jane Sector Leader',
                'phone' => '+250788123457',
                'password' => Hash::make('1234'),
                'level' => 'sector',
                'level_id' => $kacyiru->id,
            ],
            [
                'full_name' => 'Bob Cell Leader',
                'phone' => '+250788123458',
                'password' => Hash::make('1234'),
                'level' => 'cell',
                'level_id' => $kacyiruCell->id,
            ],
            [
                'full_name' => 'Alice Village Leader',
                'phone' => '+250788123459',
                'password' => Hash::make('1234'),
                'level' => 'village',
                'level_id' => $kacyiruVillage->id,
            ],
        ];

        foreach ($leaders as $leaderData) {
            Leader::create($leaderData);
        }

        $this->command->info('Sample leaders created successfully!');
        $this->command->info('Test credentials:');
        $this->command->info('District Leader: +250788123456 / 1234');
        $this->command->info('Sector Leader: +250788123457 / 1234');
        $this->command->info('Cell Leader: +250788123458 / 1234');
        $this->command->info('Village Leader: +250788123459 / 1234');
    }
} 