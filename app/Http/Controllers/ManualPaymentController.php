<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ManualPayment;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ManualPaymentController extends Controller
{
    /**
     * Initiate a manual payment session (starts 15-min timer).
     */
    public function initiate(Request $request)
    {
        $request->validate(['amount' => 'required|numeric|min:1']);
        
        $orderId = 'MAN' . strtoupper(Str::random(10));
        $expiresAt = now()->addMinutes(15);

        $manualPayment = ManualPayment::create([
            'user_id' => Auth::id(),
            'order_id' => $orderId,
            'requested_amount' => $request->amount,
            'amount' => $request->amount, // Default to requested
            'status' => 'pending',
            'expires_at' => $expiresAt,
            'ip_address' => $request->ip(),
            'device_info' => $request->header('User-Agent'),
        ]);

        return response()->json([
            'success' => true,
            'order_id' => $orderId,
            'expires_at' => $expiresAt->toIso8601String(),
            'amount' => $request->amount
        ]);
    }

    /**
     * Check status of a manual payment.
     */
    public function status($orderId)
    {
        $payment = ManualPayment::where('order_id', $orderId)
            ->where('user_id', Auth::id())
            ->first();

        if (!$payment) {
            return response()->json(['success' => false, 'message' => 'Request not found.'], 404);
        }

        // Check for expiry
        if ($payment->status === 'pending' && $payment->expires_at && now()->greaterThan($payment->expires_at) && empty($payment->utr)) {
            $payment->update(['status' => 'expired']);
        }

        return response()->json([
            'success' => true,
            'status' => $payment->status,
            'remark' => $payment->admin_remark,
            'is_submitted' => !empty($payment->utr)
        ]);
    }

    /**
     * Submit proof for an initiated manual payment.
     */
    public function submit(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string|exists:manual_payments,order_id',
            'utr' => 'required|string|min:10',
            'payment_date' => 'required|date',
            'screenshot' => 'required|image|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        $payment = ManualPayment::where('order_id', $request->order_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($payment->status === 'expired') {
            return response()->json(['success' => false, 'message' => 'This QR session has expired.'], 422);
        }

        // Duplicate UTR check (global)
        if (ManualPayment::where('utr', $request->utr)->where('id', '!=', $payment->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'This Transaction ID (UTR) has already been submitted.'], 422);
        }

        $screenshot = $request->file('screenshot');
        if (!$screenshot || !$screenshot->isValid()) {
            return response()->json(['success' => false, 'message' => 'Invalid file upload.'], 422);
        }
        
        $hash = md5_file($screenshot->getRealPath());
        if (ManualPayment::where('screenshot_hash', $hash)->where('id', '!=', $payment->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'This screenshot has already been used.'], 422);
        }

        // Save screenshot
        $path = $screenshot->store('manual_payments', 'public');

        $payment->update([
            'utr' => $request->utr,
            'payment_date' => $request->payment_date,
            'screenshot' => $path,
            'screenshot_hash' => $hash,
            'status' => 'under_review', // Change from pending to under_review once submitted
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment proof submitted. Admin will verify shortly.',
            'status' => 'under_review'
        ]);
    }
}
