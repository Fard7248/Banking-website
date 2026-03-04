<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\SystemSetting;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Mail\RegistrationSuccessMail;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Mail;

class RegistrationPaymentController extends Controller
{
    /**
     * Initiate BharatPay payment for registration.
     * Called via AJAX — ALWAYS returns JSON.
     */
    public function initiatePayment(Request $request)
    {
        // Wrap everything in try/catch so we ALWAYS return JSON
        try {
            // Validate all registration fields
            $validator = Validator::make($request->all(), [
                'name'           => 'required|string|max:255',
                'email'          => 'required|email|max:255|unique:users,email',
                'phone'          => 'required|string|max:15|unique:users,phone',
                'password'       => 'required|min:8|confirmed',
                'role_type'      => 'required|in:retailer,distributor',
                'aadhaar_number' => 'required|digits:12',
                'pan_number'     => ['required', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
                'state'          => 'required|string|max:100',
                'city'           => 'required|string|max:100',
                'pincode'        => 'required|digits:6',
            ]);

            if ($validator->fails()) {
                Log::warning('Registration payment validation failed', $validator->errors()->toArray());
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                    'errors'  => $validator->errors()->toArray(),
                ], 422);
            }

            // Get the correct charge from admin settings
            $roleType  = $request->role_type;
            $chargeKey = $roleType === 'distributor' ? 'reg_distributor_charge' : 'reg_retailer_charge';
            $amount    = (int) SystemSetting::get($chargeKey, $roleType === 'distributor' ? 1000 : 500);

            // Store registration data in session (create user AFTER payment succeeds)
            $orderId = 'BB' . time() . rand(100, 999);

            $request->session()->put('reg_pending', [
                'name'           => $request->name,
                'email'          => $request->email,
                'phone'          => $request->phone,
                'password'       => bcrypt($request->password),
                'plain_password' => $request->password, // Stored for success screen/mail
                'role'           => $roleType,
                'aadhaar_number' => $request->aadhaar_number,
                'pan_number'     => strtoupper($request->pan_number),
                'state'          => $request->state,
                'city'           => $request->city,
                'pincode'        => $request->pincode,
                'amount'         => $amount,
            ]);
            $request->session()->put('reg_order_id', $orderId);

            // Get active gateway settings
            $primaryGateway = SystemSetting::get('primary_payment_gateway', 'bharatpay');

            // Handle Manual Payment Gateway
            if ($primaryGateway === 'manual_payment') {
                return response()->json([
                    'success'     => true,
                    'is_manual'   => true,
                    'payment_url' => route('register.payment.manual.show'),
                    'order_id'    => $orderId,
                    'amount'      => $amount,
                ]);
            }

            $userToken      = SystemSetting::get("{$primaryGateway}_user_token", '');
            $baseUrl        = SystemSetting::get("{$primaryGateway}_base_url", 'https://bharatpay.online');
            
            $createUrl   = rtrim($baseUrl, '/') . '/api/create-order';
            $redirectUrl = route('register.payment.callback');

            if (empty($userToken)) {
                Log::error("{$primaryGateway} user token is not configured");
                return response()->json([
                    'success' => false,
                    'message' => 'Payment gateway is not configured. Please contact admin.',
                ], 500);
            }

            Log::info('BharatPay create order request', [
                'order_id' => $orderId,
                'amount'   => $amount,
                'role'     => $roleType,
                'url'      => $createUrl,
            ]);

            // Call BharatPay API
            $response = Http::timeout(20)->asForm()->post($createUrl, [
                'customer_mobile' => $request->phone,
                'user_token'      => $userToken,
                'amount'          => $amount,
                'order_id'        => $orderId,
                'redirect_url'    => $redirectUrl,
                'remark1'         => 'ID Activation - ' . ucfirst($roleType),
                'remark2'         => 'Bharat Banking Registration',
            ]);

            $data = $response->json();

            Log::info('BharatPay create order response', [
                'order_id'   => $orderId,
                'http_status'=> $response->status(),
                'response'   => $data,
            ]);

            if (isset($data['status']) && $data['status'] === true && isset($data['result']['payment_url'])) {
                return response()->json([
                    'success'     => true,
                    'payment_url' => $data['result']['payment_url'],
                    'order_id'    => $orderId,
                    'amount'      => $amount,
                ]);
            }

            // API returned error
            $apiMessage = $data['message'] ?? ($data['error'] ?? 'Payment gateway error. Please try again.');
            Log::error('BharatPay create order failed', ['response' => $data, 'order_id' => $orderId]);

            return response()->json([
                'success' => false,
                'message' => $apiMessage,
            ], 422);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('BharatPay connection timeout', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Payment gateway is unreachable. Please try again in a moment.',
            ], 503);
        } catch (\Exception $e) {
            Log::error('BharatPay unexpected exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred. Please try again.',
            ], 500);
        }
    }

    /**
     * BharatPay redirects back here after payment.
     * Checks order status, then activates user account.
     */
    public function paymentCallback(Request $request)
    {
        $orderId = $request->session()->get('reg_order_id');
        $regData = $request->session()->get('reg_pending');

        if (!$orderId || !$regData) {
            return redirect()->route('login')
                ->withErrors(['error' => 'Session expired. Please register again.'])
                ->with('action', 'register');
        }

        // Check order status with the active gateway
        try {
            $paymentService = new \App\Services\PaymentService();
            $statusResult = $paymentService->checkStatus($orderId);
            
            Log::info('Registration payment status check', [
                'order_id' => $orderId,
                'result'   => $statusResult,
            ]);

            if ($statusResult['success']) {
                $status = strtoupper($statusResult['status']);
                if (in_array($status, ['COMPLETED', 'SUCCESS'])) {
                    return $this->activateUser($regData, $orderId);
                }
            }

            // Fallback: trust URL parameters if gateway is slow or returned error but redirect has success
            if ($request->has('status') && in_array(strtolower($request->status), ['success', 'completed'])) {
                return $this->activateUser($regData, $orderId);
            }

            // Payment failed or pending
            $request->session()->forget(['reg_pending', 'reg_order_id']);
            return redirect()->route('login')
                ->with('action', 'register')
                ->withErrors(['payment' => 'Payment was not completed. Status: ' . ($statusResult['status'] ?? 'FAILED') . '. Please try registering again.']);

        } catch (\Exception $e) {
            Log::error('Registration status check exception', ['error' => $e->getMessage(), 'order_id' => $orderId]);
            return redirect()->route('login')
                ->with('action', 'register')
                ->withErrors(['payment' => 'Could not verify payment status. If payment was deducted, contact support with Order ID: ' . $orderId]);
        }
    }

    /**
     * Create user account and log them in after successful payment.
     */
    private function activateUser(array $regData, string $orderId)
    {
        // Check if user already created (duplicate callback protection)
        $existing = User::where('email', $regData['email'])->first();
        if ($existing) {
            $existing->update([
                'registration_paid'     => true,
                'registration_order_id' => $orderId,
                'status'                => 'active',
            ]);
            Auth::login($existing);
        } else {
            $user = User::create([
                'name'                  => $regData['name'],
                'email'                 => $regData['email'],
                'phone'                 => $regData['phone'],
                'password'              => $regData['password'],
                'role'                  => $regData['role'],
                'aadhaar_number'        => $regData['aadhaar_number'],
                'pan_number'            => $regData['pan_number'],
                'state'                 => $regData['state'],
                'city'                  => $regData['city'],
                'pincode'               => $regData['pincode'],
                'status'                => 'active',
                'registration_paid'     => true,
                'registration_order_id' => $orderId,
                'customer_id'           => 'BB-' . strtoupper(substr(uniqid(), -8)),
            ]);
            Auth::login($user);
        }

        $activeUser = $existing ?: ($user ?? null);

        // --- Wallet & Transaction Logging ---
        if ($activeUser) {
            $charge = ($regData['role'] === 'distributor') 
                      ? SystemSetting::get('reg_distributor_charge', 1000) 
                      : SystemSetting::get('reg_retailer_charge', 500);

            // 1. Ensure Wallet exists
            Wallet::firstOrCreate(
                ['user_id' => $activeUser->id],
                ['balance' => 0]
            );

            // 2. Log the ID Charge Transaction
            $txn = Transaction::create([
                'txid'           => $orderId,
                'user_id'        => $activeUser->id,
                'amount'         => $charge,
                'before_balance' => 0,
                'after_balance'  => 0,
                'type'           => 'credit', // Credit from system revenue perspective
                'service_type'   => 'ID_CHARGE',
                'status'         => 'success',
                'description'    => 'Success: Registration ID Charge (' . ucfirst($regData['role']) . ')',
            ]);

            // Send Wallet Credit Notification (Registration)
            try {
                $service = new NotificationService();
                $creditEmail = view('emails.wallet_credited', [
                    'name'        => $activeUser->name,
                    'amount'      => $charge,
                    'txid'        => $orderId,
                    'description' => 'Registration ID Activation Charge',
                    'new_balance' => 0
                ])->render();
                $service->sendDualNotification($activeUser, 'Wallet Update - Registration Charge', $creditEmail);
            } catch (\Exception $e) {
                Log::error('Registration wallet notification failed', ['error' => $e->getMessage()]);
            }
        }

        // Send Success Email & WhatsApp
        try {
            $service = new NotificationService();
            $emailContent = view('emails.registration_success', [
                'name' => $regData['name'],
                'email' => $regData['email'],
                'password' => $regData['plain_password'] ?? '********'
            ])->render();
            
            $mediaUrl = url('assets/images/notifications/registration_success.png');
            $service->sendDualNotification((object)$regData, 'Welcome to Bharat Banking - Registration Successful', $emailContent, true, $mediaUrl);
        } catch (\Exception $e) {
            Log::error('Failed to send registration success dual notification', ['error' => $e->getMessage()]);
        }

        // Store data for success screen before clearing session
        session([
            'success_user_id' => $regData['email'] ?? $regData['phone'],
            'success_password' => $regData['plain_password'] ?? '********',
            'success_name' => $regData['name']
        ]);

        session()->forget(['reg_pending', 'reg_order_id']);
        Log::info('User activated after payment', ['order_id' => $orderId, 'email' => $regData['email']]);

        return redirect()->route('register.success');
    }

    /**
     * BharatPay async webhook — server-to-server notification.
     * Used as fallback if callback redirect fails.
     */
    public function paymentWebhook(Request $request)
    {
        Log::info('BharatPay Webhook received', $request->all());

        $orderId   = $request->input('order_id');
        $txnStatus = strtoupper($request->input('status', ''));

        if (in_array($txnStatus, ['COMPLETED', 'SUCCESS']) && $orderId) {
            $user = User::where('registration_order_id', $orderId)
                        ->where('registration_paid', false)
                        ->first();

            if ($user) {
                $user->update([
                    'status'            => 'active',
                    'registration_paid' => true,
                ]);
                Log::info('User activated via webhook', ['user_id' => $user->id, 'order_id' => $orderId]);

                // Send Dual Notification
                try {
                    $service = new NotificationService();
                    $emailContent = view('emails.registration_success', [
                        'name' => $user->name,
                        'email' => $user->email,
                        'password' => '********' // Password not available in webhook
                    ])->render();
                    
                    $service->sendDualNotification($user, 'Welcome to Bharat Banking - Registration Successful', $emailContent);
                } catch (\Exception $e) {
                    Log::error('Registration webhook dual notification failed', ['error' => $e->getMessage()]);
                }
            }
        }

        return response()->json(['status' => 'received']);
    }

    /**
     * Initiate Manual Session for Registration (creates pending payment)
     */
    public function initiateManualSession(Request $request)
    {
        $regData = $request->session()->get('reg_pending');
        $orderId = $request->session()->get('reg_order_id');

        if (!$regData || !$orderId) {
            return response()->json(['success' => false, 'message' => 'Registration session expired']);
        }

        $payment = \App\Models\ManualPayment::where('order_id', $orderId)->first();
        
        if (!$payment) {
            $payment = \App\Models\ManualPayment::create([
                'user_id' => null, // No user yet, pending form submission
                'order_id' => $orderId,
                'requested_amount' => $regData['amount'],
                'amount' => $regData['amount'],
                'status' => 'pending',
                'expires_at' => now()->addMinutes(15),
            ]);
        } else if ($payment->expires_at && now()->greaterThan($payment->expires_at)) {
            // Refresh expired session
            $payment->update([
                'status' => 'pending',
                'expires_at' => now()->addMinutes(15)
            ]);
        }

        return response()->json([
            'success' => true,
            'order_id' => $orderId,
            'amount' => $payment->amount,
            'expires_at' => $payment->expires_at->toIso8601String()
        ]);
    }

    /**
     * Status polling for Registration Manual QR
     */
    public function manualPaymentStatus($orderId)
    {
        $payment = \App\Models\ManualPayment::where('order_id', $orderId)->first();
        if (!$payment) {
            return response()->json(['success' => false, 'message' => 'Session not found.']);
        }

        if ($payment->status === 'pending' && $payment->expires_at && now()->greaterThan($payment->expires_at)) {
            $payment->update(['status' => 'expired']);
        }

        return response()->json([
            'success' => true,
            'status' => $payment->status,
            'is_submitted' => !empty($payment->utr) || $payment->status === 'under_review',
            'admin_remark' => $payment->admin_remark
        ]);
    }

    /**
     * Show Manual Payment page for Registration.
     */
    public function manualPaymentShow(Request $request)
    {
        $regData = $request->session()->get('reg_pending');
        if (!$regData) return redirect()->route('login')->with('action', 'register');
        
        return view('auth.manual_registration_payment', compact('regData'));
    }

    /**
     * Submit Manual Payment for Registration.
     */
    public function manualPaymentSubmit(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
            'utr' => 'required|string',
            'screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $regData = $request->session()->get('reg_pending');
        if (!$regData) return response()->json(['success' => false, 'message' => 'Registration session expired.'], 422);

        $payment = \App\Models\ManualPayment::where('order_id', $request->order_id)->first();
        if (!$payment) {
            return response()->json(['success' => false, 'message' => 'Invalid payment session.'], 422);
        }

        if ($payment->status !== 'pending' && $payment->status !== 'expired') {
            return response()->json(['success' => false, 'message' => 'This payment request is already being processed.'], 422);
        }

        $screenshot = $request->file('screenshot');
        $hash = md5_file($screenshot->getRealPath());

        // Check global duplicates
        if (\App\Models\ManualPayment::where('screenshot_hash', $hash)->where('id', '!=', $payment->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'This screenshot has already been used.'], 422);
        }
        if (\App\Models\ManualPayment::where('utr', $request->utr)->where('id', '!=', $payment->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'This UTR has already been used.'], 422);
        }

        $path = $screenshot->store('manual_payments', 'public');

        // Check if user already got created (refresh protection)
        $user = User::where('registration_order_id', $request->order_id)->first();
        
        if (!$user) {
            $user = User::create([
                'name'                  => $regData['name'],
                'email'                 => $regData['email'],
                'phone'                 => $regData['phone'],
                'password'              => $regData['password'],
                'role'                  => $regData['role'],
                'aadhaar_number'        => $regData['aadhaar_number'],
                'pan_number'            => $regData['pan_number'],
                'state'                 => $regData['state'],
                'city'                  => $regData['city'],
                'pincode'               => $regData['pincode'],
                'status'                => 'pending_activation',
                'registration_paid'     => false,
                'registration_order_id' => $request->order_id,
                'customer_id'           => 'BB-' . strtoupper(substr(uniqid(), -8)),
            ]);
        }

        $payment->update([
            'user_id' => $user->id,
            'utr' => $request->utr,
            'payment_date' => date('Y-m-d'),
            'screenshot' => $path,
            'screenshot_hash' => $hash,
            'status' => 'under_review',
            'ip_address' => $request->ip(),
            'device_info' => $request->header('User-Agent'),
        ]);

        $request->session()->forget(['reg_pending', 'reg_order_id']);

        return response()->json([
            'success' => true, 
            'message' => 'Payment proof submitted! Your account will be activated after verification.',
            'redirect' => route('login')
        ]);
    }

    /**
     * Get current charges (AJAX endpoint for frontend).
     */
    public function getCharges(Request $request)
    {
        $roleType  = $request->input('role_type', 'retailer');
        $chargeKey = $roleType === 'distributor' ? 'reg_distributor_charge' : 'reg_retailer_charge';
        $amount    = (int) SystemSetting::get($chargeKey, $roleType === 'distributor' ? 1000 : 500);

        return response()->json([
            'role'   => $roleType,
            'amount' => $amount,
        ]);
    }
}
