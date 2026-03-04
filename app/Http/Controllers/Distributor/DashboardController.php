<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $retailerIds = $user->retailers()->pluck('id');

        // Stats
        $retailerCount = $user->retailers()->count();
        $walletBalance = $user->wallet->balance ?? 0;
        
        // Total Turnover of all retailers under this distributor
        $totalTurnover = \App\Models\Transaction::whereIn('user_id', $retailerIds)
            ->where('status', 'success')
            ->sum('amount');

        // Channel Performance (Last 6 Months)
        $months = [];
        $volumes = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $months[] = $month->format('M');
            
            $volume = \App\Models\Transaction::whereIn('user_id', $retailerIds)
                ->where('status', 'success')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('amount');
            
            $volumes[] = (float)$volume;
        }

        $services = Service::where('is_enabled', true)->get()->groupBy('category');
        $commissionSlabs = \App\Models\CommissionSlab::where('status', true)->get()->groupBy('service_name');

        return view('distributor.dashboard', compact(
            'services', 
            'retailerCount', 
            'walletBalance', 
            'totalTurnover',
            'months',
            'volumes',
            'commissionSlabs'
        ));
    }
}
