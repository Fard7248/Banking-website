<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use App\Traits\GovernanceTrait;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, GovernanceTrait;

    const STATUS_ACTIVE = 'active';
    const STATUS_DORMANT = 'dormant';
    const STATUS_SUSPICIOUS = 'suspicious';
    const STATUS_AML_HOLD = 'aml_hold';
    const STATUS_LEGAL_HOLD = 'legal_hold';
    const STATUS_PARTIAL_FREEZE_DEBIT = 'freeze_debit';
    const STATUS_PARTIAL_FREEZE_CREDIT = 'freeze_credit';
    const STATUS_BLACKLIST = 'blacklist';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_id',
        'name',
        'email',
        'phone',
        'role',
        'password',
        'profile_pic',
        'status',
        'status_changed_at',
        'status_change_reason',
        'risk_score',
        'behavior_score',
        'risk_category',
        'two_factor_enabled',
        'otp_login_enabled',
        'otp_code',
        'otp_expires_at',
        'mfa_enrolled',
        'device_lock_enabled',
        'geo_restriction_enabled',
        'time_restriction_enabled',
        'tags',
        'custom_limits',
        'pep_flag',
        'sanctions_flag',
        'tax_flag',
        'last_login_at',
        'last_login_ip',
        'parent_id',
        // Registration KYC fields
        'aadhaar_number',
        'pan_number',
        'state',
        'city',
        'pincode',
        'registration_paid',
        'registration_order_id',
        // Ultra Level Fields
        'username',
        'employee_id',
        'department',
        'designation',
        'reporting_manager_id',
        'force_password_reset',
        'two_factor_method',
        'ip_whitelist',
        'locked_at',
        'disabled_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at'   => 'datetime',
        'last_login_at'       => 'datetime',
        'status_changed_at'   => 'datetime',
        'two_factor_enabled'  => 'boolean',
        'mfa_enrolled'        => 'boolean',
        'device_lock_enabled' => 'boolean',
        'geo_restriction_enabled'  => 'boolean',
        'time_restriction_enabled' => 'boolean',
        'pep_flag'            => 'boolean',
        'sanctions_flag'      => 'boolean',
        'tax_flag'            => 'boolean',
        'tags'                => 'array',
        'custom_limits'       => 'array',
        'registration_paid'   => 'boolean',
        'force_password_reset'=> 'boolean',
        'locked_at'           => 'datetime',
        'disabled_at'         => 'datetime',
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($user) {
            if (!$user->customer_id) {
                $user->customer_id = 'BB-' . strtoupper(substr(uniqid(), -8));
            }
        });
    }

    /**
     * Profile Helpers
     */
    public function reportingManager()
    {
        return $this->belongsTo(User::class, 'reporting_manager_id');
    }

    public function subordinates()
    {
        return $this->hasMany(User::class, 'reporting_manager_id');
    }

    /**
     * Status Helpers
     */
    public function isLocked()
    {
        return $this->locked_at !== null;
    }

    public function isDisabled()
    {
        return $this->disabled_at !== null;
    }

    public function toggleLock()
    {
        $this->update(['locked_at' => $this->isLocked() ? null : now()]);
    }

    public function toggleDisable()
    {
        $this->update(['disabled_at' => $this->isDisabled() ? null : now()]);
    }

    /**
     * Governance Relationships
     */
    public function auditLogs()
    {
        return $this->hasMany(UserAuditLog::class);
    }

    public function pendingRequests()
    {
        return $this->hasMany(MakerCheckerRequest::class, 'entity_id')->where('entity_type', 'User');
    }

    public function profileHistory()
    {
        return $this->hasMany(UserProfileHistory::class);
    }

    public function investigationNotes()
    {
        return $this->hasMany(UserInvestigationNote::class);
    }

    /**
     * Get the notification settings for the user.
     */
    public function notificationSettings()
    {
        return $this->hasMany(NotificationSetting::class);
    }

    /**
     * Get the wallet associated with the user.
     */
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    /**
     * Get the KYC details associated with the user.
     */
    public function kyc()
    {
        return $this->hasOne(KycDetail::class);
    }

    /**
     * Check if user is an admin.
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a distributor.
     */
    public function isDistributor()
    {
        return $this->role === 'distributor';
    }

    /**
     * Check if user is a retailer.
     */
    public function isRetailer()
    {
        return $this->role === 'retailer';
    }

    /**
     * Relationship: A distributor has many retailers.
     */
    public function retailers()
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    /**
     * Relationship: A retailer belongs to one distributor (parent_id).
     */
    public function distributor()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }
}
