<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Services\RiskEngineService;

class UserLifecycleAutomation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:lifecycle';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automate account dormancy, KYC reminders, and risk re-evaluation';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting User Lifecycle Automation...');

        // 1. Auto-Dormancy: Deactivate accounts with no login for 90 days
        $dormantCount = User::where('status', 'active')
            ->where('last_login_at', '<', now()->subDays(90))
            ->update([
                'status' => 'dormant',
                'status_change_reason' => 'System: Auto-dormancy due to 90 days inactivity'
            ]);
        $this->info("Handled $dormantCount accounts for dormancy.");

        // 2. Risk Re-evaluation: Re-scan high risk users
        $usersToScan = User::where('risk_score', '>', 50)->get();
        foreach ($usersToScan as $user) {
            RiskEngineService::evaluateUserRisk($user);
        }
        $this->info("Re-evaluated risk for " . $usersToScan->count() . " high-risk users.");

        // 3. KYC Expiring Checks (Mocked logic)
        // ... logic for KYC reminders ...

        $this->info('Lifecycle automation completed.');
    }
}
