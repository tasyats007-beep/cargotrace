<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            // Southeast Asia Origins
            [
                'name' => 'Tanjung Priok Port, Jakarta',
                'city' => 'Jakarta',
                'country' => 'Indonesia',
                'code' => 'IDJKT',
                'type' => 'origin',
                'is_hub' => false,
                'latitude' => -6.1045,
                'longitude' => 106.8805,
            ],
            [
                'name' => 'PSA Singapore Mega Terminal',
                'city' => 'Singapore',
                'country' => 'Singapore',
                'code' => 'SGSIN',
                'type' => 'origin',
                'is_hub' => true,
                'latitude' => 1.2644,
                'longitude' => 103.8220,
            ],
            [
                'name' => 'Port Klang Terminal',
                'city' => 'Klang',
                'country' => 'Malaysia',
                'code' => 'MYPKG',
                'type' => 'origin',
                'is_hub' => false,
                'latitude' => 3.0005,
                'longitude' => 101.3929,
            ],
            [
                'name' => 'Laem Chabang Port',
                'city' => 'Chonburi',
                'country' => 'Thailand',
                'code' => 'THLCH',
                'type' => 'origin',
                'is_hub' => false,
                'latitude' => 13.0844,
                'longitude' => 100.8832,
            ],
            // Transit Hubs (listed as origin/destination compatible with enum)
            [
                'name' => 'Colombo Transshipment Hub',
                'city' => 'Colombo',
                'country' => 'Sri Lanka',
                'code' => 'LKCMB',
                'type' => 'origin',
                'is_hub' => true,
                'latitude' => 6.9497,
                'longitude' => 79.8428,
            ],
            [
                'name' => 'Suez Canal Transit Hub',
                'city' => 'Port Said',
                'country' => 'Egypt',
                'code' => 'EGPSD',
                'type' => 'destination',
                'is_hub' => true,
                'latitude' => 31.2653,
                'longitude' => 32.3019,
            ],
            // European Destinations
            [
                'name' => 'Port of Rotterdam (Maasvlakte)',
                'city' => 'Rotterdam',
                'country' => 'Netherlands',
                'code' => 'NLRTM',
                'type' => 'destination',
                'is_hub' => false,
                'latitude' => 51.9495,
                'longitude' => 4.0285,
            ],
            [
                'name' => 'Port of Hamburg (HHLA)',
                'city' => 'Hamburg',
                'country' => 'Germany',
                'code' => 'DEHAM',
                'type' => 'destination',
                'is_hub' => false,
                'latitude' => 53.5326,
                'longitude' => 9.9327,
            ],
            [
                'name' => 'Port of Antwerp-Bruges',
                'city' => 'Antwerp',
                'country' => 'Belgium',
                'code' => 'BEANR',
                'type' => 'destination',
                'is_hub' => false,
                'latitude' => 51.2689,
                'longitude' => 4.3372,
            ],
            [
                'name' => 'Port of Felixstowe',
                'city' => 'Felixstowe',
                'country' => 'United Kingdom',
                'code' => 'GBFXT',
                'type' => 'destination',
                'is_hub' => false,
                'latitude' => 51.9547,
                'longitude' => 1.3204,
            ],
        ];

        foreach ($locations as $loc) {
            Location::updateOrCreate(['code' => $loc['code']], $loc);
        }
    }
}
