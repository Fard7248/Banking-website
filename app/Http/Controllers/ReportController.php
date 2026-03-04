<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function transactions(Request $request)
    {
        $activeTab = $request->get('tab', 'ledger');
        $user = auth()->user();

        // 1. Transaction Ledger Query
        $txQuery = Transaction::query();
        if ($user->role !== 'admin') {
            $txQuery->where('user_id', $user->id);
        }

        // Apply filters to Transactions
        if ($request->filled('from_date')) $txQuery->whereDate('created_at', '>=', $request->from_date);
        if ($request->filled('to_date'))   $txQuery->whereDate('created_at', '<=', $request->to_date);
        if ($request->filled('service'))   $txQuery->where('service_type', $request->service);
        if ($request->filled('status'))    $txQuery->where('status', $request->status);
        if ($request->filled('txid'))      $txQuery->where('txid', 'LIKE', '%' . $request->txid . '%');

        $transactions = $txQuery->with('user')->latest()->paginate(20, ['*'], 'tx_page');

        // 2. Manual Requests Query
        $manualQuery = \App\Models\ManualPayment::query();
        if ($user->role !== 'admin') {
            $manualQuery->where('user_id', $user->id);
        }

        // Apply similar filters to Manual Requests
        if ($request->filled('from_date')) $manualQuery->whereDate('created_at', '>=', $request->from_date);
        if ($request->filled('to_date'))   $manualQuery->whereDate('created_at', '<=', $request->to_date);
        if ($request->filled('status'))    $manualQuery->where('status', $request->status);
        if ($request->filled('txid'))      $manualQuery->where('utr', 'LIKE', '%' . $request->txid . '%');

        $manualRequests = $manualQuery->with('user')->latest()->paginate(20, ['*'], 'manual_page');
        
        $filters = $request->only(['from_date', 'to_date', 'service', 'status', 'txid', 'tab']);
        
        return view('reports.transactions', compact('transactions', 'manualRequests', 'filters', 'activeTab'));
    }
}
