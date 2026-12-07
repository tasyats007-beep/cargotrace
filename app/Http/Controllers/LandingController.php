<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $trackingNumber = trim((string) $request->query('tracking_number', ''));
        $trackedShipment = null;
        $notFound = false;

        if ($trackingNumber !== '') {
            $trackedShipment = Shipment::with(['origin', 'destination', 'carrier', 'trackingEvents'])
                ->where('tracking_number', $trackingNumber)
                ->first();

            if (!$trackedShipment) {
                $notFound = true;
            }
        }

        return view('welcome', [
            'trackingNumber' => $trackingNumber,
            'trackedShipment' => $trackedShipment,
            'notFound' => $notFound,
            'sampleNumbers' => Shipment::orderBy('id')->limit(3)->pluck('tracking_number'),
        ]);
    }
}
