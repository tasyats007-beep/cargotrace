<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Setting;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Database\Seeder;

class ShipmentSeeder extends Seeder
{
    public function run(): void
    {
        Setting::setValue('delay_threshold_hours', '12', 'Minimum hours past expected arrival before marking shipment as delayed.');
        Setting::setValue('company_name', 'CargoTrace Global Logistics', 'Display name of the logistics platform.');
        Setting::setValue('support_email', 'support@cargotrace.test', 'Primary support email for customer inquiries.');

        $admin = User::where('email', 'admin@cargotrace.test')->first();
        $operator = User::where('email', 'operator@cargotrace.test')->first();
        $customer1 = User::where('email', 'customer@cargotrace.test')->first();
        $customer2 = User::where('email', 'customer2@cargotrace.test')->first();

        $maersk = Carrier::where('code', 'MAEU')->first();
        $cma = Carrier::where('code', 'CMDU')->first();
        $sqc = Carrier::where('code', 'SQC')->first();
        $dhl = Carrier::where('code', 'DHLGF')->first();

        $jkt = Location::where('code', 'IDJKT')->first();
        $sin = Location::where('code', 'SGSIN')->first();
        $pkg = Location::where('code', 'MYPKG')->first();
        $lch = Location::where('code', 'THLCH')->first();
        $cmb = Location::where('code', 'LKCMB')->first();
        $psd = Location::where('code', 'EGPSD')->first();
        $rtm = Location::where('code', 'NLRTM')->first();
        $ham = Location::where('code', 'DEHAM')->first();
        $anr = Location::where('code', 'BEANR')->first();
        $fxt = Location::where('code', 'GBFXT')->first();

        $samples = [
            [
                'tracking_number' => 'CT-20261101-SEA1',
                'customer_id' => $customer1->id,
                'carrier_id' => $maersk->id,
                'origin_id' => $jkt->id,
                'destination_id' => $rtm->id,
                'weight' => 14500,
                'cargo_type' => 'Electronic Components (40ft HC)',
                'volume_cbm' => 58.5,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'expected_departure' => now()->subDays(12),
                'expected_arrival' => now()->addDays(4),
                'estimated_arrival' => now()->addDays(5)->addHours(18),
                'is_delayed' => true,
                'delay_hours' => 42,
                'delay_reason' => 'Customs Hold & Port Congestion at Suez Canal Transit Hub.',
                'items' => [
                    ['name' => 'Industrial PCB Modules', 'sku' => 'PCB-8840', 'quantity' => 240, 'weight_kg' => 8200, 'volume_cbm' => 32.0],
                    ['name' => 'Power Inverter Units', 'sku' => 'INV-220V', 'quantity' => 120, 'weight_kg' => 6300, 'volume_cbm' => 26.5],
                ],
                'events' => [
                    ['status' => 'created', 'location' => $jkt, 'days_ago' => 13, 'note' => 'Booking order registered for Tanjung Priok -> Rotterdam.'],
                    ['status' => 'booked', 'location' => $jkt, 'days_ago' => 12, 'note' => 'Container MSKU-9048210 confirmed on Maersk Vessel.'],
                    ['status' => 'picked_up', 'location' => $jkt, 'days_ago' => 11, 'note' => 'Container gated in at Tanjung Priok Terminal 3.'],
                    ['status' => 'in_transit', 'location' => $sin, 'days_ago' => 9, 'note' => 'Transshipped via PSA Singapore Mega Terminal.'],
                    ['status' => 'in_transit', 'location' => $psd, 'days_ago' => 2, 'note' => 'Arrived at Suez Canal anchorage; awaiting customs clearance.', 'is_exception' => true],
                ],
                'exception' => [
                    'type' => 'customs_hold',
                    'priority' => 'high',
                    'status' => 'in_progress',
                    'description' => 'Random customs inspection on HS Code 8542 at Port Said transit checkpoint.',
                    'handled_by' => $operator->id,
                ],
            ],
            [
                'tracking_number' => 'CT-20261102-AIR2',
                'customer_id' => $customer1->id,
                'carrier_id' => $sqc->id,
                'origin_id' => $sin->id,
                'destination_id' => $ham->id,
                'weight' => 1850,
                'cargo_type' => 'Medical Diagnostic Kits',
                'volume_cbm' => 8.2,
                'status' => Shipment::STATUS_DELIVERED,
                'expected_departure' => now()->subDays(6),
                'expected_arrival' => now()->subDays(2),
                'estimated_arrival' => now()->subDays(2)->subHours(3),
                'delivered_at' => now()->subDays(2)->subHours(3),
                'is_delayed' => false,
                'delay_hours' => 0,
                'delay_reason' => null,
                'items' => [
                    ['name' => 'Cold-Chain Diagnostic Sensors', 'sku' => 'MED-901', 'quantity' => 500, 'weight_kg' => 1850, 'volume_cbm' => 8.2],
                ],
                'events' => [
                    ['status' => 'created', 'location' => $sin, 'days_ago' => 7, 'note' => 'Air waybill created for temperature-controlled cargo.'],
                    ['status' => 'booked', 'location' => $sin, 'days_ago' => 6, 'note' => 'Space confirmed on SQ Cargo Flight SQ7142.'],
                    ['status' => 'picked_up', 'location' => $sin, 'days_ago' => 5, 'note' => 'Cargo accepted at Changi Airfreight Centre.'],
                    ['status' => 'in_transit', 'location' => $cmb, 'days_ago' => 4, 'note' => 'Technical refuel stopover cleared.'],
                    ['status' => 'delivered', 'location' => $ham, 'days_ago' => 2, 'note' => 'Delivered and signed by Hamburg Medical Distribution.'],
                ],
            ],
            [
                'tracking_number' => 'CT-20261103-SEA3',
                'customer_id' => $customer1->id,
                'carrier_id' => $cma->id,
                'origin_id' => $pkg->id,
                'destination_id' => $anr->id,
                'weight' => 11200,
                'cargo_type' => 'Natural Rubber & Textiles',
                'volume_cbm' => 44.0,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'expected_departure' => now()->subDays(9),
                'expected_arrival' => now()->addDays(6),
                'estimated_arrival' => now()->addDays(6)->addHours(4),
                'is_delayed' => false,
                'delay_hours' => 4,
                'delay_reason' => null,
                'items' => [
                    ['name' => 'Industrial Rubber Sheets', 'sku' => 'RUB-400', 'quantity' => 80, 'weight_kg' => 11200, 'volume_cbm' => 44.0],
                ],
                'events' => [
                    ['status' => 'created', 'location' => $pkg, 'days_ago' => 10, 'note' => 'Shipment registered by PT Nusantara Export.'],
                    ['status' => 'booked', 'location' => $pkg, 'days_ago' => 9, 'note' => 'Vessel slot reserved on CMA CGM Marco Polo.'],
                    ['status' => 'picked_up', 'location' => $pkg, 'days_ago' => 8, 'note' => 'Loaded onto vessel at Port Klang Westports.'],
                    ['status' => 'in_transit', 'location' => $cmb, 'days_ago' => 4, 'note' => 'Departed Colombo Transshipment Hub toward Red Sea.'],
                ],
            ],
            [
                'tracking_number' => 'CT-20261104-SEA4',
                'customer_id' => $customer2->id,
                'carrier_id' => $maersk->id,
                'origin_id' => $lch->id,
                'destination_id' => $fxt->id,
                'weight' => 9600,
                'cargo_type' => 'Automotive Spare Parts',
                'volume_cbm' => 36.0,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'expected_departure' => now()->subDays(14),
                'expected_arrival' => now()->addDays(2),
                'estimated_arrival' => now()->addDays(3)->addHours(14),
                'is_delayed' => true,
                'delay_hours' => 38,
                'delay_reason' => 'Weather Delay in Arabian Sea and Felixstowe berth queue.',
                'items' => [
                    ['name' => 'Brake Assembly Kits', 'sku' => 'AUTO-552', 'quantity' => 320, 'weight_kg' => 9600, 'volume_cbm' => 36.0],
                ],
                'events' => [
                    ['status' => 'created', 'location' => $lch, 'days_ago' => 15, 'note' => 'Order created for EuroTrade Imports BV.'],
                    ['status' => 'booked', 'location' => $lch, 'days_ago' => 14, 'note' => 'Booking confirmed with Maersk.'],
                    ['status' => 'picked_up', 'location' => $lch, 'days_ago' => 13, 'note' => 'Departed Laem Chabang Terminal B2.'],
                    ['status' => 'in_transit', 'location' => $sin, 'days_ago' => 10, 'note' => 'Feeder transfer completed at Singapore.'],
                    ['status' => 'in_transit', 'location' => $cmb, 'days_ago' => 5, 'note' => 'Vessel speed reduced due to monsoon weather advisory.', 'is_exception' => true],
                ],
                'exception' => [
                    'type' => 'weather_delay',
                    'priority' => 'medium',
                    'status' => 'open',
                    'description' => 'Rough sea state in Indian Ocean causing 38-hour schedule slip.',
                ],
            ],
            [
                'tracking_number' => 'CT-20261105-AIR5',
                'customer_id' => $customer1->id,
                'carrier_id' => $dhl->id,
                'origin_id' => $jkt->id,
                'destination_id' => $rtm->id,
                'weight' => 640,
                'cargo_type' => 'Garment Samples & Textiles',
                'volume_cbm' => 3.5,
                'status' => Shipment::STATUS_PICKED_UP,
                'expected_departure' => now()->subDay(),
                'expected_arrival' => now()->addDays(3),
                'estimated_arrival' => now()->addDays(3),
                'is_delayed' => false,
                'delay_hours' => 0,
                'items' => [
                    ['name' => 'Apparel Prototype Boxes', 'sku' => 'GRM-118', 'quantity' => 45, 'weight_kg' => 640, 'volume_cbm' => 3.5],
                ],
                'events' => [
                    ['status' => 'created', 'location' => $jkt, 'days_ago' => 2, 'note' => 'Shipment registered for express air freight.'],
                    ['status' => 'booked', 'location' => $jkt, 'days_ago' => 2, 'note' => 'DHL Global Forwarding airway bill issued.'],
                    ['status' => 'picked_up', 'location' => $jkt, 'days_ago' => 1, 'note' => 'Picked up from Jakarta warehouse and cleared export scan.'],
                ],
            ],
            [
                'tracking_number' => 'CT-20261106-SEA6',
                'customer_id' => $customer1->id,
                'carrier_id' => $cma->id,
                'origin_id' => $jkt->id,
                'destination_id' => $ham->id,
                'weight' => 18200,
                'cargo_type' => 'Specialty Coffee Beans (20ft)',
                'volume_cbm' => 28.0,
                'status' => Shipment::STATUS_BOOKED,
                'expected_departure' => now()->addDays(2),
                'expected_arrival' => now()->addDays(22),
                'estimated_arrival' => now()->addDays(22),
                'is_delayed' => false,
                'delay_hours' => 0,
                'items' => [
                    ['name' => 'Arabica Gayo Green Beans (60kg Bags)', 'sku' => 'COF-GY60', 'quantity' => 300, 'weight_kg' => 18200, 'volume_cbm' => 28.0],
                ],
                'events' => [
                    ['status' => 'created', 'location' => $jkt, 'days_ago' => 2, 'note' => 'Export order registered.'],
                    ['status' => 'booked', 'location' => $jkt, 'days_ago' => 1, 'note' => 'Container allocation confirmed at Tanjung Priok.'],
                ],
            ],
            [
                'tracking_number' => 'CT-20261107-SEA7',
                'customer_id' => $customer2->id,
                'carrier_id' => $maersk->id,
                'origin_id' => $sin->id,
                'destination_id' => $rtm->id,
                'weight' => 15000,
                'cargo_type' => 'Precision Machinery',
                'volume_cbm' => 52.0,
                'status' => Shipment::STATUS_DELIVERED,
                'expected_departure' => now()->subDays(25),
                'expected_arrival' => now()->subDays(4),
                'estimated_arrival' => now()->subDays(3),
                'delivered_at' => now()->subDays(3),
                'is_delayed' => true,
                'delay_hours' => 24,
                'delay_reason' => 'Minor documentation verification delay at Rotterdam gate.',
                'items' => [
                    ['name' => 'CNC Milling Spindle', 'sku' => 'CNC-700', 'quantity' => 12, 'weight_kg' => 15000, 'volume_cbm' => 52.0],
                ],
                'events' => [
                    ['status' => 'created', 'location' => $sin, 'days_ago' => 26, 'note' => 'Shipment registered.'],
                    ['status' => 'booked', 'location' => $sin, 'days_ago' => 25, 'note' => 'Booked on Maersk Europe Express.'],
                    ['status' => 'picked_up', 'location' => $sin, 'days_ago' => 24, 'note' => 'Loaded at PSA Singapore.'],
                    ['status' => 'in_transit', 'location' => $psd, 'days_ago' => 12, 'note' => 'Passed Suez Canal northbound convoy.'],
                    ['status' => 'delivered', 'location' => $rtm, 'days_ago' => 3, 'note' => 'Delivered at Rotterdam Maasvlakte after document check.'],
                ],
                'exception' => [
                    'type' => 'documentation_issue',
                    'priority' => 'low',
                    'status' => 'resolved',
                    'description' => 'Certificate of Origin stamp clarified with customs broker.',
                    'handled_by' => $operator->id,
                    'resolved' => true,
                ],
            ],
            [
                'tracking_number' => 'CT-20261108-AIR8',
                'customer_id' => $customer1->id,
                'carrier_id' => $sqc->id,
                'origin_id' => $sin->id,
                'destination_id' => $anr->id,
                'weight' => 420,
                'cargo_type' => 'Optical Laboratory Lenses',
                'volume_cbm' => 1.8,
                'status' => Shipment::STATUS_CREATED,
                'expected_departure' => now()->addDays(1),
                'expected_arrival' => now()->addDays(4),
                'estimated_arrival' => now()->addDays(4),
                'is_delayed' => false,
                'delay_hours' => 0,
                'items' => [
                    ['name' => 'Precision Optical Glass', 'sku' => 'OPT-301', 'quantity' => 60, 'weight_kg' => 420, 'volume_cbm' => 1.8],
                ],
                'events' => [
                    ['status' => 'created', 'location' => $sin, 'days_ago' => 0, 'note' => 'Shipment draft created and awaiting carrier confirmation.'],
                ],
            ],
        ];

        foreach ($samples as $sample) {
            $shipment = Shipment::updateOrCreate(
                ['tracking_number' => $sample['tracking_number']],
                [
                    'customer_id' => $sample['customer_id'],
                    'carrier_id' => $sample['carrier_id'],
                    'origin_id' => $sample['origin_id'],
                    'destination_id' => $sample['destination_id'],
                    'weight' => $sample['weight'],
                    'cargo_type' => $sample['cargo_type'],
                    'volume_cbm' => $sample['volume_cbm'],
                    'status' => $sample['status'],
                    'eta' => $sample['estimated_arrival'],
                    'expected_departure' => $sample['expected_departure'],
                    'expected_arrival' => $sample['expected_arrival'],
                    'estimated_arrival' => $sample['estimated_arrival'],
                    'delivered_at' => $sample['delivered_at'] ?? null,
                    'is_delayed' => $sample['is_delayed'],
                    'delay_hours' => $sample['delay_hours'],
                    'delay_reason' => $sample['delay_reason'] ?? null,
                ]
            );

            if ($shipment->items()->count() === 0) {
                foreach ($sample['items'] as $item) {
                    ShipmentItem::create([
                        'shipment_id' => $shipment->id,
                        'name' => $item['name'],
                        'sku' => $item['sku'],
                        'quantity' => $item['quantity'],
                        'weight_kg' => $item['weight_kg'],
                        'volume_cbm' => $item['volume_cbm'],
                    ]);
                }
            }

            if ($shipment->trackingEvents()->count() === 0) {
                foreach ($sample['events'] as $ev) {
                    TrackingEvent::create([
                        'shipment_id' => $shipment->id,
                        'status' => $ev['status'],
                        'location_id' => $ev['location']->id,
                        'location_name' => $ev['location']->name,
                        'latitude' => $ev['location']->latitude,
                        'longitude' => $ev['location']->longitude,
                        'created_by' => $operator->id,
                        'event_at' => now()->subDays($ev['days_ago']),
                        'note' => $ev['note'],
                        'is_exception' => $ev['is_exception'] ?? false,
                    ]);
                }
            }

            if (!empty($sample['exception']) && $shipment->exceptions()->count() === 0) {
                $ex = $sample['exception'];
                ShipmentException::create([
                    'shipment_id' => $shipment->id,
                    'type' => $ex['type'],
                    'priority' => $ex['priority'],
                    'status' => $ex['status'],
                    'description' => $ex['description'],
                    'handled_by' => $ex['handled_by'] ?? null,
                    'handled_at' => !empty($ex['resolved']) ? now()->subDays(3) : null,
                ]);
            }
        }

        if (Notification::count() === 0) {
            $delayedShipment = Shipment::where('tracking_number', 'CT-20261101-SEA1')->first();
            Notification::create([
                'user_id' => $customer1->id,
                'shipment_id' => $delayedShipment->id,
                'title' => 'Delay & Exception Alert: CT-20261101-SEA1',
                'body' => 'Customs Hold at Suez Canal Transit Hub. Estimated arrival delayed by 42 hours.',
                'type' => 'danger',
                'read' => false,
            ]);
            Notification::create([
                'user_id' => $operator->id,
                'shipment_id' => $delayedShipment->id,
                'title' => 'High Priority Exception: CT-20261101-SEA1',
                'body' => 'Customs Hold requires operator follow-up with Port Said customs broker.',
                'type' => 'danger',
                'read' => false,
            ]);
            Notification::create([
                'user_id' => $admin->id,
                'shipment_id' => $delayedShipment->id,
                'title' => 'Delay Threshold Exceeded: CT-20261101-SEA1',
                'body' => 'Shipment delay (42h) exceeded the 12h operational threshold.',
                'type' => 'warning',
                'read' => true,
                'read_at' => now()->subHours(2),
            ]);
        }

        if (AuditLog::count() === 0) {
            AuditLog::create([
                'user_id' => $admin->id,
                'action' => 'system_seeded',
                'model' => 'Setting',
                'model_id' => 1,
                'description' => 'Initialized CargoTrace Southeast Asia -> Europe demo dataset and 12h delay threshold.',
                'ip_address' => '127.0.0.1',
            ]);
        }
    }
}
