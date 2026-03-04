<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationPaymentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Distributor\DashboardController as DistributorDashboard;
use App\Http\Controllers\Retailer\DashboardController as RetailerDashboard;
use App\Http\Controllers\NsdlController;
use App\Http\Controllers\HomeInquiryController;

use App\Http\Controllers\WalletController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::view('/', 'home')->name('index');

// Public Help Inquiry from home page
Route::post('/home/inquiry', [HomeInquiryController::class, 'store'])->name('home.inquiry.store');

Route::get('/home', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;
        if ($role === 'admin') return redirect()->route('admin.dashboard');
        if ($role === 'distributor') return redirect()->route('distributor.dashboard');
        if ($role === 'retailer') return redirect()->route('retailer.dashboard');
    }
    return view('home');
})->name('home');

// Authentication Routes
Route::get('/captcha/generate', [AuthController::class, 'generateCaptcha'])->name('captcha.generate');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::get('/login/otp-verify', [AuthController::class, 'showOtpVerify'])->name('login.otp.verify')->middleware('guest');
Route::post('/login/otp-verify', [AuthController::class, 'verifyLoginOtp']);
Route::post('/login/otp-resend', [AuthController::class, 'resendLoginOtp'])->name('login.otp.resend');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
// Password Reset (OTP Flow)
Route::get('/password/reset', [AuthController::class, 'showLinkRequestForm'])->name('password.request')->middleware('guest');
Route::post('/password/email', [AuthController::class, 'sendOtp'])->name('password.email')->middleware('guest');
Route::get('/password/verify', [AuthController::class, 'showVerifyForm'])->name('password.verify')->middleware('guest');
Route::post('/password/update', [AuthController::class, 'resetPassword'])->name('password.update')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Registration Payment Routes (BharatPay)
Route::middleware('guest')->group(function () {
    Route::post('/register/initiate-payment', [RegistrationPaymentController::class, 'initiatePayment'])->name('register.payment.initiate');
    Route::get('/register/payment-callback',  [RegistrationPaymentController::class, 'paymentCallback'])->name('register.payment.callback');
    Route::post('/register/payment-callback', [RegistrationPaymentController::class, 'paymentCallback']);
    Route::get('/register/charges',           [RegistrationPaymentController::class, 'getCharges'])->name('register.charges');
    
    // Manual Registration Payment (Premium QR)
    Route::get('/register/payment/manual', [RegistrationPaymentController::class, 'manualPaymentShow'])->name('register.payment.manual.show');
    Route::post('/register/payment/manual', [RegistrationPaymentController::class, 'manualPaymentSubmit'])->name('register.payment.manual.submit');
    Route::post('/register/payment/manual/initiate', [RegistrationPaymentController::class, 'initiateManualSession'])->name('register.payment.manual.initiate');
    Route::get('/register/payment/manual/status/{order_id}', [RegistrationPaymentController::class, 'manualPaymentStatus'])->name('register.payment.manual.status');
});
Route::get('/register/success', [AuthController::class, 'showRegistrationSuccess'])->name('register.success');

// Registration Status Check
Route::get('/registration-status', [\App\Http\Controllers\RegistrationStatusController::class, 'showForm'])->name('registration.status');
Route::post('/registration-status/send-otp', [\App\Http\Controllers\RegistrationStatusController::class, 'sendOtp'])->name('registration.status.send_otp');
Route::post('/registration-status/verify', [\App\Http\Controllers\RegistrationStatusController::class, 'verifyOtp'])->name('registration.status.verify');

// Webhook - no CSRF (server-to-server from BharatPay)
Route::post('/register/webhook', [RegistrationPaymentController::class, 'paymentWebhook'])->name('register.payment.webhook')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);


