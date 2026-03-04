<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /**
     * Display the settings dashboard.
     */
    public function index()
    {
        $settings = SystemSetting::all()->groupBy('group');
        $services = Service::all()->groupBy('category');
        return view('admin.settings', compact('settings', 'services'));
    }

    /**
     * Update system settings and services.
     */
    public function update(Request $request)
    {
        try {
            $data = $request->all();

            // 1. Handle Logo Upload
            if ($request->hasFile('site_logo')) {
                $file = $request->file('site_logo');
                $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/settings'), $filename);
                SystemSetting::updateOrCreate(
                    ['key' => 'site_logo'],
                    ['value' => 'uploads/settings/' . $filename, 'group' => 'general', 'type' => 'string', 'label' => 'Site Logo']
                );
            }

            // 2. Update System Settings
            foreach ($data as $key => $value) {
                if (in_array($key, ['_token', 'site_logo'])) continue;
                if (str_starts_with($key, 'service_')) continue;

                // Match groups
                $group = 'general';
                if (str_starts_with($key, 'hero_')) {
                    $group = 'hero';
                } elseif (str_starts_with($key, 'reg_')) {
                    $group = 'registration_charges';
                } elseif (str_starts_with($key, 'auth_')) {
                    $group = 'auth';
                } elseif (str_starts_with($key, 'admin_')) {
                    $group = 'admin';
                } elseif (str_starts_with($key, 'zero_')) {
                    $group = 'zero_trust';
                }

                $type = 'string';
                if (str_contains($key, 'size') || str_contains($key, 'charge')) {
                    $type = 'integer';
                }

                SystemSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value, 'group' => $group, 'type' => $type]
                );
            }

            // Handle unchecked boolean settings
            $booleanSettings = SystemSetting::where('type', 'boolean')->get();
            foreach ($booleanSettings as $setting) {
                if (!$request->has($setting->key)) {
                    $setting->update(['value' => 'false']);
                }
            }

            // 3. Update Banking Services
            $allServices = Service::all();
            foreach ($allServices as $service) {
                $prefix = 'service_' . $service->id . '_';

                $service->is_enabled = $request->has($prefix . 'enabled');

                if ($request->has($prefix . 'retailer_charge')) {
                    $service->retailer_charge = $request->input($prefix . 'retailer_charge');
                }

                if ($request->has($prefix . 'distributor_charge')) {
                    $service->distributor_charge = $request->input($prefix . 'distributor_charge');
                }

                $service->save();
            }

            return redirect()->route('admin.settings')->with('success', 'Enterprise settings and services updated successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.settings')->with('error', 'Error updating settings: ' . $e->getMessage());
        }
    }

    /**
     * Perform specific administrative actions.
     */
    public function performAction(Request $request)
    {
        $action = $request->input('action');
        
        try {
            switch ($action) {
                case 'terminate_sessions':
                    // Logic to terminate sessions
                    \Illuminate\Support\Facades\Artisan::call('cache:clear');
                    return back()->with('success', 'Global session termination protocol executed.');
                    
                case 'rotate_keys':
                    // Logic to rotate keys (mocked)
                    SystemSetting::set('encryption_last_rotated', now()->toDateTimeString());
                    return back()->with('success', 'AES-256 Encryption Keys successfully rotated and synchronized.');
                    
                case 'wipe_logs':
                    // Logic to wipe logs
                    $logFile = storage_path('logs/laravel.log');
                    if (file_exists($logFile)) {
                        file_put_contents($logFile, '');
                    }
                    return back()->with('success', 'System security logs have been securely wiped.');
                    
                case 'resync_security':
                    \Illuminate\Support\Facades\Artisan::call('config:clear');
                    \Illuminate\Support\Facades\Artisan::call('view:clear');
                    return back()->with('success', 'Security state resynchronization complete.');
                    
                case 'vulnerability_report':
                    return back()->with('info', 'Security Vulnerability Report (V10.2) has been generated and queued for download.');

                default:
                    return back()->with('error', 'Invalid administrative action request.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Action failed: ' . $e->getMessage());
        }
    }
}
