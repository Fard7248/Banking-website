<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ManualPayment;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Services\NotificationService;
use App\Mail\RegistrationSuccessMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminManualPaymentController extends Controller
{
    /**
     * List all manual payments.
     */
    public function index(Request $request)
    {
        $query = ManualPayment::with('user')->latest();

        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('utr', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('user', function($qu) use ($search) {
                      $qu->where('name', 'LIKE', '%' . $search . '%')
                        ->orWhere('email', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        $payments = $query->paginate(20);
        return view('admin.finance.manual_payments', compact('payments'));
    }

    /**
     * Show detailed view of a manual payment.
     */
    public function show($id)
    {
        $payment = ManualPayment::with('user')->findOrFail($id);
        return response()->json($payment);
    }

    /**
     * Approve manual payment and credit wallet.
     */
    public function approve(Request $request, $id)
    {
        $payment = ManualPayment::findOrFail($id);
        
        if ($payment->status !== 'pending' && $payment->status !== 'under_review') {
            return back()->with('error', 'Only pending or under review payments can be approved.');
        }

        DB::transaction(function() use ($payment, $request) {
            $user = $payment->user;
            $wallet = Wallet::firstOrCreate(
                ['user_id' => $payment->user_id],
                ['balance' => 0]
            );
            $before_balance = $wallet->balance ?? 0;
            
            // If user is pending activation, this is a registration fee
            if ($user && $user->status === 'pending_activation') {
                $plainPassword = Str::random(8); // Generate fresh password
                
                $user->update([
                    'status' => 'active',
                    'registration_paid' => true,
                    'password' => \Illuminate\Support\Facades\Hash::make($plainPassword),
                ]);
                $serviceType = 'ID_CHARGE';
                $description = 'Manual Registration Approved - UTR: ' . $payment->utr;

                // Send Welcome/Registration Success Notifications
                try {
                    $service = new NotificationService();
                    $emailHtml = view('emails.registration_success', [
                        'name'     => $user->name,
                        'email'    => $user->email,
                        'password' => $plainPassword
                    ])->render();

                    $mediaUrl = url('assets/images/notifications/registration_success.png');
                    $service->sendDualNotification($user, 'Welcome to Bharat Banking - Account Activated', $emailHtml, true, $mediaUrl);
                } catch (\Exception $e) {
                    Log::error('Registration activation notification failed', ['error' => $e->getMessage()]);
                }

            } else {
                $wallet->increment('balance', $payment->amount);
                $serviceType = 'MANUAL_TOPUP';
                $description = 'Manual Topup Approved - UTR: ' . $payment->utr;

                // Notify User of Topup Credit
                try {
                    $service = new NotificationService();
                    $emailContent = view('emails.wallet_credited', [
                        'name' => $payment->user->name,
                        'amount' => $payment->amount,
                        'txid' => $payment->utr,
                        'description' => 'Manual Payment Approved',
                        'new_balance' => $wallet->fresh()->balance
                    ])->render();
                    
                    $service->sendDualNotification($payment->user, 'Payment Approved - Wallet Credited', $emailContent);
                } catch (\Exception $e) {
                    Log::error('Manual payment approval email failed', ['error' => $e->getMessage()]);
                }
            }
            
            Transaction::create([
                'txid' => $payment->utr,
                'user_id' => $payment->user_id,
                'amount' => $payment->amount,
                'before_balance' => $before_balance,
                'after_balance' => $wallet->fresh()->balance ?? 0,
                'type' => 'credit',
                'service_type' => $serviceType,
                'status' => 'success',
                'description' => $description,
            ]);

            $payment->update([
                'status' => 'verified',
                'admin_remark' => $request->remark ?? 'Payment verified and credited.',
            ]);
        });

        return back()->with('success', 'Payment approved and wallet credited.');
    }

    /**
     * Reject manual payment.
     */
    public function reject(Request $request, $id)
    {
        $request->validate(['remark' => 'required|string']);
        $payment = ManualPayment::findOrFail($id);
        
        $payment->update([
            'status' => 'rejected',
            'admin_remark' => $request->remark,
        ]);

        return back()->with('success', 'Payment rejected.');
    }
}
