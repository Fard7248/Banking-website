<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ManualPayment;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RegistrationStatusController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function showForm()
    {
        return view('auth.login', ['showStatusForm' => true]);
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'identifier' => 'required', // Email or Phone
            'captcha' => 'required'
        ]);

        // Validate Captcha (Assuming a simple session-based captcha exists)
        if ($request->captcha !== session('captcha_code')) {
            return response()->json(['success' => false, 'message' => 'Invalid Captcha Code.'], 422);
        }

        $identifier = $request->identifier;
        $user = User::where('email', $identifier)->orWhere('phone', $identifier)->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No account found with this Email/Mobile.'], 404);
        }

        // Generate OTP
        $otp = rand(100000, 999999);
        $cacheKey = 'status_otp_' . $identifier;
        Cache::put($cacheKey, $otp, now()->addMinutes(10));

        // Determine channel
        $message = "Your Bharat Banking Registration Status Verification OTP is: $otp. Do not share this with anyone.";
        
        $success = false;
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $success = $this->notificationService->sendEmail($identifier, 'Registration Status Verification OTP', $message, false);
        } else {
            // Assume phone
            $success = $this->notificationService->sendWhatsApp($identifier, $message);
        }

        if ($success) {
            return response()->json(['success' => true, 'message' => 'OTP has been sent to your registered ' . (filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'Email' : 'Mobile') . '.']);
        }

        return response()->json(['success' => false, 'message' => 'Failed to send OTP. Please try again later.'], 500);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'identifier' => 'required',
            'otp' => 'required|numeric'
        ]);

        $identifier = $request->identifier;
        $cacheKey = 'status_otp_' . $identifier;
        $cachedOtp = Cache::get($cacheKey);

        if (!$cachedOtp || $cachedOtp != $request->otp) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired OTP.'], 422);
        }

        // OTP Verified, get user status
        $user = User::where('email', $identifier)->orWhere('phone', $identifier)->first();
        Cache::forget($cacheKey);

        $statusData = $this->mapUserStatus($user);

        return response()->json([
            'success' => true,
            'status_data' => $statusData
        ]);
    }

    private function mapUserStatus($user)
    {
        // 1. Check Security Overrides (Locked or Disabled Login) first, regardless of 'active' status
        if ($user->locked_at) {
            return [
                'type' => 'danger',
                'title' => 'Account Locked 🔒',
                'description' => 'Your account has been locked for security reasons. Please contact support.',
                'action_label' => 'Contact Us',
                'action_link' => route('home') . '#help'
            ];
        }

        if ($user->disabled_at) {
            return [
                'type' => 'danger',
                'title' => 'Login Disabled 🚫',
                'description' => 'Login access for your account has been disabled by the administrator.',
                'action_label' => 'Contact Us',
                'action_link' => route('home') . '#help'
            ];
        }

        // 2. Check explicitly negative main statuses
        if (in_array($user->status, ['suspended', 'blocked', 'blacklist'])) {
            return [
                'type' => 'danger',
                'title' => 'Account ' . ucfirst(str_replace('_', ' ', $user->status)) . ' 🔒',
                'description' => 'Your account has been ' . str_replace('_', ' ', $user->status) . '. Please contact admin for more details.',
                'action_label' => 'Contact Us',
                'action_link' => route('home') . '#help'
            ];
        }

        if ($user->status === 'dormant') {
            return [
                'type' => 'warning',
                'title' => 'Account Dormant 💤',
                'description' => 'Your account has been marked as dormant due to inactivity.',
                'action_label' => 'Contact Us',
                'action_link' => route('home') . '#help'
            ];
        }

        // 3. Check for Pending Automations or Manual Payments
        if ($user->status !== 'active') {
            $latestPayment = ManualPayment::where('user_id', $user->id)->latest()->first();

            if ($latestPayment && $latestPayment->status === 'rejected') {
                return [
                    'type' => 'danger',
                    'title' => 'Registration Rejected ❌',
                    'description' => $latestPayment->admin_remark ?? 'Your registration was rejected due to incorrect details or missing payment.',
                    'action_label' => 'Re-Apply Now',
                    'action_link' => route('register')
                ];
            }

            if ($latestPayment && $latestPayment->status === 'under_review') {
                return [
                    'type' => 'warning',
                    'title' => 'Account Under Review 🟡',
                    'description' => 'Your application is currently under review. Please check again after some time',
                    'action_label' => 'Please wait.',
                    'action_link' => '#'
                ];
            }

            if ($user->status === 'pending_activation' && $user->registration_paid) {
                return [
                    'type' => 'warning',
                    'title' => 'Account Under Review 🟡',
                    'description' => 'Your application is currently under review. Please check again after some time',
                    'action_label' => 'Please wait.',
                    'action_link' => '#'
                ];
            }

            if ($user->status === 'pending_activation' && !$user->registration_paid) {
                return [
                    'type' => 'pending',
                    'title' => 'Pending Verification ⏳',
                    'description' => 'Your registration is incomplete. Please complete the activation payment to proceed.',
                    'action_label' => 'Complete Registration',
                    'action_link' => route('register.payment.manual.show')
                ];
            }
        }

        // 4. Default to Active if everything is normal
        if ($user->status === 'active') {
            return [
                'type' => 'success',
                'title' => 'Registration Successful! ✅',
                'description' => 'Your account is active. You can now log in to access all services.',
                'action_label' => 'Login Now',
                'action_link' => route('login')
            ];
        }

        // Fallback for unspecified 'status' values
        return [
            'type' => 'warning',
            'title' => 'Status Unknown 🟡',
            'description' => 'Your account status is currently: ' . str_replace('_', ' ', $user->status) . '. Please wait or contact support.',
            'action_label' => 'Contact Us',
            'action_link' => route('home') . '#help'
        ];
    }
}
