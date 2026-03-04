<?php

namespace App\Services;

use App\Models\ApiSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NsdlService
{
    protected $clientId;
    protected $clientSecret;
    protected $merchantCode;
    protected $baseUrl;
    protected $isActive;

    public function __construct()
    {
        $setting = ApiSetting::where('type', 'nsdl_payment_bank')->first();

        if ($setting) {
            $this->clientId = $setting->credentials['client_id'] ?? '';
            $this->clientSecret = $setting->credentials['client_secret'] ?? '';
            $this->merchantCode = $setting->credentials['merchant_code'] ?? '';
            $this->baseUrl = $setting->credentials['base_url'] ?? 'https://imbx.in';
            $this->isActive = $setting->is_active;
            // Get BharatPay User Token for Header
            $this->userToken = \App\Models\SystemSetting::get('bharatpay_user_token') ?: env('BHARATPAY_USER_TOKEN', '');
        }
    }

    public function isServiceActive()
    {
        return $this->isActive;
    }

    protected function getHeaders()
    {
        return [
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . ($this->userToken ?? ''),
            'x-client-id' => $this->clientId,
            'x-client-secret' => $this->clientSecret,
            'x-merchant-code' => $this->merchantCode,
        ];
    }

    /**
     * Register a Business Correspondent (BC) agent.
     */
    public function onboardAgent(array $data)
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->asJson()
                ->post($this->baseUrl . '/api/nsdl', $data);

            Log::info('NSDL Agent Onboarding Trace', [
                'url' => $this->baseUrl . '/api/nsdl',
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('NSDL Agent Onboarding Error', ['message' => $e->getMessage()]);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * Start customer account opening flow.
     */
    public function createAccount(array $data)
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->asJson()
                ->post($this->baseUrl . '/api/nsdl', $data);

            Log::info('NSDL Create Account Trace', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('NSDL Create Account Error', ['message' => $e->getMessage()]);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * Check real-time status of an account opening request.
     */
    public function getAccountStatus($requestId)
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->get($this->baseUrl . '/api/nsdl/status/' . $requestId);

            Log::info('NSDL Account Status Response', ['response' => $response->json()]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('NSDL Account Status Error', ['message' => $e->getMessage()]);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * Test API connection with provided credentials.
     */
    public function testConnection($clientId = null, $clientSecret = null, $baseUrl = null, $merchantCode = null)
    {
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'x-client-id' => $clientId ?? $this->clientId,
            'x-client-secret' => $clientSecret ?? $this->clientSecret,
            'x-merchant-code' => $merchantCode ?? $this->merchantCode,
        ];
        $url = ($baseUrl ?? $this->baseUrl) . '/api/nsdl';

        try {
            $response = Http::withHeaders($headers)->get($url);
            $data = $response->json();

            // If we get a response that isn't a 401/403, our credentials are likely valid.
            if ($response->status() === 401 || $response->status() === 403) {
                return ['success' => false, 'message' => 'Authentication failed. Check your ID and Secret.'];
            }

            return ['success' => true, 'message' => 'Connection established with NSDL!'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Network error: ' . $e->getMessage()];
        }
    }
}
