<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AepsController extends Controller
{
    public function index()
    {
        $service = Service::where('slug', 'aeps')->first();
        
        if (!$service || !$service->is_enabled) {
            return redirect()->back()->with('error', 'AEPS Service is currently unavailable.');
        }

        return view('services.aeps', compact('service'));
    }

    public function process(Request $request)
    {
        // Mocking AEPS Transaction Logic
        $request->validate([
            'bank' => 'required',
            'aadhaar' => 'required|digits:12',
            'mobile' => 'required|digits:10',
            'amount' => 'required|numeric|min:10',
            'type' => 'required|in:withdraw,balance,mini_statement'
        ]);

        // In a real scenario, this would call an AEPS API (e.g., Payworld, Roundpay, etc.)
        // For demonstration, we'll create a success transaction
        
        $txid = 'AEPS' . strtoupper(Str::random(10));
        
        $transaction = Transaction::create([
            'txid' => $txid,
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'before_balance' => auth()->user()->wallet->balance,
            'after_balance' => auth()->user()->wallet->balance + $request->amount, // Simulation for withdrawal (credit to wallet)
            'type' => 'credit',
            'service_type' => 'aeps',
            'status' => 'success',
            'description' => strtoupper($request->type) . ' through Aadhaar: ' . substr($request->aadhaar, -4)
        ]);

        // Update user wallet
        auth()->user()->wallet->increment('balance', $request->amount);

        // Distribute Commissions Backend
        try {
            $commService = new \App\Services\CommissionService();
            $commService->distribute($transaction);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Commission distribution failed', ['error' => $e->getMessage()]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Transaction Successful: ₹' . $request->amount,
            'txid' => $txid
        ]);
    }
}
