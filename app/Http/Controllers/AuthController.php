<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Services\NotificationService;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        $retailerCharge    = \App\Models\SystemSetting::get('reg_retailer_charge', 500);
        $distributorCharge = \App\Models\SystemSetting::get('reg_distributor_charge', 1000);

        return view('auth.login', [
            'action'            => 'login',
            'retailerCharge'    => $retailerCharge,
            'distributorCharge' => $distributorCharge,
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required'], 
            'password' => ['required'],
        ]);

        // Custom Captcha Check
        if (!$request->captcha || strtoupper($request->captcha) !== session('captcha_code')) {
             return back()->withErrors(['captcha' => 'Invalid Captcha Code. Please try again.']);
        }

        $loginValue = trim($request->login);
        if (filter_var($loginValue, FILTER_VALIDATE_EMAIL)) {
            $loginField = 'email';
        } elseif (preg_match('/^BB-/i', $loginValue)) {
            $loginField = 'customer_id';
        } else {
            $loginField = 'phone';
        }
        $throttleKey = $loginValue . '|' . $request->ip();
        $maxAttempts = \App\Models\SystemSetting::get('auth_login_limit', 5);
        $lockoutTime = \App\Models\SystemSetting::get('auth_lock_duration', 30) * 60;

        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($throttleKey);
            return back()->withErrors(['login' => 'Too many login attempts. Please try again in ' . ceil($seconds / 60) . ' minutes.']);
        }

        if (Auth::attempt([$loginField => $loginValue, 'password' => $request->password], $request->remember)) {
            $user = Auth::user();
            
            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['login' => 'Your account is currently ' . $user->status]);
            }

            // Check if OTP Login is enabled
            if ($user->otp_login_enabled) {
                // Generate and send OTP
                $otp = rand(100000, 999999);
                $user->update([
                    'otp_code' => $otp,
                    'otp_expires_at' => now()->addMinutes(10)
                ]);

                // Send via Notification Service
                $service = new NotificationService();
                $message = "Your Bharat Banking Secure Login OTP is: $otp. Valid for 10 mins. Do not share this with anyone.";
                $service->sendDualNotification($user, "Secure Login OTP - Bharat Banking", "Your secret login code is: <b>$otp</b>. Do not share this with anyone.");
                
                // Keep user ID in session but logout to prevent dashboard access before OTP
                session(['otp_login_user_id' => $user->id]);
                Auth::logout();
                
                return redirect()->route('login.otp.verify')->with('status', 'Please enter the secure code sent to your device.');
            }

            \Illuminate\Support\Facades\RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            // Single Session Enforcement
            if (\App\Models\SystemSetting::get('auth_single_session', 'false') === 'true') {
                 Auth::logoutOtherDevices($request->password);
            }

            // Redirect based on role
            switch ($user->role) {
                case 'admin':
                    return redirect()->intended(route('admin.dashboard'));
                case 'distributor':
                    return redirect()->intended(route('distributor.dashboard'));
                case 'retailer':
                    return redirect()->intended(route('retailer.dashboard'));
                default:
                    Auth::logout();
                    return redirect('/');
            }
        }

        \Illuminate\Support\Facades\RateLimiter::hit($throttleKey, $lockoutTime);
        return back()->withErrors([
            'login' => 'The provided credentials do not match our records.',
        ])->onlyInput('login');
    }

    public function showRegistrationForm()
    {
        $retailerCharge    = \App\Models\SystemSetting::get('reg_retailer_charge', 500);
        $distributorCharge = \App\Models\SystemSetting::get('reg_distributor_charge', 1000);

        $states = [
            'Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh',
            'Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka',
            'Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram',
            'Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana',
            'Tripura','Uttar Pradesh','Uttarakhand','West Bengal',
            'Andaman and Nicobar Islands','Chandigarh','Dadra and Nagar Haveli and Daman and Diu',
            'Delhi','Jammu and Kashmir','Ladakh','Lakshadweep','Puducherry',
        ];

        return view('auth.login', [
            'action'            => 'register',   // ← tells JS to open register tab
            'retailerCharge'    => $retailerCharge,
            'distributorCharge' => $distributorCharge,
            'states'            => $states,
        ]);
    }

    /**
     * POST /register — redirect back to register form (AJAX flow via initiatePayment).
     */
    public function register(Request $request)
    {
        // The real registration is handled via AJAX at /register/initiate-payment.
        // A plain POST here means the user somehow bypassed the JS flow — send them back.
        return redirect()->route('register')->with('action', 'register');
    }


    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    public function generateCaptcha()
    {
        $code = strtoupper(substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 6));
        session(['captcha_code' => $code]);

        $im = imagecreatetruecolor(120, 40);
        $bg = imagecolorallocate($im, 240, 240, 240); // Light gray bg
        $fg = imagecolorallocate($im, 20, 30, 60); // Dark text
        imagefill($im, 0, 0, $bg);
        
        // Add some noise
        for ($i = 0; $i < 5; $i++) {
            imageline($im, rand(0, 120), rand(0, 40), rand(0, 120), rand(0, 40), $fg);
        }

        imagestring($im, 5, 30, 12, $code, $fg);
        
        header('Content-type: image/png');
        imagepng($im);
        imagedestroy($im);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // --- OTP Based Password Reset Logic ---

    public function sendOtp(Request $request)
    {
        $request->validate(['contact' => 'required']);
        $contact = $request->contact;
        $user = null;
        $method = '';

        if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $contact)->first();
            $method = 'email';
        } else {
            // Assume phone, strip basic chars if needed
            $user = User::where('phone', $contact)->first();
            $method = 'whatsapp';
        }

        if (!$user) {
            return back()->withErrors(['contact' => 'User not found with these details.']);
        }

        // Generate OTP
        $otp = rand(100000, 999999);
        
        // Store in Session (In production, consider DB or Cache with expiry)
        session([
            'reset_otp' => $otp,
            'reset_user_id' => $user->id,
            'otp_method' => $method
        ]);

        // Send OTP via Dual Notification (WhatsApp + Email)
        $service = new NotificationService();
        $subject = 'Reset Password OTP - Bharat Banking';
        $message = "Your OTP for Bharat Banking password reset is: <b>$otp</b>. Valid for 10 minutes.";
        
        $service->sendDualNotification($user, $subject, $message);
        
        return redirect()->route('password.verify')->with('status', "OTP sent successfully to your WhatsApp and Email Address.");
    }

    public function showVerifyForm()
    {
        if (!session('reset_user_id')) {
            return redirect()->route('password.request');
        }
        return view('auth.passwords.verify');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'otp' => 'required',
            'password' => 'required|min:8|confirmed'
        ]);

        if ($request->otp != session('reset_otp')) {
            return back()->withErrors(['otp' => 'Invalid OTP. Please try again.']);
        }

        $user = User::find(session('reset_user_id'));
        if ($user) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
            $user->save();

            // Send Confirmation Email
            try {
                $service = new NotificationService();
                $emailContent = view('emails.password_reset_success', [
                    'name' => $user->name,
                ])->render();
                $service->sendDualNotification($user, 'Security Alert: Password Changed Successfully', $emailContent);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Password reset success email failed', ['error' => $e->getMessage()]);
            }

            // Clear session
            session()->forget(['reset_otp', 'reset_user_id', 'otp_method']);

            return redirect()->route('login')->with('status', 'Password reset successfully! Please login.');
        }

        return back()->withErrors(['otp' => 'User not found.']);
    }

    public function showRegistrationSuccess()
    {
        // Check if we have success data in session
        if (!session()->has('success_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.registration_success', [
            'userId'   => session('success_user_id'),
            'password' => session('success_password'),
            'name'     => session('success_name')
        ]);
    }

    public function showOtpVerify()
    {
        if (!session('otp_login_user_id')) {
            return redirect()->route('login');
        }
        return view('auth.otp_verify');
    }

    public function verifyLoginOtp(Request $request)
    {
        // Combine digit array if it exists
        if ($request->has('otp_digits')) {
            $request->merge(['otp' => implode('', $request->otp_digits)]);
        }

        $request->validate(['otp' => 'required|numeric|digits:6']);
        
        $userId = session('otp_login_user_id');
        if (!$userId) return redirect()->route('login');

        $user = User::find($userId);
        
        if ($user && $user->otp_code == $request->otp && $user->otp_expires_at > now()) {
            // Success - Clear OTP and login
            $user->update(['otp_code' => null, 'otp_expires_at' => null]);
            Auth::login($user);
            session()->forget('otp_login_user_id');
            
            // Redirect based on role
            switch ($user->role) {
                case 'admin': return redirect()->route('admin.dashboard');
                case 'distributor': return redirect()->route('distributor.dashboard');
                default: return redirect()->route('retailer.dashboard');
            }
        }

        return back()->withErrors(['otp' => 'Invalid or expired OTP code.']);
    }

    public function resendLoginOtp(Request $request)
    {
        $userId = session('otp_login_user_id');
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Session expired. Please login again.'], 403);
        }

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found.'], 404);
        }

        // Generate new OTP
        $otp = rand(100000, 999999);
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(10)
        ]);

        // Resend via Notification Service
        $service = new NotificationService();
        $service->sendDualNotification($user, "NEW Secure Login OTP - Bharat Banking", "Your new secret login code is: <b>$otp</b>. Do not share this with anyone.");

        return response()->json(['success' => true, 'message' => 'A new secure code has been sent to your device.']);
    }
}
