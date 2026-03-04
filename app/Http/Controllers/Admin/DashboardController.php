<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => \App\Models\User::count(),
            'active_retailers' => \App\Models\User::where('role', 'retailer')->where('status', 'active')->count(),
            'active_distributors' => \App\Models\User::where('role', 'distributor')->where('status', 'active')->count(),
            'system_wallet' => \App\Models\Wallet::sum('balance'),
            'pending_kyc' => \App\Models\KycDetail::where('status', 'pending')->count(),
            'today_revenue' => 0, // Placeholder
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function apiCenter()
    {
        $apis = \App\Models\ApiSetting::all()->groupBy('type');
        return view('admin.api_center', compact('apis'));
    }

    public function switchboard()
    {
        $services = \App\Models\Service::all()->groupBy('category');
        return view('admin.switchboard', compact('services'));
    }

    public function updateService(Request $request)
    {
        // logic for updating service status
        return back()->with('success', 'Service configuration updated.');
    }

    public function finance(Request $request)
    {
        $query = \App\Models\Transaction::with('user')->latest();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('txid', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('user', function($qu) use ($search) {
                      $qu->where('name', 'LIKE', '%' . $search . '%')
                        ->orWhere('email', 'LIKE', '%' . $search . '%')
                        ->orWhere('phone', 'LIKE', '%' . $search . '%')
                        ->orWhere('customer_id', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        $transactions = $query->paginate(50);
        $users = \App\Models\User::where('role', '!=', 'admin')->get(['id', 'name', 'email', 'phone']);

        return view('admin.finance', compact('transactions', 'users'));
    }

    public function manualCredit(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function() use ($request) {
            $wallet = \App\Models\Wallet::firstOrCreate(['user_id' => $request->user_id]);
            $before_balance = $wallet->balance;
            
            $wallet->increment('balance', $request->amount);
            
            $txn = \App\Models\Transaction::create([
                'txid' => 'MAN-' . strtoupper(substr(uniqid(), -8)),
                'user_id' => $request->user_id,
                'amount' => $request->amount,
                'before_balance' => $before_balance,
                'after_balance' => $wallet->fresh()->balance,
                'type' => 'credit',
                'service_type' => 'MANUAL_CREDIT',
                'status' => 'success',
                'description' => $request->description,
            ]);

            // Send Dual Notification
            try {
                $user = \App\Models\User::find($request->user_id);
                $service = new \App\Services\NotificationService();
                $emailContent = view('emails.wallet_credited', [
                    'name'        => $user->name,
                    'amount'      => $request->amount,
                    'txid'        => $txn->txid,
                    'description' => $request->description,
                    'new_balance' => $txn->after_balance
                ])->render();
                
                $service->sendDualNotification($user, 'Wallet Credited - Bharat Banking', $emailContent);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Manual credit notification failed', ['error' => $e->getMessage()]);
            }
        });

        return back()->with('success', 'Wallet credited successfully.');
    }

    public function exportLedger()
    {
        $transactions = \App\Models\Transaction::with('user')->latest()->get();
        
        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['TXID', 'User', 'Type', 'Service', 'Amount', 'Before', 'After', 'Status', 'Description', 'Date']);

            foreach ($transactions as $txn) {
                fputcsv($file, [
                    $txn->txid,
                    $txn->user->name ?? 'N/A',
                    strtoupper($txn->type),
                    $txn->service_type,
                    $txn->amount,
                    $txn->before_balance,
                    $txn->after_balance,
                    $txn->status,
                    $txn->description,
                    $txn->created_at->format('d-m-Y H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=finance_ledger_" . date('Ymd_His') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ]);
    }

    public function users(Request $request)
    {
        $query = \App\Models\User::where('role', '!=', 'admin')
            ->with(['wallet'])
            ->withCount(['pendingRequests as pending_governance_count' => function($query) {
                $query->where('status', 'pending');
            }])
            ->latest();

        if ($request->has('search') && !empty($request->search)) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('email', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('phone', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('customer_id', 'LIKE', '%' . $request->search . '%');
            });
        }

        $users = $query->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function kyc()
    {
        $kycs = \App\Models\KycDetail::with('user')->latest()->get();
        return view('admin.kyc', compact('kycs'));
    }

    public function updateApi(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'provider' => 'required|string',
            'credentials' => 'required',
        ]);

        \App\Models\ApiSetting::updateOrCreate(
            ['type' => $request->type],
            [
                'provider' => $request->provider,
                'credentials' => $request->credentials,
                'webhook_url' => $request->webhook_url,
                'is_active' => $request->has('is_active')
            ]
        );

        return back()->with('success', strtoupper($request->type) . ' configuration updated successfully.');
    }

    public function storeUser(Request $request)
    {
        $minLen = \App\Models\SystemSetting::get('auth_pwd_min_length', 8);
        $useComplexity = \App\Models\SystemSetting::get('auth_pwd_complexity', 'true') === 'true';
        $pwdRules = ['required', 'string', 'min:' . $minLen];
        if ($useComplexity) {
            $pwdRules[] = 'regex:/[a-z]/';
            $pwdRules[] = 'regex:/[A-Z]/';
            $pwdRules[] = 'regex:/[0-9]/';
            $pwdRules[] = 'regex:/[@$!%*#?&]/';
        }

        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|string|email|max:255|unique:users',
            'phone'          => 'required|string|max:15|unique:users',
            'password'       => $pwdRules,
            'role'           => 'required|in:distributor,retailer',
            'risk_score'     => 'nullable|integer|min:0|max:100',
            'aadhaar_number' => 'required|string|size:12',
            'pan_number'     => 'required|string|size:10',
            'state'          => 'required|string',
            'city'           => 'required|string',
            'pincode'        => 'required|string|size:6',
        ], [
            'password.regex' => 'Password must include uppercase, lowercase, number, and special character.'
        ]);

        $plainPassword = $request->password;

        $user = \App\Models\User::create([
            'name'                    => $request->name,
            'email'                   => $request->email,
            'phone'                   => $request->phone,
            'password'                => \Illuminate\Support\Facades\Hash::make($plainPassword),
            'role'                    => $request->role,
            'status'                  => 'active',
            'risk_score'              => $request->risk_score ?? 0,
            'device_lock_enabled'    => $request->has('device_lock_enabled'),
            'geo_restriction_enabled' => $request->has('geo_restriction_enabled'),
            'pep_flag'                => $request->has('pep_flag'),
            'aadhaar_number'          => $request->aadhaar_number,
            'pan_number'             => strtoupper($request->pan_number),
            'state'                   => $request->state,
            'city'                    => $request->city,
            'pincode'                 => $request->pincode,
            'customer_id'             => 'BB-' . strtoupper(substr(uniqid(), -8)),
        ]);

        // Create initial wallet
        $user->wallet()->create(['balance' => 0]);

        // Send Success Email via NotificationService
        try {
            $notif = new \App\Services\NotificationService();
            $emailContent = view('emails.registration_success', [
                'name'     => $user->name,
                'email'    => $user->email,
                'password' => $plainPassword
            ])->render();
            
            $notif->sendDualNotification($user, 'Welcome to Bharat Banking - Account Created by Administrator', $emailContent);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Admin user creation email failed', ['error' => $e->getMessage()]);
        }

        // Store credentials in session for immediate display in Admin UI
        session([
            'last_created_user_id' => $user->email,
            'last_created_user_pwd' => $plainPassword,
            'last_created_user_name' => $user->name
        ]);

        return back()->with('success', 'User ' . $user->name . ' created successfully. Credentials sent to email.');
    }

    public function updateUser(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);

        $request->validate([
            'name'       => 'required|string|max:255',
            'status'     => 'required|string',
            'role'       => 'required|in:distributor,retailer',
            'reason'     => 'required|string|min:3',
            'risk_score' => 'nullable|integer|min:0|max:100',
        ]);

        \App\Services\MakerCheckerService::createRequest(
            'User', $user->id, 'Profile Update',
            [
                'name'                    => $request->name,
                'status'                  => $request->status,
                'role'                    => $request->role,
                'status_changed_at'       => now(),
                'status_change_reason'    => $request->reason,
                'risk_score'              => $request->risk_score ?? 0,
                'device_lock_enabled'     => $request->has('device_lock_enabled'),
                'geo_restriction_enabled' => $request->has('geo_restriction_enabled'),
                'pep_flag'                => $request->has('pep_flag'),
            ],
            $request->reason
        );

        $user->logAudit('Update Requested', 'Admin requested profile/status change: ' . $request->reason, [
            'new_status' => $request->status, 'new_role' => $request->role,
            'reason' => $request->reason, 'risk_score' => $request->risk_score,
        ]);

        return back()->with('success', 'Update request submitted for approval (Dual Approval Mode).');
    }

    /**
     * Ultra Level: Update basic profile fields directly (no maker-checker needed for profile info).
     */
    public function updateUserProfile(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);

        try {
            $request->validate([
                'name'                 => 'required|string|max:255',
                'email'                => 'required|email|unique:users,email,' . $id,
                'phone'                => 'required|string|unique:users,phone,' . $id,
                'username'             => 'nullable|string|max:50|unique:users,username,' . $id,
                'employee_id'          => 'nullable|string|max:50',
                'department'           => 'nullable|string|max:100',
                'designation'          => 'nullable|string|max:100',
                'reporting_manager_id' => 'nullable|exists:users,id',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => implode(' ', $e->validator->errors()->all()),
            ], 422);
        }

        $user->update($request->only([
            'name', 'email', 'phone', 'username',
            'employee_id', 'department', 'designation', 'reporting_manager_id',
        ]));

        $user->logAudit('Profile Updated', 'Admin directly updated basic profile info.');

        return response()->json(['success' => true, 'message' => 'Profile updated successfully.']);
    }

    /**
     * Ultra Level: Security actions
     */
    public function lockAccount($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->update(['locked_at' => now(), 'status' => 'suspended']);
        $user->logAudit('Account Locked', 'Admin locked this account.');
        return response()->json(['success' => true, 'message' => 'Account locked successfully.']);
    }

    public function unlockAccount($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->update(['locked_at' => null, 'status' => 'active']);
        $user->logAudit('Account Unlocked', 'Admin unlocked this account.');
        return response()->json(['success' => true, 'message' => 'Account unlocked successfully.']);
    }

    public function disableLogin($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->update(['disabled_at' => now()]);
        $user->logAudit('Login Disabled', 'Admin disabled login for this account.');
        return response()->json(['success' => true, 'message' => 'Login disabled for this user.']);
    }

    public function enableLogin($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->update(['disabled_at' => null]);
        $user->logAudit('Login Enabled', 'Admin enabled login for this account.');
        return response()->json(['success' => true, 'message' => 'Login enabled for this user.']);
    }

    public function forcePasswordReset($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $newPassword = \Illuminate\Support\Str::random(10);
        $user->update([
            'password'             => \Illuminate\Support\Facades\Hash::make($newPassword),
            'force_password_reset' => true,
        ]);
        $user->logAudit('Password Reset', 'Admin forced a password reset. New temporary password generated.');

        // Notify user
        try {
            $service = new \App\Services\NotificationService();
            $service->sendDualNotification(
                $user,
                'Security Alert: Password Reset by Admin',
                "Your account password has been reset by an administrator.<br><br>Your new temporary password is: <b>{$newPassword}</b><br><br>Please login and change your password immediately."
            );
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Force password reset notification failed', ['error' => $e->getMessage()]);
        }

        return response()->json(['success' => true, 'message' => 'Password reset. New temp password sent to user.', 'temp_password' => $newPassword]);
    }

    public function forceLogout($id)
    {
        $user = \App\Models\User::findOrFail($id);
        // Invalidate all remember tokens (this logs them out of all devices)
        $user->update(['remember_token' => null]);
        $user->logAudit('Force Logout', 'Admin forced logout from all devices.');
        return response()->json(['success' => true, 'message' => 'User has been logged out from all devices.']);
    }

    public function updateSecuritySettings(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);

        try {
            $request->validate([
                'two_factor_enabled' => 'nullable|boolean',
                'two_factor_method'  => 'nullable|in:sms,email,authenticator',
                'ip_whitelist'       => 'nullable|string',
                'otp_login_enabled'  => 'nullable|boolean',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => implode(' ', $e->validator->errors()->all()),
            ], 422);
        }

        $user->update([
            'two_factor_enabled' => $request->boolean('two_factor_enabled'),
            'two_factor_method'  => $request->two_factor_method ?? 'email',
            'ip_whitelist'       => $request->ip_whitelist,
            'otp_login_enabled'  => $request->boolean('otp_login_enabled'),
        ]);

        $user->logAudit('Security Settings Updated', 'Admin updated security settings.');
        return response()->json(['success' => true, 'message' => 'Security settings updated.']);
    }

    public function destroyUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->logAudit('Account Deletion', 'Admin deleted the user account.');
        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'action'   => 'required|string',
            'reason'   => 'required|string|min:5',
        ]);

        $users = \App\Models\User::whereIn('id', $request->user_ids)->get();

        foreach ($users as $user) {
            $user->logAudit('Bulk Action', 'Admin performed bulk action: ' . $request->action, ['reason' => $request->reason]);
            if ($request->action === 'activate') $user->update(['status' => 'active']);
            if ($request->action === 'deactivate') $user->update(['status' => 'inactive']);
        }

        return back()->with('success', 'Bulk operation completed.');
    }

    public function exportGdpr($id)
    {
        $user = \App\Models\User::with(['auditLogs', 'profileHistory'])->findOrFail($id);
        $user->logAudit('GDPR Export', 'Admin exported full user data package.');

        return response()->json([
            'identity'    => $user->only(['name', 'email', 'phone', 'customer_id', 'risk_score']),
            'audit_trail' => $user->auditLogs,
            'history'     => $user->profileHistory,
        ]);
    }

    public function erasureGdpr($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->logAudit('GDPR Erasure', 'Admin initiated Right to be Forgotten erasure.');
        $user->delete();

        return back()->with('success', 'User data erasure initiated.');
    }

    /**
     * Save Payment Gateway Settings to system_settings.
     */
    /**
     * Save Manual Payment Gateway Settings.
     */
    public function saveManualPayment(Request $request)
    {
        $keys = [
            'manual_payment_is_enabled'       => $request->has('manual_payment_is_enabled') ? 'true' : 'false',
            'manual_payment_upi_id'           => $request->input('manual_payment_upi_id', ''),
            'manual_payment_qr_name'          => $request->input('manual_payment_qr_name', 'Bharat Banking'),
            'manual_payment_min_amount'       => $request->input('manual_payment_min_amount', '100'),
            'manual_payment_max_amount'       => $request->input('manual_payment_max_amount', '100000'),
            'manual_payment_high_value_threshold' => $request->input('manual_payment_high_value_threshold', '50000'),
            'manual_payment_instructions'     => $request->input('manual_payment_instructions', 'Scan & Pay, then upload UTR.'),
        ];

        foreach ($keys as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'manual_payment', 'type' => 'string',
                 'label' => ucwords(str_replace(['manual_payment_', '_'], ['', ' '], $key))]
            );
        }

        \Illuminate\Support\Facades\Artisan::call('config:clear');

        return redirect()->route('admin.api-center')->with('success', 'Manual Payment configuration saved successfully! 📝');
    }

    public function saveBharatPay(Request $request)
    {
        $primaryGateway = $request->input('primary_payment_gateway', 'bharatpay');
        
        $keys = [
            'primary_payment_gateway'   => $primaryGateway,
            
            // BharatPay Config
            'bharatpay_base_url'        => $request->input('bharatpay_base_url', 'https://bharatpay.online'),
            'bharatpay_user_token'      => $request->input('bharatpay_user_token', ''),
            
            // Advance Bharat Pay Config
            'advance_bharat_pay_base_url'     => $request->input('advance_bharat_pay_base_url', 'https://bharatpay.online'),
            'advance_bharat_pay_user_token'   => $request->input('advance_bharat_pay_user_token', ''),
            
            // Manual Payment Config
            'manual_payment_upi_id'           => $request->input('manual_payment_upi_id', ''),
            'manual_payment_qr_name'          => $request->input('manual_payment_qr_name', 'Bharat Banking'),
        ];

        foreach ($keys as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'payment_gateway', 'type' => 'string',
                 'label' => ucwords(str_replace(['bharatpay_', 'advance_bharat_pay_', '_'], ['BharatPay ', 'Advance Bharat Pay ', ' '], $key))]
            );
        }

        // Also update .env cache values so existing controllers pick them up immediately
        \Illuminate\Support\Facades\Artisan::call('config:clear');

        return redirect()->route('admin.api-center')->with('success', 'Payment Gateway configuration saved successfully. Active: ' . ucfirst($primaryGateway) . ' ✅');
    }

    /**
     * Test active Payment Gateway connection.
     */
    /**
     * Save SMTP configurations to system_settings.
     */
    public function saveSmtp(Request $request)
    {
        $keys = [
            'mail_host'         => $request->input('mail_host', ''),
            'mail_port'         => $request->input('mail_port', '587'),
            'mail_username'     => $request->input('mail_username', ''),
            'mail_password'     => $request->input('mail_password', ''),
            'mail_encryption'   => $request->input('mail_encryption', 'tls'),
            'mail_from_address' => $request->input('mail_from_address', ''),
            'mail_from_name'    => $request->input('mail_from_name', config('app.name')),
        ];

        foreach ($keys as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'smtp', 'type' => 'string',
                 'label' => ucwords(str_replace('_', ' ', $key))]
            );
        }

        // Clear cache so settings are picked up immediately
        \Illuminate\Support\Facades\Artisan::call('config:clear');

        return redirect()->route('admin.api-center')->with('success', 'SMTP configuration saved successfully! 📧');
    }

    /**
     * Test WhatsApp connection.
     */
    public function testWhatsApp(Request $request)
    {
        try {
            $service = new \App\Services\NotificationService();
            // We use a dummy number or the user's phone for testing
            $success = $service->sendWhatsApp($request->phone ?? '910000000000', 'Test message from Bharat Banking API Center.');
            
            if ($success) {
                return response()->json(['success' => true, 'message' => 'WhatsApp test message sent!']);
            }
            return response()->json(['success' => false, 'message' => 'WhatsApp API returned an error.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Test SMS connection.
     */
    public function testSms(Request $request)
    {
        try {
            $service = new \App\Services\NotificationService();
            $success = $service->sendSms($request->phone ?? '910000000000', 'Test SMS from Bharat Banking API Center.');
            
            if ($success) {
                return response()->json(['success' => true, 'message' => 'SMS test message sent!']);
            }
            return response()->json(['success' => false, 'message' => 'SMS API returned an error.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Test SMTP connection.
     */
    public function testSmtp(Request $request)
    {
        try {
            // Apply temp config for testing
            Config::set('mail.mailers.smtp.host', $request->mail_host);
            Config::set('mail.mailers.smtp.port', $request->mail_port);
            Config::set('mail.mailers.smtp.username', $request->mail_username);
            Config::set('mail.mailers.smtp.password', $request->mail_password);
            Config::set('mail.mailers.smtp.encryption', $request->mail_encryption);
            Config::set('mail.from.address', $request->mail_from_address);
            Config::set('mail.from.name', $request->mail_from_name);

            // Purge mailer to ensure fresh transport is created with new config
            Mail::purge('smtp');

            Mail::raw('This is a test email from Bharat Banking API Center.', function ($message) use ($request) {
                $message->to($request->mail_from_address)
                        ->subject('SMTP Connection Test');
            });

            return response()->json(['success' => true, 'message' => 'Test email sent successfully to ' . $request->mail_from_address]);
        } catch (\Exception $e) {
            Log::error('SMTP Test Failed', ['error' => $e->getMessage()]);
            
            $msg = $e->getMessage();
            if (str_contains($msg, '553')) {
                $msg .= " (Hint: Some SMTP providers require the 'From' address to match the Username exactly.)";
            }
            
            return response()->json(['success' => false, 'message' => 'SMTP Error: ' . $msg]);
        }
    }

    public function testBharatPay(Request $request)
    {
        $gatewayPrefix = $request->input('test_gateway', 'bharatpay');
        
        $token     = $request->input('user_token', SystemSetting::get("{$gatewayPrefix}_user_token", ''));
        $baseUrl   = $request->input('base_url', SystemSetting::get("{$gatewayPrefix}_base_url", 'https://bharatpay.online'));
        $createUrl = rtrim($baseUrl, '/') . '/api/create-order';

        if (empty($token)) {
            return response()->json(['success' => false, 'message' => 'User Token is empty. Please save your token first.']);
        }

        try {
            // Ping the gateway with a minimal test order (₹1)
            $response = Http::timeout(10)->asForm()->post($createUrl, [
                'user_token'         => $token,
                'order_id'           => 'TEST_' . time(),
                'amount'             => 1,
                'redirect_url'       => route('register.payment.callback'),
                'customer_mobile'    => '9999999999',
                'customer_name'      => 'Test Connection',
                'customer_email'     => 'test@bharatbanking.in',
            ]);

            $data = $response->json();
            Log::info(ucfirst($gatewayPrefix) . ' test connection', ['response' => $data, 'status' => $response->status()]);

            // Both gateways return status:true when credentials are valid
            if (isset($data['status']) && $data['status'] === true) {
                return response()->json(['success' => true, 'message' => ucfirst($gatewayPrefix) . ' credentials verified — connection successful!']);
            }

            // Authentication failure
            if ($response->unauthorized() || $response->forbidden() || (isset($data['status']) && $data['status'] === false)) {
                $err = $data['message'] ?? 'Invalid payload or token.';
                return response()->json(['success' => false, 'message' => 'API Error: ' . $err]);
            }

            $msg = $data['message'] ?? ($data['error'] ?? 'Received response from Gateway.');
            return response()->json(['success' => true, 'message' => 'Connected to ' . ucfirst($gatewayPrefix) . ' API. (' . $msg . ')']);

        } catch (\Exception $e) {
            Log::error('Gateway test connection failed', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Could not reach Gateway: ' . $e->getMessage()]);
        }
    }

    public function nsdlReports(Request $request)
    {
        $query = \App\Models\NsdlAccount::with('user')->latest();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('request_id', 'LIKE', '%' . $search . '%')
                  ->orWhere('account_number', 'LIKE', '%' . $search . '%')
                  ->orWhere('first_name', 'LIKE', '%' . $search . '%')
                  ->orWhere('last_name', 'LIKE', '%' . $search . '%')
                  ->orWhere('phone', 'LIKE', '%' . $search . '%')
                  ->orWhere('pancard', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('user', function($qu) use ($search) {
                      $qu->where('name', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        $reports = $query->paginate(50);
        return view('admin.nsdl.reports', compact('reports'));
    }

    public function testNsdl(Request $request)
    {
        $service = new \App\Services\NsdlService();
        $result = $service->testConnection(
            $request->credentials['client_id'] ?? null,
            $request->credentials['client_secret'] ?? null,
            $request->credentials['base_url'] ?? null,
            $request->credentials['merchant_code'] ?? null
        );

        return response()->json($result);
    }

    // ========== HOME PAGE INQUIRIES ==========

    public function inquiries(Request $request)
    {
        $query = \App\Models\HomeInquiry::latest();

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        if ($request->has('search') && $request->search) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'LIKE', "%$s%")
                  ->orWhere('email', 'LIKE', "%$s%")
                  ->orWhere('subject', 'LIKE', "%$s%");
            });
        }

        $inquiries = $query->paginate(20);
        $newCount  = \App\Models\HomeInquiry::where('status', 'new')->count();

        return view('admin.inquiries', compact('inquiries', 'newCount'));
    }

    public function inquiryShow($id)
    {
        $inquiry = \App\Models\HomeInquiry::findOrFail($id);

        // Mark as read if new
        if ($inquiry->status === 'new') {
            $inquiry->update(['status' => 'read']);
        }

        return view('admin.inquiry_show', compact('inquiry'));
    }

    public function inquiryReply(Request $request, $id)
    {
        $request->validate(['reply' => 'required|string|max:3000']);
        $inquiry = \App\Models\HomeInquiry::findOrFail($id);

        $inquiry->update([
            'admin_reply' => $request->reply,
            'replied_at'  => now(),
            'status'      => 'replied',
        ]);

        // Try to send reply via email
        try {
            $notif = new \App\Services\NotificationService();
            $appName = SystemSetting::get('gen_app_name', 'Bharat Banking');
            $emailHtml = view('emails.inquiry_reply', [
                'name'    => $inquiry->name,
                'subject' => $inquiry->subject,
                'reply'   => $request->reply,
                'appName' => $appName,
            ])->render();
            $notif->sendDualNotification($inquiry, 'Re: ' . $inquiry->subject . ' - ' . $appName, $emailHtml);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Inquiry reply email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Reply sent successfully to ' . $inquiry->email);
    }

    public function inquiryStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:new,read,replied,closed']);
        $inquiry = \App\Models\HomeInquiry::findOrFail($id);
        $inquiry->update(['status' => $request->status]);

        return back()->with('success', 'Inquiry status updated.');
    }
}
