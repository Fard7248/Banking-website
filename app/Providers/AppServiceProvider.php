<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Dynamically load SMTP configuration if it exists in SystemSetting
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('system_settings')) {
                $smtpHost = \App\Models\SystemSetting::get('mail_host');
                $smtpUser = \App\Models\SystemSetting::get('mail_username');
                
                if ($smtpHost && $smtpUser) {
                    $mailFrom = \App\Models\SystemSetting::get('mail_from_address', $smtpUser);
                    
                    config([
                        'mail.mailers.smtp.host'       => $smtpHost,
                        'mail.mailers.smtp.port'       => \App\Models\SystemSetting::get('mail_port', '587'),
                        'mail.mailers.smtp.username'   => $smtpUser,
                        'mail.mailers.smtp.password'   => \App\Models\SystemSetting::get('mail_password'),
                        'mail.mailers.smtp.encryption' => \App\Models\SystemSetting::get('mail_encryption', 'tls'),
                        'mail.from.address'            => $mailFrom,
                        'mail.from.name'               => \App\Models\SystemSetting::get('mail_from_name', config('app.name')),
                    ]);
                    
                    // Set the default mailer and from globally
                    Config::set('mail.default', 'smtp');
                    Config::set('mail.from.address', $mailFrom);
                }
            }
        } catch (\Exception $e) {
            // Silently fail if DB is not ready during bootstrap
            \Illuminate\Support\Facades\Log::warning('AppServiceProvider: Database not ready for SMTP config. ' . $e->getMessage());
        }

        // Share dashboard header data
        \Illuminate\Support\Facades\View::composer('layouts.dashboard', function ($view) {
            $pendingNotifications = 0;
            $openTickets = 0;

            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('maker_checker_requests')) {
                    $pendingNotifications = \App\Models\MakerCheckerRequest::where('status', 'pending')->count();
                }
                if (\Illuminate\Support\Facades\Schema::hasTable('support_tickets')) {
                    $openTickets = \App\Models\SupportTicket::where('status', 'open')->count();
                }
            } catch (\Exception $e) {
                // Ignore during migrations
            }

            $view->with([
                'pending_notifications_count' => $pendingNotifications,
                'open_tickets_count' => $openTickets,
            ]);
        });

        // Global Branding Shares for layout
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('system_settings')) {
                \Illuminate\Support\Facades\View::share('siteLogo', \App\Models\SystemSetting::get('site_logo', ''));
                \Illuminate\Support\Facades\View::share('appName', \App\Models\SystemSetting::get('gen_app_name', 'Bharat Banking'));
            } else {
                \Illuminate\Support\Facades\View::share('siteLogo', '');
                \Illuminate\Support\Facades\View::share('appName', 'Bharat Banking');
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\View::share('siteLogo', '');
            \Illuminate\Support\Facades\View::share('appName', 'Bharat Banking');
        }
    }
}
