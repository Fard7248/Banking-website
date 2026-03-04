<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RetailerRequest;
use App\Models\User;
use App\Models\Wallet;
use App\Models\SystemSetting;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RetailerRequestController extends Controller
{
    public function index()
    {
        $requests = RetailerRequest::with('distributor')->latest()->paginate(20);
        return view('admin.retailer.requests.index', compact('requests'));
    }

    public function show($id)
    {
        $request = RetailerRequest::with('distributor')->findOrFail($id);
        return view('admin.retailer.requests.show', compact('request'));
    }

    public function approve(Request $request, $id)
    {
        $r = RetailerRequest::findOrFail($id);
        if ($r->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        DB::beginTransaction();
        try {
            // Generate Random Password
            $password = Str::random(10);
            
            // Create the Retailer User
            $user = User::create([
                'name' => $r->name,
                'email' => $r->email,
                'phone' => $r->phone,
                'role' => 'retailer',
                'password' => Hash::make($password),
                'status' => 'active',
                'otp_login_enabled' => true,
                'parent_id' => $r->distributor_id,
                'pan_number' => $r->pan_number,
                'aadhaar_number' => $r->aadhaar_number,
                'state' => $r->state,
                'city' => $r->city,
                'pincode' => $r->pincode,
            ]);

            // Initialize Wallet
            Wallet::create(['user_id' => $user->id, 'balance' => 0]);

            // Mark Request as Approved
            $r->update([
                'status' => 'approved',
                'processed_at' => now(),
                'admin_remark' => $request->admin_remark ?? 'Approved by Admin'
            ]);

            DB::commit();

            // Refresh user to ensure customer_id and other auto-generated fields are loaded
            $user->refresh();

            // Send Notifications (Async or try-catch to prevent failure)
            try {
                $notif = new NotificationService();
                $appName = SystemSetting::get('gen_app_name', 'Bharat Banking');
                $loginUrl = route('login');

                $subject = "Welcome to $appName - Your Retailer Account is Active!";
                $msg = "Hello {$user->name},\n\nYour Retailer ID is now active.\n\n" .
                      "Login URL: $loginUrl\n" .
                      "Customer ID: *{$user->customer_id}*\n" .
                      "Username/Email: {$user->email}\n" .
                      "Password: $password\n\n" .
                      "Please change your password after your first login.";
                
                $result = $notif->sendDualNotification($user, $subject, $msg, false);
                Log::info('Retailer Onboarding Notification Result', ['user' => $user->id, 'result' => $result]);
            } catch (\Exception $e) {
                Log::error('Retailer Onboarding Notification Failed', ['error' => $e->getMessage(), 'user' => $user->id]);
            }

            return redirect()->route('admin.retailer-requests.index')->with('success', 'Retailer approved and account created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error approving request: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, $id)
    {
        $r = RetailerRequest::findOrFail($id);
        $request->validate(['admin_remark' => 'required|string']);

        $r->update([
            'status' => 'rejected',
            'processed_at' => now(),
            'admin_remark' => $request->admin_remark
        ]);

        // Optional: Refund distributor if rejected? 
        // User didn't specify refund, but usually it's expected.
        // For now, only rejection as requested.

        return redirect()->route('admin.retailer-requests.index')->with('success', 'Request rejected.');
    }
}