// Wallet Routes
Route::middleware(['auth'])->group(function () {
    Route::post('/wallet/topup/initiate', [WalletController::class, 'initiateTopup'])->name('wallet.topup.initiate');
    Route::get('/wallet/topup/callback',   [WalletController::class, 'topupCallback'])->name('wallet.topup.callback');

    // Profile Routes
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [\App\Http\Controllers\ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::post('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/otp-toggle', [\App\Http\Controllers\ProfileController::class, 'toggleOtpLogin'])->name('profile.otp.toggle');

    // Reporting Hub
    Route::prefix('reports')->group(function () {
        Route::get('/transactions', [\App\Http\Controllers\ReportController::class, 'transactions'])->name('reports.transactions');
    });

    // Support Hub
    Route::prefix('support')->group(function () {
        Route::get('/', [\App\Http\Controllers\SupportController::class, 'index'])->name('support.index');
        Route::get('/create', [\App\Http\Controllers\SupportController::class, 'create'])->name('support.create');
        Route::post('/store', [\App\Http\Controllers\SupportController::class, 'store'])->name('support.store');
    });

    // KYC Status
    Route::get('/kyc-status', [\App\Http\Controllers\KycController::class, 'status'])->name('kyc.status');

    // Notifications
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-read/{id}', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/clear-all', [\App\Http\Controllers\NotificationController::class, 'clearAll'])->name('notifications.clear-all');
    Route::post('/notifications/settings', [\App\Http\Controllers\NotificationController::class, 'updateSettings'])->name('notifications.settings.update');

    // AEPS specific
    Route::get('/service/aeps', [\App\Http\Controllers\AepsController::class, 'index'])->name('service.aeps');
    Route::post('/service/aeps/process', [\App\Http\Controllers\AepsController::class, 'process'])->name('service.aeps.process');

    // NSDL Payments Bank
    Route::prefix('service/nsdl')->group(function () {
        Route::get('/', [NsdlController::class, 'index'])->name('nsdl.index');
        Route::get('/onboarding', [NsdlController::class, 'showOnboarding'])->name('nsdl.onboarding');
        Route::post('/onboarding', [NsdlController::class, 'onboardAgent'])->name('nsdl.onboard.submit');
        Route::get('/create', [NsdlController::class, 'showCreateAccount'])->name('nsdl.create');
        Route::post('/create', [NsdlController::class, 'initiateCreateAccount'])->name('nsdl.create.submit');
        Route::get('/status/{requestId}', [NsdlController::class, 'verifyStatus'])->name('nsdl.status.check');
        Route::get('/callback', [NsdlController::class, 'callback'])->name('nsdl.callback');
    });

    // Service Access (Global) - Move to bottom to avoid collisions
    Route::get('/service/{slug}', [\App\Http\Controllers\ServiceController::class, 'access'])->name('service.access');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', function() { return redirect()->route('admin.dashboard'); });
    Route::get('/dashboard', [\App\Http\Controllers\Admin\MonitorController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/api-center', [AdminDashboard::class, 'apiCenter'])->name('admin.api-center');
    Route::post('/api-center/update', [AdminDashboard::class, 'updateApi'])->name('admin.api.update');
    Route::post('/api-center/bharatpay/save', [AdminDashboard::class, 'saveBharatPay'])->name('admin.api.bharatpay.save');
    Route::post('/api-center/bharatpay/test', [AdminDashboard::class, 'testBharatPay'])->name('admin.api.bharatpay.test');
    Route::post('/api-center/smtp/save',      [AdminDashboard::class, 'saveSmtp'])->name('admin.api.smtp.save');
    Route::post('/api-center/smtp/test',      [AdminDashboard::class, 'testSmtp'])->name('admin.api.smtp.test');
    Route::post('/api-center/nsdl/test', [AdminDashboard::class, 'testNsdl'])->name('admin.api.nsdl.test');
    Route::post('/api-center/whatsapp/test',  [AdminDashboard::class, 'testWhatsApp'])->name('admin.api.whatsapp.test');
    Route::post('/api-center/sms/test',       [AdminDashboard::class, 'testSms'])->name('admin.api.sms.test');
    Route::post('/api-center/manual/save',    [AdminDashboard::class, 'saveManualPayment'])->name('admin.api.manual.save');
    Route::get('/switchboard', [AdminDashboard::class, 'switchboard'])->name('admin.switchboard');
    Route::post('/switchboard/update', [AdminDashboard::class, 'updateService'])->name('admin.service.update');
    Route::get('/finance', [AdminDashboard::class, 'finance'])->name('admin.finance');
    Route::get('/finance/manual-payments', [\App\Http\Controllers\Admin\AdminManualPaymentController::class, 'index'])->name('admin.finance.manual');
    Route::get('/finance/manual-payments/{id}', [\App\Http\Controllers\Admin\AdminManualPaymentController::class, 'show'])->name('admin.finance.manual.show');
    Route::post('/finance/manual-payments/{id}/approve', [\App\Http\Controllers\Admin\AdminManualPaymentController::class, 'approve'])->name('admin.finance.manual.approve');
    Route::post('/finance/manual-payments/{id}/reject', [\App\Http\Controllers\Admin\AdminManualPaymentController::class, 'reject'])->name('admin.finance.manual.reject');
    Route::post('/finance/manual-credit', [AdminDashboard::class, 'manualCredit'])->name('admin.finance.credit');
    Route::get('/finance/export', [AdminDashboard::class, 'exportLedger'])->name('admin.finance.export');
    Route::get('/users', [AdminDashboard::class, 'users'])->name('admin.users');
    Route::get('/users/{id}', function($id) { return redirect()->route('admin.users'); }); // Redirect to list as we use modals
    Route::post('/users', [AdminDashboard::class, 'storeUser'])->name('admin.users.store');
    Route::put('/users/{id}', [AdminDashboard::class, 'updateUser'])->name('admin.users.update');
    Route::post('/users/{id}/profile', [AdminDashboard::class, 'updateUserProfile'])->name('admin.users.profile.update');
    Route::post('/users/{id}/security', [AdminDashboard::class, 'updateSecuritySettings'])->name('admin.users.security.update');
    Route::post('/users/{id}/lock', [AdminDashboard::class, 'lockAccount'])->name('admin.users.lock');
    Route::post('/users/{id}/unlock', [AdminDashboard::class, 'unlockAccount'])->name('admin.users.unlock');
    Route::post('/users/{id}/disable-login', [AdminDashboard::class, 'disableLogin'])->name('admin.users.disable');
    Route::post('/users/{id}/enable-login', [AdminDashboard::class, 'enableLogin'])->name('admin.users.enable');
    Route::post('/users/{id}/force-logout', [AdminDashboard::class, 'forceLogout'])->name('admin.users.force-logout');
    Route::post('/users/{id}/reset-password', [AdminDashboard::class, 'forcePasswordReset'])->name('admin.users.reset-password');
    Route::delete('/users/{id}', [AdminDashboard::class, 'destroyUser'])->name('admin.users.delete');
    Route::get('/kyc', [AdminDashboard::class, 'kyc'])->name('admin.kyc');
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('admin.settings');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('admin.settings.update');
    Route::post('/settings/action', [\App\Http\Controllers\Admin\SettingsController::class, 'performAction'])->name('admin.settings.action');

    // Retailer Onboarding Requests
    Route::get('/retailer-requests', [\App\Http\Controllers\Admin\RetailerRequestController::class, 'index'])->name('admin.retailer-requests.index');
    Route::get('/retailer-requests/{id}', [\App\Http\Controllers\Admin\RetailerRequestController::class, 'show'])->name('admin.retailer-requests.show');
    Route::post('/retailer-requests/{id}/approve', [\App\Http\Controllers\Admin\RetailerRequestController::class, 'approve'])->name('admin.retailer-requests.approve');
    Route::post('/retailer-requests/{id}/reject', [\App\Http\Controllers\Admin\RetailerRequestController::class, 'reject'])->name('admin.retailer-requests.reject');

    Route::get('/reports/nsdl', [AdminDashboard::class, 'nsdlReports'])->name('admin.nsdl.reports');

    // Notifications Implementation
    Route::get('/notifications/broadcast', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'index'])->name('admin.notifications.broadcast');
    Route::post('/notifications/broadcast', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'broadcast'])->name('admin.notifications.send');
    Route::get('/notifications/history', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'history'])->name('admin.notifications.history');
    Route::delete('/notifications/history/{id}', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'destroy'])->name('admin.notifications.destroy');

    // Admin Payment Management
    Route::prefix('payments')->group(function() {
        Route::get('/', [\App\Http\Controllers\Admin\PaymentManagementController::class, 'index'])->name('admin.payments.index');
        Route::get('/gateways', [\App\Http\Controllers\Admin\PaymentManagementController::class, 'gateways'])->name('admin.payments.gateways');
        Route::post('/refund/{txn_id}', [\App\Http\Controllers\Admin\PaymentManagementController::class, 'processRefund'])->name('admin.payments.refund');
    });

    // Governance & Dual Approval
    Route::get('/governance/pending', [\App\Http\Controllers\Admin\GovernanceController::class, 'pendingRequests'])->name('admin.governance.pending');
    Route::post('/governance/approve/{id}', [\App\Http\Controllers\Admin\GovernanceController::class, 'approve'])->name('admin.governance.approve');
    Route::post('/governance/reject/{id}', [\App\Http\Controllers\Admin\GovernanceController::class, 'reject'])->name('admin.governance.reject');
    Route::get('/governance/audit-logs', [\App\Http\Controllers\Admin\GovernanceController::class, 'auditLogs'])->name('admin.governance.audit');

    // Home Inquiries (Help Requests from public home page)
    Route::get('/inquiries', [AdminDashboard::class, 'inquiries'])->name('admin.inquiries');
    Route::get('/inquiries/{id}', [AdminDashboard::class, 'inquiryShow'])->name('admin.inquiry.show');
    Route::post('/inquiries/{id}/reply', [AdminDashboard::class, 'inquiryReply'])->name('admin.inquiry.reply');
    Route::post('/inquiries/{id}/status', [AdminDashboard::class, 'inquiryStatus'])->name('admin.inquiry.status');

    Route::fallback(function () {
        return "Admin route not found. Path: " . request()->path();
    });

    // Bulk & Compliance
    Route::post('/users/bulk-update', [AdminDashboard::class, 'bulkUpdate'])->name('admin.users.bulk');
    Route::get('/users/export/{id}', [AdminDashboard::class, 'exportGdpr'])->name('admin.users.gdpr.export');
    Route::delete('/users/erasure/{id}', [AdminDashboard::class, 'erasureGdpr'])->name('admin.users.gdpr.delete');

    // Monitor & Control System
    Route::get('/monitor/dashboard', [\App\Http\Controllers\Admin\MonitorController::class, 'dashboard'])->name('admin.monitor.dashboard');
    Route::get('/monitor/distributors/{id}', [\App\Http\Controllers\Admin\MonitorController::class, 'distributorShow'])->name('admin.monitor.distributor.show');
    Route::get('/monitor/commissions', [\App\Http\Controllers\Admin\MonitorController::class, 'commissionSummary'])->name('admin.monitor.commissions');
    Route::get('/monitor/settings/commissions', [\App\Http\Controllers\Admin\MonitorController::class, 'commissionSettings'])->name('admin.monitor.settings.commissions');
    Route::post('/monitor/settings/commissions', [\App\Http\Controllers\Admin\MonitorController::class, 'updateCommissionSlab'])->name('admin.monitor.settings.commissions.update');
    Route::get('/monitor/settings/controls', [\App\Http\Controllers\Admin\MonitorController::class, 'controlOptions'])->name('admin.monitor.settings.controls');
    Route::post('/monitor/settings/controls', [\App\Http\Controllers\Admin\MonitorController::class, 'updateControlOptions'])->name('admin.monitor.settings.controls.update');
});

