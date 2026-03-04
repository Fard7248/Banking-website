<?php

namespace App\Services;

use App\Models\SystemSetting;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentService
{
    protected $gateway;
    protected $token;
    protected $createUrl;
    protected $statusUrl;

    public function __construct()
    {
        $this->gateway = SystemSetting::get('primary_payment_gateway', 'advance_bharat_pay');
        
        // Load dynamically based on gateway name
        $this->token = SystemSetting::get("{$this->gateway}_user_token");
        $baseUrl = SystemSetting::get("{$this->gateway}_base_url", 'https://bharatpay.online');

        // Overwrite with .env IF the gateway matches the .env prefix (bharatpay)
        if ($this->gateway === 'bharatpay') {
            if (env('BHARATPAY_USER_TOKEN')) $this->token = env('BHARATPAY_USER_TOKEN');
            if (env('BHARATPAY_CREATE_ORDER_URL')) $this->createUrl = env('BHARATPAY_CREATE_ORDER_URL');
            if (env('BHARATPAY_CHECK_STATUS_URL')) $this->statusUrl = env('BHARATPAY_CHECK_STATUS_URL');
        }

        // Finalize URLs if not already set from .env
        if (empty($this->createUrl)) {
            $this->createUrl = rtrim($baseUrl, '/') . '/api/create-order';
        }
        if (empty($this->statusUrl)) {
            $this->statusUrl = rtrim($baseUrl, '/') . '/api/check-order-status';
        }

        Log::info("PaymentService Initialized", [
            'active_gateway' => $this->gateway,
            'target_url' => $this->createUrl,
            'token_preview' => substr($this->token, 0, 5) . '...'
        ]);
    }
    
    // Helper to get create URL
    private function getCreateUrl() { return $this->createUrl; }
    private function getStatusUrl() { return $this->statusUrl; }

    /**
     * Initiate UPI Intent (Google Pay, PhonePe, etc.)
     */
    public function initiateUpiIntent($user, $amount, $remark = 'Payment', $redirectUrl = null, $orderId = null)
    {
        $orderId = $orderId ?? ('BB' . time() . rand(100, 999));
        
        Log::info("Initiating UPI Intent via BharatPay", [
            'user' => $user->id,
            'amount' => $amount,
            'order_id' => $orderId
        ]);

        try {
            $payload = [
                'user_token'      => $this->token,
                'amount'          => $amount,
                'order_id'        => $orderId,
                'customer_mobile' => $user->phone,
                'customer_email'  => $user->email,
                'remark1'         => $remark,
                'method'          => 'intent',
            ];

            if ($redirectUrl) {
                $payload['redirect_url'] = $redirectUrl;
                $payload['callback_url'] = $redirectUrl;
            }

            $response = Http::asForm()->post($this->createUrl, $payload);
            $data = $response->json();

            if ($response->successful() && ($data['status'] ?? false)) {
                return [
                    'success'  => true,
                    'order_id' => $orderId,
                    'intent_url' => $data['result']['payment_url'] ?? null,
                    'gateway'  => $this->gateway
                ];
            }

            return ['success' => false, 'message' => $data['message'] ?? 'Gateway Error'];

        } catch (\Exception $e) {
            Log::error("UPI Intent failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Connect error'];
        }
    }

    /**
     * Generate Dynamic QR for transaction
     */
    public function generateDynamicQR($user, $amount, $redirectUrl = null, $orderId = null)
    {
        $orderId = $orderId ?? ('QR' . time() . rand(100, 999));

        try {
            $payload = [
                'user_token'      => $this->token,
                'amount'          => $amount,
                'order_id'        => $orderId,
                'method'          => 'qr', 
            ];

            if ($redirectUrl) {
                $payload['redirect_url'] = $redirectUrl;
                $payload['callback_url'] = $redirectUrl;
            }

            $response = Http::asForm()->post($this->createUrl, $payload);
            $data = $response->json();

            if ($response->successful() && ($data['status'] ?? false)) {
                return [
                    'success'  => true,
                    'order_id' => $orderId,
                    'qr_data'  => $data['result']['payment_url'] ?? null,
                ];
            }

            return ['success' => false, 'message' => 'QR generation failed'];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Initiate UPI Collect (VPA based)
     */
    public function initiateUpiCollect($user, $amount, $vpa, $redirectUrl = null, $orderId = null)
    {
        $orderId = $orderId ?? ('COL' . time() . rand(100, 999));

        try {
            $payload = [
                'user_token'      => $this->token,
                'amount'          => $amount,
                'order_id'        => $orderId,
                'customer_mobile' => $user->phone,
                'customer_email'  => $user->email,
                'vpa'             => $vpa,
                'remark1'         => 'Wallet Topup',
                'method'          => 'collect',
            ];

            if ($redirectUrl) {
                $payload['redirect_url'] = $redirectUrl;
                $payload['callback_url'] = $redirectUrl;
            }

            Log::info("UPI Collect Request to {$this->createUrl}", $payload);

            $response = Http::asForm()->post($this->createUrl, $payload);

            $data = $response->json();
            Log::info("UPI Collect Response", ['status' => $response->status(), 'body' => $data]);

            if ($response->successful() && ($data['status'] ?? false)) {
                return [
                    'success'     => true,
                    'order_id'    => $orderId,
                    'is_collect'  => true,
                    'message'     => 'Payment request sent to your UPI app. Please approve it.'
                ];
            }
            return ['success' => false, 'message' => $data['message'] ?? 'Collect request failed. Check VPA.'];
        } catch (\Exception $e) {
            Log::error("UPI Collect Exception: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Check Transaction Status manually
     */
    public function checkStatus($orderId)
    {
        try {
            $response = Http::asForm()->post($this->statusUrl, [
                'user_token' => $this->token,
                'order_id'   => $orderId,
            ]);

            $data = $response->json();
            Log::info("BharatPay Status Response ($orderId)", ['data' => $data, 'status' => $response->status()]);

            // Be lenient: status can be boolean true, string "true", 1, or success strings
            $rawStatus = strtoupper($data['status'] ?? '');
            $isTruthy = ($data['status'] === true || $data['status'] === 'true' || $data['status'] == 1 || in_array($rawStatus, ['COMPLETED', 'SUCCESS']));

            if ($response->successful() && $isTruthy) {
                return [
                    'success' => true,
                    'status'  => strtoupper($data['result']['txnStatus'] ?? $data['txnStatus'] ?? 'PENDING'),
                    'raw'     => $data
                ];
            }
            return [
                'success' => false, 
                'message' => 'Status check failed', 
                'status' => strtoupper($data['result']['txnStatus'] ?? $data['txnStatus'] ?? 'FAILED')
            ];
        } catch (\Exception $e) {
            Log::error("Status check exception: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage(), 'status' => 'ERROR'];
        }
    }

    /**
     * Smart Retry Logic: If gateway A fails, try gateway B
     */
    public function smartPay($user, $amount)
    {
        // Placeholder for smart routing logic
        // Currently routes to primary gateway
        return $this->initiateUpiIntent($user, $amount, "Smart Pay Transaction");
    }
}
