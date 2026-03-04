<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'label',
        'description'
    ];

    /**
     * Get a setting value by key.
     */
    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        if (!$setting) return $default;

        switch ($setting->type) {
            case 'boolean':
                return filter_var($setting->value, FILTER_VALIDATE_BOOLEAN);
            case 'integer':
                return (int)$setting->value;
            case 'array':
                return json_decode($setting->value, true) ?: [];
            default:
                return $setting->value;
        }
    }

    /**
     * Set a setting value by key.
     */
    public static function set($key, $value)
    {
        $setting = self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        // AUTO-SYNC SMTP FROM ADDRESS
        // If username changes, and from address is either default or empty, sync them.
        if ($key === 'mail_username') {
            $from = self::get('mail_from_address');
            if (empty($from) || str_contains($from, 'fast.bharatprint.shop') === false) {
                if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    self::updateOrCreate(['key' => 'mail_from_address'], ['value' => $value]);
                    \Illuminate\Support\Facades\Log::info("SystemSetting: Auto-synced mail_from_address to $value");
                }
            }
        }

        return $setting;
    }
}
