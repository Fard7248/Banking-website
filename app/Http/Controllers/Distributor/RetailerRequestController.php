<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\RetailerRequest;
use App\Models\SystemSetting;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RetailerRequestController extends Controller
{
    public function index()
    {
        $requests = RetailerRequest::where('distributor_id', Auth::id())->latest()->paginate(10);
        return view('distributor.retailer.index', compact('requests'));
    }

    public function create()
    {
        $onboardingFee = SystemSetting::get('retailer_onboarding_fee', 500);
        return view('distributor.retailer.create', compact('onboardingFee'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|digits:10|unique:users,phone',
            'pan_number' => 'required|string|max:10',
            'aadhaar_number' => 'required|digits:12',
            'shop_name' => 'required|string|max:255',
            'state' => 'required|string',
            'city' => 'required|string',
            'pincode' => 'required|digits:6',
            'address' => 'required|string',
        ]);

        $distributor = Auth::user();
        $onboardingFee = SystemSetting::get('retailer_onboarding_fee', 500);

        if ($distributor->wallet->balance < $onboardingFee) {
            return back()->with('error', 'Insufficient wallet balance. Please topup your wallet.')->withInput();
        }

        DB::beginTransaction();
        try {
            // Deduct from wallet
            $wallet = $distributor->wallet;
            $beforeBalance = $wallet->balance;
            $wallet->decrement('balance', $onboardingFee);
            $afterBalance = $wallet->fresh()->balance;

            // Create Transaction Record
            Transaction::create([
                'txid' => 'RET-' . strtoupper(Str::random(12)),
                'user_id' => $distributor->id,
                'amount' => $onboardingFee,
                'before_balance' => $beforeBalance,
                'after_balance' => $afterBalance,
                'type' => 'debit',
                'service_type' => 'RETAILER_ONBOARDING',
                'status' => 'success',
                'description' => "Retailer Onboarding Request for {$request->name}",
            ]);

            // Create Request
            RetailerRequest::create(array_merge($request->all(), [
                'distributor_id' => $distributor->id,
                'status' => 'pending',
                'amount_deducted' => $onboardingFee
            ]));

            DB::commit();
            return redirect()->route('distributor.retailer.create')->with('success', 'Your Retailer Create Request Submited Admin Approval Wait Admin Approval');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process request: ' . $e->getMessage())->withInput();
        }
    }
}
