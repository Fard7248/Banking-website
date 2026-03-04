<?php

namespace App\Traits;

use App\Models\UserAuditLog;
use App\Models\UserProfileHistory;
use Illuminate\Support\Facades\Auth;

trait GovernanceTrait
{
    /**
     * Log a governance audit trail entry.
     */
    public function logAudit($action, $description = null, $payload = null)
    {
        return UserAuditLog::create([
            'user_id' => $this->id,
            'admin_id' => Auth::id(),
            'action' => $action,
            'description' => $description,
            'payload' => $payload,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Create a profile version snapshot.
     */
    public function createSnapshot($reason = 'Manual system snapshot')
    {
        return UserProfileHistory::create([
            'user_id' => $this->id,
            'admin_id' => Auth::id(),
            'snapshot' => $this->getAttributes(),
            'version_reason' => $reason,
        ]);
    }

    /**
     * Auto-snapshot on important model events.
     */
    public static function bootGovernanceTrait()
    {
        static::updated(function ($model) {
            // Logic to check if sensitive fields changed, then snapshot
            $sensitiveFields = ['status', 'role', 'custom_limits', 'risk_category', 'risk_score', 'device_lock_enabled', 'geo_restriction_enabled', 'pep_flag'];
            $isSensitiveChange = false;
            
            foreach ($sensitiveFields as $field) {
                if ($model->isDirty($field)) {
                    $isSensitiveChange = true;
                    break;
                }
            }

            if ($isSensitiveChange) {
                $model->createSnapshot('Automatic security snapshot on sensitive field update');
            }
        });
    }
}
