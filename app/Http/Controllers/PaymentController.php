<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use App\Models\Transaction;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Show Checkout Page
     */
    public function showCheckout(Request $request)
    {
        $amount = $request->input('amount', 0);
        return view('payments.checkout', compact('amount'));
    }

    /**
     * Process UPI Intent Initiation
     */
    public function payViaIntent(Request $request)
    {
        $amount = $request->input('amount');
        $user = auth()->user();
        $redirectUrl = route('wallet.topup.callback');

        $orderId = 'TXN' . time() . rand(100, 999);
        $result = $this->paymentService->initiateUpiIntent($user, $amount, "Wallet Recharge", $redirectUrl, $orderId);

        if ($result['success']) {
            return response()->json($result);
        }

        return response()->json(['success' => false, 'message' => $result['message'] ?? 'Failed'], 422);
    }

    /**
     * Check Transaction Status (Polling)
     */
    public function checkStatus($orderId)
    {
        $result = $this->paymentService->checkStatus($orderId);

        if (($result['success'] ?? false) && ($result['status'] ?? '') === 'SUCCESS') {
            $txn = Transaction::where('txid', $orderId)->first();
            if ($txn && $txn->status === 'pending') {
                $this->processSuccessfulPayment($txn);
            }
        }

        return response()->json($result);
    }

    /**
     * Webhook Endpoint for Gateway Notifications
     */
    public function handleWebhook(Request $request)
    {
        $payload = $request->all();
        Log::info("Payment Webhook Received", $payload);

        // 1. Verify Signature (if needed by gateway)
        
        // 2. Extract Details
        $orderId = $payload['order_id'] ?? null;
        $status = strtoupper($payload['status'] ?? '');

        if ($orderId && ($status === 'SUCCESS' || $status === 'COMPLETED')) {
            // Find transaction and update
            $txn = Transaction::where('txid', $orderId)->first();
            if ($txn && $txn->status === 'pending') {
                $this->processSuccessfulPayment($txn);
            }
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Process successful payment: Update balance and send dual notification.
     */
    private function processSuccessfulPayment($txn)
    {
        $user = $txn->user;
        $wallet = $user->wallet;
        
        if ($wallet) {
            $before_balance = $wallet->balance;
            $wallet->increment('balance', $txn->amount);
            $after_balance = $wallet->fresh()->balance;

            $txn->update([
                'status' => 'success',
                'before_balance' => $before_balance,
                'after_balance' => $after_balance,
            ]);

            $newBalance = $after_balance;

            // Send Dual Notification
            try {
                $service = new \App\Services\NotificationService();
                $emailContent = view('emails.wallet_credited', [
                    'name'        => $user->name,
                    'amount'      => $txn->amount,
                    'txid'        => $txn->txid,
                    'description' => 'Wallet Recharge Successful',
                    'new_balance' => $newBalance
                ])->render();
                
                $service->sendDualNotification($user, 'Wallet Topup Success - Bharat Banking', $emailContent);
                Log::info("Dual notification sent for successful payment", ['user' => $user->id, 'txid' => $txn->txid]);
            } catch (\Exception $e) {
                Log::error("Failed to send payment success notification", ['error' => $e->getMessage()]);
            }
        }
    }
}
