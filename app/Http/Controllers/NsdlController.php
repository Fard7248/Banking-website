<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\NsdlService;
use App\Models\NsdlAgent;
use App\Models\NsdlAccount;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NsdlController extends Controller
{
    protected $nsdlService;

    public function __construct(NsdlService $nsdlService)
    {
        $this->nsdlService = $nsdlService;
    }

    /**
     * Show NSDL Service Hub (Landing).
     */
    public function index()
    {
        $user = Auth::user();
        $agent = NsdlAgent::where('user_id', $user->id)->first();

        // If not onboarded, redirect to onboarding form
        if (!$agent || $agent->status !== 'APPROVED') {
            return view('services.nsdl.index', compact('agent'));
        }

        // If onboarded, show customer creation portal
        $accounts = NsdlAccount::where('user_id', $user->id)->latest()->get();
        return view('services.nsdl.dashboard', compact('agent', 'accounts'));
    }

    /**
     * Show Onboarding Form.
     */
    public function showOnboarding()
    {
        $user = Auth::user();
        $agent = NsdlAgent::where('user_id', $user->id)->first();
        
        if ($agent && $agent->status === 'APPROVED') {
            return redirect()->route('nsdl.index');
        }

        return view('services.nsdl.onboarding', compact('user', 'agent'));
    }

    /**
     * Handle BC Agent Onboarding.
     */
    public function onboardAgent(Request $request)
    {
        $user = Auth::user();
        
        // Check if already onboarded to prevent multiple calls
        $existing = NsdlAgent::where('user_id', $user->id)->first();
        if ($existing && $existing->bc_agentid) {
            return back()->with('error', 'You are already registered as a BC Agent.');
        }

        $request->validate([
            'shop_name' => 'required|string',
            'name'      => 'required|string',
            'email'     => 'required|email',
            'mobile'    => 'required|string|size:10',
            'dob'       => 'required|date',
            'address'   => 'required|string',
            'state'     => 'required|string',
            'city'      => 'required|string',
            'pincode'   => 'required|string|size:6',
            'pancard'   => 'required|string|size:10',
        ]);

        $data = $request->only([
            'shop_name', 'name', 'email', 'mobile', 'dob', 'address', 'state', 'city', 'pincode', 'pancard'
        ]);

        $response = $this->nsdlService->onboardAgent($data);

        if (isset($response['status']) && $response['status'] === 'success') {
            NsdlAgent::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'bc_agentid' => $response['data']['bc_agentid'],
                    'request_id' => $response['data']['request_id'],
                    'status'     => 'APPROVED', // Assuming direct approval for now if success
                    'shop_name'  => $data['shop_name'],
                    'pancard'    => $data['pancard'],
                    'details'    => $data
                ]
            );

            return redirect()->route('nsdl.index')->with('success', 'BC Agent Onboarding Success! You can now create accounts.');
        }

        return back()->withInput()->with('error', $response['message'] ?? $response['error'] ?? 'Onboarding failed. Please check your details.');
    }

    /**
     * Show Account Creation Form.
     */
    public function showCreateAccount()
    {
        $user = Auth::user();
        $agent = NsdlAgent::where('user_id', $user->id)->first();

        if (!$agent || $agent->status !== 'APPROVED') {
            return redirect()->route('nsdl.onboarding')->with('error', 'Please complete BC Agent onboarding first.');
        }

        return view('services.nsdl.create', compact('agent'));
    }

    /**
     * Handle Customer Account Opening Initiation.
     */
    public function initiateCreateAccount(Request $request)
    {
        $user = Auth::user();
        $agent = NsdlAgent::where('user_id', $user->id)->where('status', 'APPROVED')->firstOrFail();

        $request->validate([
            'account_type' => 'required|in:1,2',
            'first_name'   => 'required|string',
            'last_name'    => 'required|string',
            'email'        => 'required|email',
            'phone'        => 'required|string|size:10',
            'pancard'      => 'required|string|size:10',
            'pincode'      => 'required|string|size:6',
        ]);

        $data = [
            'account_type'  => $request->account_type,
            'agent_pancard' => $agent->pancard,
            'bcagent_id'    => $agent->bc_agentid,
            'first_name'    => $request->first_name,
            'middle_name'   => $request->middle_name ?? '',
            'last_name'     => $request->last_name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'pancard'       => $request->pancard,
            'pincode'       => $request->pincode,
            'return_url'    => route('nsdl.callback'),
        ];

        $response = $this->nsdlService->createAccount($data);

        if (isset($response['status']) && $response['status'] === 'success') {
            // Save to database
            NsdlAccount::create([
                'user_id'      => $user->id,
                'request_id'   => $response['data']['request_id'],
                'account_type' => $request->account_type == '1' ? 'Savings' : 'Current',
                'first_name'   => $request->first_name,
                'last_name'    => $request->last_name,
                'phone'        => $request->phone,
                'pancard'      => $request->pancard,
                'status'       => 'SUBMITTED',
                'meta'         => $response['data']
            ]);

            return redirect($response['data']['redirect_url'] ?? route('nsdl.index'))
                ->with('success', 'Account opening request submitted! Please complete the KYC on the next screen.');
        }

        return back()->withInput()->with('error', $response['message'] ?? $response['error'] ?? 'Account creation initiation failed.');
    }

    /**
     * Handle API Callback.
     */
    public function callback(Request $request)
    {
        // Many APIs redirect back with a requestId or status
        Log::info('NSDL Callback Received', $request->all());
        return redirect()->route('nsdl.index')->with('info', 'Received update from NSDL. Verifying status...');
    }

    /**
     * Check/Update status of a request.
     */
    public function verifyStatus($requestId)
    {
        $account = NsdlAccount::where('request_id', $requestId)->firstOrFail();
        
        $response = $this->nsdlService->getAccountStatus($requestId);

        if (isset($response['status']) && $response['status'] === 'success') {
            $data = $response['data'];
            $account->update([
                'account_number' => $data['account_number'] ?? $account->account_number,
                'ifsc_code'      => $data['ifsc_code']      ?? $account->ifsc_code,
                'status'         => strtoupper($data['account_status']) ?? $account->status,
                'rejection_reason' => $data['rejection_reason'] ?? null,
            ]);

            return back()->with('success', 'Status updated successfully: ' . $account->status);
        }

        return back()->with('error', $response['message'] ?? 'Could not fetch status update.');
    }
}
