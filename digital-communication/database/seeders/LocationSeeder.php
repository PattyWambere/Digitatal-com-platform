<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;
use App\Models\District;
use App\Models\Sector;
use App\Models\Cell;
use App\Models\Village;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample Rwanda administrative data
        $locations = [
            'East' => [
                'Bugesera' => [
                    'Gashora' => [
                        'Biryogo' => [
                            'Bidudu', 'Biryogo', 'Buhoro', 'Gihanama', 'Kagarama',
                            'Kanyonyomba', 'Karutete', 'Kivugiza', 'Rugunga'
                        ],
                        'Kabuye' => [
                            'Bidudu', 'Kabuye', 'Karizinge', 'Rwagasiga', 'Rweteto'
                        ],
                        'Kagomasi' => [
                            'Akagako', 'Kagomasi', 'Kigarama', 'Kigusa', 'Mugorore'
                        ]
                    ],
                    'Juru' => [
                        'Bihari' => [
                            'Bihari', 'Gikundamvura', 'Kigembe', 'Mugorore', 'Rugunga'
                        ],
                        'Kibungo' => [
                            'Kibungo', 'Kigarama', 'Kigusa', 'Mugorore', 'Rugunga'
                        ]
                    ]
                ],
                'Gatsibo' => [
                    'Gatsibo' => [
                        'Gatsibo' => [
                            'Gatsibo', 'Kigarama', 'Kigusa', 'Mugorore', 'Rugunga'
                        ],
                        'Kibungo' => [
                            'Kibungo', 'Kigarama', 'Kigusa', 'Mugorore', 'Rugunga'
                        ]
                    ]
                ]
            ],
            'Kigali' => [
                'Gasabo' => [
                    'Gisozi' => [
                        'Gisozi' => [
                            'Gisozi', 'Kigarama', 'Kigusa', 'Mugorore', 'Rugunga'
                        ],
                        'Kimihurura' => [
                            'Kimihurura', 'Kigarama', 'Kigusa', 'Mugorore', 'Rugunga'
                        ]
                    ],
                    'Kacyiru' => [
                        'Kacyiru' => [
                            'Kacyiru', 'Kigarama', 'Kigusa', 'Mugorore', 'Rugunga'
                        ],
                        'Kimihurura' => [
                            'Kimihurura', 'Kigarama', 'Kigusa', 'Mugorore', 'Rugunga'
                        ]
                    ]
                ],
                'Kicukiro' => [
                    'Gikondo' => [
                        'Gikondo' => [
                            'Gikondo', 'Kigarama', 'Kigusa', 'Mugorore', 'Rugunga'
                        ],
                        'Kigarama' => [
                            'Kigarama', 'Kigusa', 'Mugorore', 'Rugunga', 'Rwampara'
                        ]
                    ]
                ]
            ]
        ];

        foreach ($locations as $provinceName => $districts) {
            $province = Province::create([
                'id' => Str::uuid(),
                'province' => $provinceName
            ]);

            foreach ($districts as $districtName => $sectors) {
                $district = District::create([
                    'id' => Str::uuid(),
                    'district' => $districtName,
                    'province_id' => $province->id
                ]);

                foreach ($sectors as $sectorName => $cells) {
                    $sector = Sector::create([
                        'id' => Str::uuid(),
                        'sector' => $sectorName,
                        'district_id' => $district->id
                    ]);

                    foreach ($cells as $cellName => $villages) {
                        $cell = Cell::create([
                            'id' => Str::uuid(),
                            'cell' => $cellName,
                            'sector_id' => $sector->id
                        ]);

                        foreach ($villages as $villageName) {
                            Village::create([
                                'id' => Str::uuid(),
                                'village' => $villageName,
                                'cell_id' => $cell->id
                            ]);
                        }
                    }
                }
            }
        }

        $this->command->info('Location data seeded successfully!');
    }
}
