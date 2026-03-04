<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SystemSetting;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Services\NotificationService;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Initiate Wallet Top-up via Advanced Payment Structure.
     */
    public function initiateTopup(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10',
            'method' => 'string|nullable',
            'vpa'    => 'string|nullable',
        ]);

        $user = Auth::user();
        $amount = $request->amount;
        $method = $request->input('method', 'intent');
        $vpa = $request->input('vpa');

        // Initial Transaction Record (Pending)
        $orderId = ($method === 'qr' ? 'QR' : 'TXN') . time() . rand(100, 999);
        
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id]);
        
        $txn = Transaction::create([
            'txid' => $orderId,
            'user_id' => $user->id,
            'amount' => $amount,
            'before_balance' => $wallet->balance,
            'after_balance' => $wallet->balance, // Update on success
            'type' => 'credit',
            'service_type' => 'TOPUP',
            'status' => 'pending',
            'description' => "Online Recharge via ".strtoupper($method),
        ]);

        session(['pending_topup_order_id' => $orderId, 'pending_topup_amount' => $amount]);

        // Route to appropriate Service Method
        try {
            $redirectUrl = route('wallet.topup.callback'); 
            
            if ($method === 'qr') {
                $result = $this->paymentService->generateDynamicQR($user, $amount, $redirectUrl, $orderId);
            } elseif ($method === 'collect') {
                $result = $this->paymentService->initiateUpiCollect($user, $amount, $vpa, $redirectUrl, $orderId);
            } else {
                $result = $this->paymentService->initiateUpiIntent($user, $amount, "Wallet Recharge", $redirectUrl, $orderId);
            }

            if ($result['success'] ?? false) {
                return response()->json(array_merge(['success' => true], $result));
            }

            $txn->update(['status' => 'failed']);
            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Gateway Connectivity Issue'
            ], 422);

        } catch (\Exception $e) {
            Log::error('Wallet Topup initiation failed', ['error' => $e->getMessage()]);
            $txn->update(['status' => 'error']);
            return response()->json(['success' => false, 'message' => 'Internal Payment Engine Error.'], 500);
        }
    }

    /**
     * Callback from BharatPay.
     */
    public function topupCallback(Request $request)
    {
        $orderId = $request->order_id ?? session('pending_topup_order_id');
        $user = Auth::user();

        if (!$orderId) {
            return redirect()->route($user ? $user->role . '.dashboard' : 'login')->with('error', 'Payment session expired or missing order ID.');
        }

        // If user not authenticated (session lost), find user from transaction
        $txn = Transaction::where('txid', $orderId)->first();
        if (!$user && $txn) {
            $user = $txn->user;
            Auth::login($user);
        }

        if (!$user || !$txn) {
            return redirect()->route('login')->with('error', 'Invalid payment session.');
        }

        $amount = $txn->amount;

        // Verify with the active Gateway
        try {
            $statusResult = $this->paymentService->checkStatus($orderId);
            Log::info("Wallet Topup Verification", ['order_id' => $orderId, 'result' => $statusResult]);

            if ($statusResult['success']) {
                $status = strtoupper($statusResult['status']);
                if (in_array($status, ['COMPLETED', 'SUCCESS'])) {
                    return $this->processSuccessTopup($user, $amount, $orderId, $txn);
                }
                
                if ($status === 'PENDING') {
                    return redirect()->route($user->role . '.dashboard')->with('info', 'Your payment is still being processed. It will be added automatically once confirmed.');
                }
            }

            return redirect()->route($user->role . '.dashboard')->with('error', 'Payment verification failed: ' . ($statusResult['status'] ?? 'UNKNOWN'));
        } catch (\Exception $e) {
            Log::error('Wallet topup callback failed', ['error' => $e->getMessage(), 'order_id' => $orderId]);
            return redirect()->route($user->role . '.dashboard')->with('error', 'Error verifying payment.');
        }
    }

    /**
     * Process logic for successful topup.
     */
    private function processSuccessTopup($user, $amount, $orderId, $txn = null)
    {
        // Duplication prevention
        if ($txn && $txn->status === 'success') {
            return redirect()->route($user->role . '.dashboard')->with([
                'success' => 'Wallet already updated.',
                'show_success_overlay' => true
            ]);
        }

        $wallet = Wallet::firstOrCreate(['user_id' => $user->id]);
        $before_balance = $wallet->balance;
        $wallet->increment('balance', $amount);
        $after_balance = $wallet->fresh()->balance;

        if ($txn) {
            $txn->update([
                'status' => 'success',
                'before_balance' => $before_balance,
                'after_balance' => $after_balance,
            ]);
        } else {
            // Fallback for missing transaction record
            $txn = Transaction::create([
                'txid' => $orderId,
                'user_id' => $user->id,
                'amount' => $amount,
                'before_balance' => $before_balance,
                'after_balance' => $after_balance,
                'type' => 'credit',
                'service_type' => 'TOPUP',
                'status' => 'success',
                'description' => 'Wallet Topup Processed',
            ]);
        }

        // Send Dual Notification
        try {
            $service = new NotificationService();
            $emailContent = view('emails.wallet_credited', [
                'name' => $user->name,
                'amount' => $amount,
                'txid' => $orderId,
                'description' => 'Wallet Recharge Successful',
                'new_balance' => $after_balance
            ])->render();
            $service->sendDualNotification($user, 'Wallet Topup Success - Bharat Banking', $emailContent);
        } catch (\Exception $e) {
            Log::error('Topup notification failed', ['error' => $e->getMessage()]);
        }

        // Clear session
        session()->forget(['pending_topup_order_id', 'pending_topup_amount']);

        return redirect()->route($user->role . '.dashboard')->with([
            'success' => '₹' . $amount . ' added to your wallet.',
            'show_success_overlay' => true
        ]);
    }
}
