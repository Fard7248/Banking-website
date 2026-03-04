<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class PaymentManagementController extends Controller
{
    /**
     * Display Payment Dashboard for Admin
     */
    public function index()
    {
        $transactions = Transaction::latest()->paginate(20);
        return view('admin.payments.index', compact('transactions'));
    }

    /**
     * Configure Payment Gateways
     */
    public function gateways()
    {
        return view('admin.payments.gateways');
    }

    /**
     * Handle Refund Requests
     */
    public function processRefund(Request $request, $txnId)
    {
        $txn = Transaction::findOrFail($txnId);
        // Refund logic here (call PaymentService)
        return back()->with('success', 'Refund initiated successfully');
    }
}
