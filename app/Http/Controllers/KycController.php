<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KycDetail;

class KycController extends Controller
{
    public function status()
    {
        $kyc = KycDetail::where('user_id', auth()->id())->first();
        return view('kyc.status', compact('kyc'));
    }
}
