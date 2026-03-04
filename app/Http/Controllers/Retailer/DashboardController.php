<?php

namespace App\Http\Controllers\Retailer;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $services = Service::where('is_enabled', true)->get()->groupBy('category');
        return view('retailer.dashboard', compact('services'));
    }
}