// Distributor Routes
Route::middleware(['auth', 'distributor'])->prefix('distributor')->group(function () {
    Route::get('/dashboard', [DistributorDashboard::class, 'index'])->name('distributor.dashboard');
});

// Retailer Routes
Route::middleware(['auth', 'retailer'])->prefix('retailer')->group(function () {
    Route::get('/dashboard', [RetailerDashboard::class, 'index'])->name('retailer.dashboard');
});

// Distributor Retailer Onboarding
Route::middleware(['auth', 'distributor'])->prefix('distributor')->group(function () {
    Route::get('/retailer/create', [\App\Http\Controllers\Distributor\RetailerRequestController::class, 'create'])->name('distributor.retailer.create');
    Route::post('/retailer/store', [\App\Http\Controllers\Distributor\RetailerRequestController::class, 'store'])->name('distributor.retailer.store');
    Route::get('/retailer/requests', [\App\Http\Controllers\Distributor\RetailerRequestController::class, 'index'])->name('distributor.retailer.index');
});

// General Payment Routes (User side)
Route::prefix('payment')->middleware(['auth'])->group(function() {
    Route::get('/checkout', [\App\Http\Controllers\PaymentController::class, 'showCheckout'])->name('payment.checkout');
    Route::post('/pay/intent', [\App\Http\Controllers\PaymentController::class, 'payViaIntent'])->name('payment.pay.intent');
    Route::post('/manual/initiate', [\App\Http\Controllers\ManualPaymentController::class, 'initiate'])->name('payment.manual.initiate');
    Route::post('/manual/submit', [\App\Http\Controllers\ManualPaymentController::class, 'submit'])->name('payment.manual.submit');
    Route::get('/manual/status/{order_id}', [\App\Http\Controllers\ManualPaymentController::class, 'status'])->name('payment.manual.status');
    Route::post('/status-check/{order_id}', [\App\Http\Controllers\PaymentController::class, 'checkStatus'])->name('payment.status');
});

// Public Webhook (No Auth)
Route::post('/payment/webhook', [\App\Http\Controllers\PaymentController::class, 'handleWebhook'])->name('payment.webhook');

