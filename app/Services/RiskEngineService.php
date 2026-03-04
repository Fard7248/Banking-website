<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserAuditLog;

class RiskEngineService
{
    /**
     * Calculate and update the risk score for a user.
     */
    public static function evaluateUserRisk(User $user)
    {
        $baseScore = 0;
        
        // 1. Check for failed logins in last 24h
        $failedLogins = UserAuditLog::where('user_id', $user->id)
            ->where('action', 'failed_login')
            ->where('created_at', '>=', now()->subDay())
            ->count();
            
        if ($failedLogins > 5) $baseScore += 30;
        else if ($failedLogins > 2) $baseScore += 10;

        // 2. KYC Status Check
        if (!$user->kyc || $user->kyc->status !== 'approved') {
            $baseScore += 20;
        }

        // 3. Status Check
        if ($user->status === 'suspicious') $baseScore += 50;
        
        // 4. Manual Flag (PEP/Sanctions)
        if ($user->pep_flag) $baseScore += 40;
        if ($user->sanctions_flag) $baseScore += 100;

        // 5. Geographic Risk (Stubs for now)
        if ($user->geo_restriction_enabled) {
            // Logic to check if last login was from high risk region
        }

        // Cap score at 100
        $finalScore = min($baseScore, 100);
        
        $user->update([
            'risk_score' => $finalScore,
            'risk_category' => self::getCategory($finalScore)
        ]);

        return $finalScore;
    }

    private static function getCategory($score)
    {
        if ($score >= 80) return 'critical';
        if ($score >= 50) return 'high';
        if ($score >= 20) return 'medium';
        return 'low';
    }
}
