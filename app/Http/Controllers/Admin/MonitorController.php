<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaction;
use App\Models\CommissionLedger;
use App\Models\Wallet;
use App\Models\RetailerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MonitorController extends Controller
{
    /**
     * Admin Summary Cards
     */
    public function dashboard()
    {
        $stats = [
            'total_distributors' => User::where('role', 'distributor')->count(),
            'total_retailers' => User::where('role', 'retailer')->count(),
            'active_retailers' => User::where('role', 'retailer')->where('status', 'active')->count(),
            'pending_requests' => RetailerRequest::where('status', 'pending')->count(),
            'company_revenue' => Transaction::where('service_type', '!=', 'COMMISSION')->where('status', 'success')->sum('amount') * 0.01,
            'total_commission_paid' => CommissionLedger::sum('amount'),
            'total_wallet_balance' => Wallet::sum('balance'),
        ];

        // Earning History (Bar Chart) - Last 12 Months
        $earnings = Transaction::where('status', 'success')
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->selectRaw('MONTHNAME(created_at) as month, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('month')
            ->orderByRaw('MIN(created_at)')
            ->get();

        // Sale Distribution (Donut Chart)
        $saleStats = [
            'total_sale' => Transaction::where('status', 'success')->whereMonth('created_at', now()->month)->sum('amount'),
            'current_week' => Transaction::where('status', 'success')->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->sum('amount'),
            'last_week' => Transaction::where('status', 'success')->whereBetween('created_at', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()])->sum('amount'),
            'this_month' => Transaction::where('status', 'success')->whereMonth('created_at', now()->month)->sum('amount'),
        ];

        // Working Activity (Area Chart) - Current Week
        $activity = Transaction::where('status', 'success')
            ->where('created_at', '>=', now()->startOfWeek())
            ->selectRaw('DAYNAME(created_at) as day, SUM(amount) as total')
            ->groupBy('day')
            ->orderByRaw('MIN(created_at)')
            ->get();

        $distributors = User::where('role', 'distributor')
            ->with(['retailers', 'wallet'])
            ->get()
            ->map(function($dist) {
                $retailerIds = $dist->retailers->pluck('id');
                return [
                    'id' => $dist->id,
                    'name' => $dist->name,
                    'total_retailers' => $dist->retailers->count(),
                    'active_retailers' => $dist->retailers->where('status', 'active')->count(),
                    'total_transactions' => Transaction::whereIn('user_id', $retailerIds)->count(),
                    'commission_earned' => CommissionLedger::where('user_id', $dist->id)->sum('amount'),
                    'wallet_balance' => $dist->wallet->balance ?? 0,
                    'status' => $dist->status,
                    'created_at' => $dist->created_at
                ];
            });

        return view('admin.dashboard', compact('stats', 'distributors', 'earnings', 'saleStats', 'activity'));
    }

    /**
     * Distributor Detail View
     */
    public function distributorShow($id)
    {
        $distributor = User::with(['retailers', 'wallet', 'kyc'])->findOrFail($id);
        $retailerIds = $distributor->retailers->pluck('id');

        $stats = [
            'retailer_stats' => [
                'total' => $distributor->retailers->count(),
                'active' => $distributor->retailers->where('status', 'active')->count(),
                'inactive' => $distributor->retailers->where('status', 'inactive')->count(),
                'pending' => 0, // Placeholder
            ],
            'financial_stats' => [
                'total_commission' => CommissionLedger::where('user_id', $distributor->id)->sum('amount'),
                'month_commission' => CommissionLedger::where('user_id', $distributor->id)->whereMonth('created_at', now()->month)->sum('amount'),
                'wallet_credit' => Transaction::where('user_id', $distributor->id)->where('type', 'credit')->sum('amount'),
                'wallet_debit' => Transaction::where('user_id', $distributor->id)->where('type', 'debit')->sum('amount'),
            ],
            'performance' => [
                'today_amount' => Transaction::whereIn('user_id', $retailerIds)->whereDate('created_at', now()->toDateString())->sum('amount'),
                'monthly_turnover' => Transaction::whereIn('user_id', $retailerIds)->whereMonth('created_at', now()->month)->sum('amount'),
            ]
        ];

        return view('admin.monitor.distributor_show', compact('distributor', 'stats'));
    }

    /**
     * Commission Monitoring
     */
    public function commissionSummary()
    {
        $summary = User::where('role', 'distributor')
            ->withCount('retailers as retailer_count')
            ->get()
            ->map(function($dist) {
                $retailerIds = $dist->retailers->pluck('id');
                return [
                    'distributor' => $dist->name,
                    'retailer_count' => $dist->retailer_count,
                    'total_business' => Transaction::whereIn('user_id', $retailerIds)->sum('amount'),
                    'dist_commission' => CommissionLedger::where('user_id', $dist->id)->sum('amount'),
                    'company_margin' => Transaction::whereIn('user_id', $retailerIds)->sum('amount') * 0.005 // Mock
                ];
            });

        $ledgers = CommissionLedger::with(['user', 'transaction'])->latest()->paginate(50);

        return view('admin.monitor.commissions', compact('summary', 'ledgers'));
    }

    public function commissionSettings()
    {
        $slabs = \App\Models\CommissionSlab::all();
        return view('admin.monitor.settings.commissions', compact('slabs'));
    }

    public function updateCommissionSlab(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:commission_slabs,id',
            'retailer_comm' => 'required|numeric',
            'distributor_comm' => 'required|numeric',
        ]);

        $slab = \App\Models\CommissionSlab::find($request->id);
        $slab->update([
            'retailer_comm' => $request->retailer_comm,
            'distributor_comm' => $request->distributor_comm,
        ]);

        return back()->with('success', 'Commission slab updated.');
    }

    public function controlOptions()
    {
        $settings = [
            'min_wallet' => \App\Models\SystemSetting::get('min_wallet_required', '100'),
            'retailer_charge' => \App\Models\SystemSetting::get('retailer_creation_charge', '0'),
            'auto_approval' => \App\Models\SystemSetting::get('auto_approval_enabled', 'false'),
            'auto_comm' => \App\Models\SystemSetting::get('auto_commission_calculation', 'true'),
        ];
        return view('admin.monitor.settings.controls', compact('settings'));
    }

    public function updateControlOptions(Request $request)
    {
        \App\Models\SystemSetting::updateOrCreate(['key' => 'min_wallet_required'], ['value' => $request->min_wallet]);
        \App\Models\SystemSetting::updateOrCreate(['key' => 'retailer_creation_charge'], ['value' => $request->retailer_charge]);
        \App\Models\SystemSetting::updateOrCreate(['key' => 'auto_approval_enabled'], ['value' => $request->has('auto_approval') ? 'true' : 'false']);
        \App\Models\SystemSetting::updateOrCreate(['key' => 'auto_commission_calculation'], ['value' => $request->has('auto_comm') ? 'true' : 'false']);

        return back()->with('success', 'Control options updated.');
    }
}
