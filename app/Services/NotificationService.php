<?php

namespace App\Services;

use App\Models\ApiSetting;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;

class NotificationService
{
    /**
     * Send OTP or Message via WhatsApp
     */
    public function sendWhatsApp($to, $message, $mediaUrl = null, $mediaType = 'image')
    {
        $setting = ApiSetting::where('type', 'whatsapp')->where('is_active', true)->first();
        if (!$setting) {
            Log::warning('WhatsApp API not configured or inactive in database.');
            return false;
        }

        Log::info('WhatsApp config found', ['provider' => $setting->provider, 'is_active' => $setting->is_active]);

        $provider = $setting->provider;
        $creds = $setting->credentials;

        // Auto-fix phone number for India (if 10 digits, prepend 91)
        $to = preg_replace('/[^0-9]/', '', $to); // Strip non-numeric
        if (strlen($to) === 10) {
            $to = '91' . $to;
        }

        try {
            // Support both verify_dc and icici (as it's often used as an alias in this DB)
            if ($provider === 'verify_dc' || $provider === 'icici') {
                if ($mediaUrl) {
                    $endpoint = 'https://whatsapp.verify-dc.info/api/send-media';
                    
                    // Fallback for localhost (Verify-DC can't reach local dev URLs)
                    if (str_contains($mediaUrl, 'localhost') || str_contains($mediaUrl, '127.0.0.1')) {
                        $mediaUrl = 'https://cdn-icons-png.flaticon.com/512/190/190411.png'; // High-quality checkmark
                        Log::info("WhatsApp Media: Swapping local URL for public fallback checkmark");
                    }

                    $payload = [
                        'api_key'    => $creds['api_key'] ?? '',
                        'number'     => $to,
                        'media_url'  => $mediaUrl,
                        'media_type' => $mediaType,
                        'msg'        => $message
                    ];
                } else {
                    $endpoint = 'https://whatsapp.verify-dc.info/api/send-text';
                    $payload = [
                        'api_key' => $creds['api_key'] ?? '',
                        'number'  => $to,
                        'msg'     => $message
                    ];
                }
                
                // Use POST as it's more standard for sending messages, but Http::get works for Verify-DC too if they support it.
                // However, the debug script worked with GET, so we'll stick to it unless it fails.
                $response = Http::get($endpoint, $payload);
                $result = $response->json();
                
                if ($response->successful() && isset($result['status']) && $result['status'] === true) {
                    Log::info("WhatsApp sent successfully to $to");
                    return true;
                }
                
                Log::error('Verify-DC WhatsApp failed', ['endpoint' => $endpoint, 'payload' => $payload, 'response' => $result]);
                return false;
            } elseif ($provider === 'enterprise') {
                // Example for Bharat Enterprise Hub
                $response = Http::post('https://enterprise.bharatbanking.in/api/send', [
                    'api_key' => $creds['api_key'] ?? '',
                    'to'      => $to,
                    'msg'     => $message
                ]);
                return $response->successful();
            } elseif ($provider === 'twilio') {
                // Twilio logic here...
            }
            
            // Fallback / Log
            Log::info("WhatsApp ($provider) to $to: $message");
            return true;
        } catch (\Exception $e) {
            Log::error('WhatsApp sending failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send Dual Notification (Email + WhatsApp)
     */
    public function sendDualNotification($user, $subject, $message, $isHtml = true, $mediaUrl = null)
    {
        $emailStatus = false;
        $waStatus = false;

        if ($user->email) {
            $emailStatus = $this->sendEmail($user->email, $subject, $message, $isHtml);
        }

        if ($user->phone) {
            // Robust HTML to WhatsApp/Plain Text conversion
            $plainMessage = $message;
            
            // 0. Remove <head> section entirely
            $plainMessage = preg_replace('/<head[^>]*>[\s\S]*?<\/head>/i', '', $plainMessage);
            
            // 0.1 Remove <style> and <script> blocks entirely (content included)
            $plainMessage = preg_replace('/<style\b[^>]*>[\s\S]*?<\/style>/i', '', $plainMessage);
            $plainMessage = preg_replace('/<script\b[^>]*>[\s\S]*?<\/script>/i', '', $plainMessage);
            
            // 1. Convert specific icons to emojis
            $plainMessage = str_replace(['✓', '✔'], '✅', $plainMessage);
            
            // 2. Handle explicit line breaks and block elements
            $plainMessage = str_replace(['<br>', '<br/>', '<br />', '</h1>', '</h2>', '</h3>', '</h4>', '</tr>'], "\n", $plainMessage);
            $plainMessage = str_replace(['</div>', '</p>', '</li>'], "\n", $plainMessage); // Reduced to single newline for block elements
            
            // 2.1 Handle Table specifically for alignment (Label: Value format)
            $plainMessage = preg_replace('/<td[^>]*class=["\']details-label["\'][^>]*>(.*?)<\/td>\s*<td[^>]*class=["\']details-value["\'][^>]*>(.*?)<\/td>/is', "*$1* $2\n", $plainMessage);
            
            // 2.2 Handle Title specifically to ensure bold and reduced separation
            $plainMessage = preg_replace('/<div[^>]*class=["\']title["\'][^>]*>(.*?)<\/div>/is', "\n*$1*\n", $plainMessage);

            // 2.3 Handle specific buttons (like DONE)
            $plainMessage = preg_replace('/<a[^>]*class=["\']btn-done["\'][^>]*>(.*?)<\/a>/is', "\n*$1*", $plainMessage);
            
            // 3. Extract links from <a> tags, but ignore dummy links like "#"
            $plainMessage = preg_replace_callback('/<a\b[^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)<\/a>/i', function($matches) {
                $url = $matches[1];
                $text = $matches[2];
                if ($url === '#' || empty($url)) {
                    return $text;
                }
                return "*$text* ($url)";
            }, $plainMessage);
            
            // 4. Convert Bold to WhatsApp style
            $plainMessage = preg_replace('/<b[^>]*>(.*?)<\/b>/i', '*$1*', $plainMessage);
            $plainMessage = preg_replace('/<strong[^>]*>(.*?)<\/strong>/i', '*$1*', $plainMessage);
            
            // 5. Strip remaining tags, decode entities
            $plainMessage = html_entity_decode(strip_tags($plainMessage));
            
            // 6. Final Polish: Clean up excessive whitespace
            $plainMessage = str_replace('&nbsp;', ' ', $plainMessage);
            
            // Clean up: Ensure exactly 2 newlines max between content
            $plainMessage = preg_replace("/[\n]{3,}/", "\n\n", $plainMessage); 
            $plainMessage = trim($plainMessage);
            
            $waStatus = $this->sendWhatsApp($user->phone, $plainMessage, $mediaUrl);
        }

        return [
            'email' => $emailStatus,
            'whatsapp' => $waStatus
        ];
    }

    /**
     * Send OTP or Message via SMS
     */
    public function sendSms($to, $message)
    {
        $setting = ApiSetting::where('type', 'sms')->where('is_active', true)->first();
        if (!$setting) {
            Log::warning('SMS API not configured or inactive.');
            return false;
        }

        $provider = $setting->provider;
        $creds = $setting->credentials;

        try {
            if ($provider === 'msg91') {
                $response = Http::get("https://api.msg91.com/api/sendhttp.php", [
                    'authkey' => $creds['auth_key'] ?? '',
                    'mobiles' => $to,
                    'message' => $message,
                    'sender'  => $creds['sender_id'] ?? 'BHARAT',
                    'route'   => $creds['route'] ?? '4'
                ]);
                return $response->successful();
            }
            
            Log::info("SMS ($provider) to $to: $message");
            return true;
        } catch (\Exception $e) {
            Log::error('SMS sending failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send Generic Email (uses dynamic SMTP from SystemSetting)
     */
    public function sendEmail($to, $subject, $content, $isHtml = true)
    {
        try {
            // Fresh config loading
            $smtpUser    = SystemSetting::get('mail_username', config('mail.username'));
            $fromAddress = SystemSetting::get('mail_from_address', config('mail.from.address'));
            $fromName    = SystemSetting::get('mail_from_name', config('mail.from.name'));

            // AUTO-FIX for Hostinger/Gmail 553 Error: Sender address rejected
            // If the configured fromAddress doesn't match the SMTP username, some providers block it.
            if (empty($fromAddress) || str_contains($fromAddress, 'example.com') || str_contains($fromAddress, 'fast.bharatprint.shop') === false) {
                 if (!empty($smtpUser) && filter_var($smtpUser, FILTER_VALIDATE_EMAIL)) {
                     $fromAddress = $smtpUser;
                     Log::info("SMTP Auto-Fix: Using username as From address to prevent 553 error.", ['from' => $fromAddress]);
                 }
            }

            // Purge to ensure fresh transport with system settings
            Mail::purge('smtp');

            Log::info("Attempting to send email to $to from $fromAddress using host " . SystemSetting::get('mail_host', 'unknown'));

            Mail::send([], [], function ($message) use ($to, $subject, $content, $isHtml, $fromAddress, $fromName) {
                $message->to($to)
                        ->subject($subject)
                        ->from($fromAddress, $fromName);
                
                if ($isHtml) {
                    $message->html($content);
                } else {
                    $message->text($content);
                }
            });
            return true;
        } catch (\Exception $e) {
            Log::error('Email sending failed: ' . $e->getMessage());
            return false;
        }
    }
}
