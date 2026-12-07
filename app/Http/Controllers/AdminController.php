<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Setting;
use App\Models\Shipment;
use App\Models\User;
use App\Services\AuditService;
use App\Services\EtaService;
use App\Services\ExternalLogisticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function users()
    {
        $users = User::orderBy('id')->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request, AuditService $auditService)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_OPERATOR, User::ROLE_CUSTOMER])],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'email_verified_at' => now(),
        ]);

        $auditService->log('user_created', 'User', $user->id, "Created user {$user->email} ({$user->role})");

        return redirect()->back()->with('success', "User {$user->name} created.");
    }

    public function updateUserRole(Request $request, User $user, AuditService $auditService)
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_OPERATOR, User::ROLE_CUSTOMER])],
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== User::ROLE_ADMIN) {
            return redirect()->back()->with('error', 'You cannot demote your own administrator account.');
        }

        $oldRole = $user->role;
        $user->update(['role' => $validated['role']]);

        $auditService->log('user_role_updated', 'User', $user->id, "Changed role of {$user->email} from {$oldRole} to {$user->role}");

        return redirect()->back()->with('success', "Role updated for {$user->name}.");
    }

    public function carriers()
    {
        $carriers = Carrier::withCount('shipments')->orderBy('name')->paginate(15);
        return view('admin.carriers', compact('carriers'));
    }

    public function storeCarrier(Request $request, AuditService $auditService)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:20', 'unique:carriers,code'],
            'service_type' => ['required', Rule::in(['sea', 'air', 'land'])],
            'contact_email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string', 'max:40'],
        ]);

        $carrier = Carrier::create([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'service_type' => $validated['service_type'],
            'contact_email' => $validated['contact_email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'is_active' => true,
        ]);

        $auditService->log('carrier_created', 'Carrier', $carrier->id, "Added carrier {$carrier->name} ({$carrier->code})");

        return redirect()->back()->with('success', "Carrier {$carrier->name} added.");
    }

    public function toggleCarrier(Carrier $carrier, AuditService $auditService)
    {
        $carrier->update(['is_active' => !$carrier->is_active]);
        $auditService->log('carrier_toggled', 'Carrier', $carrier->id, "Set carrier {$carrier->code} active=" . ($carrier->is_active ? 'true' : 'false'));
        return redirect()->back()->with('success', "Carrier {$carrier->name} status updated.");
    }

    public function locations()
    {
        $locations = Location::orderBy('country')->orderBy('name')->paginate(15);
        return view('admin.locations', compact('locations'));
    }

    public function storeLocation(Request $request, AuditService $auditService, ExternalLogisticsService $externalService)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:20', 'unique:locations,code'],
            'type' => ['required', Rule::in(['origin', 'destination'])],
            'is_hub' => ['nullable', 'boolean'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $lat = $validated['latitude'] ?? null;
        $lng = $validated['longitude'] ?? null;

        if (($lat === null || $lng === null) && $request->boolean('auto_geocode')) {
            $geo = $externalService->geocode($validated['city'] . ', ' . $validated['country']);
            if ($geo['ok']) {
                $lat = $geo['latitude'];
                $lng = $geo['longitude'];
            }
        }

        $location = Location::create([
            'name' => $validated['name'],
            'city' => $validated['city'],
            'country' => $validated['country'],
            'code' => strtoupper($validated['code']),
            'type' => $validated['type'],
            'is_hub' => $request->boolean('is_hub'),
            'latitude' => $lat,
            'longitude' => $lng,
        ]);

        $auditService->log('location_created', 'Location', $location->id, "Added location {$location->name} ({$location->code})");

        return redirect()->back()->with('success', "Location {$location->name} added.");
    }

    public function auditLogs()
    {
        $logs = AuditLog::with('user')->latest()->paginate(20);
        return view('admin.audit-logs', compact('logs'));
    }

    public function settings(EtaService $etaService)
    {
        $settings = [
            'delay_threshold_hours' => $etaService->getDelayThresholdHours(),
            'company_name' => Setting::getValue('company_name', 'CargoTrace Global Logistics'),
            'support_email' => Setting::getValue('support_email', 'support@cargotrace.test'),
        ];

        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request, AuditService $auditService, EtaService $etaService)
    {
        $validated = $request->validate([
            'delay_threshold_hours' => ['required', 'integer', 'min:1', 'max:168'],
            'company_name' => ['required', 'string', 'max:120'],
            'support_email' => ['required', 'email', 'max:120'],
        ]);

        Setting::setValue('delay_threshold_hours', $validated['delay_threshold_hours']);
        Setting::setValue('company_name', $validated['company_name']);
        Setting::setValue('support_email', $validated['support_email']);

        // Re-evaluate delay flags on active shipments using new threshold
        Shipment::where('status', '!=', Shipment::STATUS_DELIVERED)->get()->each(function (Shipment $s) use ($etaService) {
            $etaService->evaluate($s);
            $s->save();
        });

        $auditService->log(
            'settings_updated',
            'Setting',
            null,
            "Updated delay threshold to {$validated['delay_threshold_hours']}h and platform settings."
        );

        return redirect()->back()->with('success', 'Settings saved and active shipment delay evaluations updated.');
    }
}
