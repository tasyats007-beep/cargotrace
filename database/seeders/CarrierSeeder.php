<?php

namespace Database\Seeders;

use App\Models\Carrier;
use Illuminate\Database\Seeder;

class CarrierSeeder extends Seeder
{
    public function run(): void
    {
        $carriers = [
            [
                'name' => 'Maersk Asia-Europe Line',
                'code' => 'MAEU',
                'service_type' => 'sea',
                'contact_email' => 'ops@maeu-demo.test',
                'phone' => '+65 6222 8800',
                'is_active' => true,
            ],
            [
                'name' => 'CMA CGM EuroSea Freight',
                'code' => 'CMDU',
                'service_type' => 'sea',
                'contact_email' => 'support@cmdu-demo.test',
                'phone' => '+33 4 88 91 90 00',
                'is_active' => true,
            ],
            [
                'name' => 'Singapore Airlines Cargo',
                'code' => 'SQC',
                'service_type' => 'air',
                'contact_email' => 'cargo@sqc-demo.test',
                'phone' => '+65 6541 5300',
                'is_active' => true,
            ],
            [
                'name' => 'DHL Global Forwarding EU',
                'code' => 'DHLGF',
                'service_type' => 'air',
                'contact_email' => 'eu-desk@dhl-demo.test',
                'phone' => '+49 228 1820',
                'is_active' => true,
            ],
        ];

        foreach ($carriers as $carrier) {
            Carrier::updateOrCreate(['code' => $carrier['code']], $carrier);
        }
    }
}
