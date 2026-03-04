<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MakerCheckerRequest;
use App\Services\MakerCheckerService;
use Illuminate\Http\Request;

class GovernanceController extends Controller
{
    /**
     * Display pending dual-approval requests.
     */
    public function pendingRequests()
    {
        $requests = MakerCheckerRequest::with('requestor')
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);
            
        return view('admin.governance.pending', compact('requests'));
    }

    /**
     * Approve a request.
     */
    public function approve(Request $request, $id)
    {
        try {
            MakerCheckerService::approve($id);
            return back()->with('success', 'Request approved and changes applied successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reject a request.
     */
    public function reject(Request $request, $id)
    {
        $request->validate(['reason' => 'required|string']);
        
        MakerCheckerService::reject($id, $request->reason);
        
        return back()->with('success', 'Request rejected.');
    }

    /**
     * View Audit Logs.
     */
    public function auditLogs()
    {
        $logs = \App\Models\UserAuditLog::with(['user', 'admin'])->latest()->paginate(50);
        return view('admin.governance.audit', compact('logs'));
    }
}
