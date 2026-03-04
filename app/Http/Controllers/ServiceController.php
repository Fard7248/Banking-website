<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Handle access to a specific banking service.
     */
    public function access($slug)
    {
        if ($slug === 'aeps') {
            return redirect()->route('service.aeps');
        }

        if ($slug === 'nsdl' || $slug === 'nsdl-payment-bank') {
            return redirect()->route('nsdl.index');
        }

        if ($slug === 'account-opening') {
            $nsdl_agent = \App\Models\NsdlAgent::where('user_id', auth()->id())->first();
            return view('services.account_opening', compact('nsdl_agent'));
        }

        $service = Service::where('slug', $slug)->firstOrFail();

        if (!$service->is_enabled) {
            return redirect()->back()->with('error', 'This service is currently disabled by administrator.');
        }

        // Check if a specific view exists for this service
        // For example: resources/views/services/aeps.blade.php
        $viewPath = 'services.' . str_replace('-', '_', $slug);
        
        if (view()->exists($viewPath)) {
            return view($viewPath, compact('service'));
        }

        // Placeholder for unimplemented services
        return view('services.coming_soon', compact('service'));
    }
}
