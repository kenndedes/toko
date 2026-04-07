<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class RecaptchaV2
{
    public static function enabled(): bool
    {
        // Always disable CAPTCHA checks during automated tests.
        if (app()->runningUnitTests()) {
            return false;
        }

        return filled(config('services.recaptcha_v2.site_key')) && filled(config('services.recaptcha_v2.secret_key'));
    }

    public static function siteKey(): string
    {
        return (string) config('services.recaptcha_v2.site_key', '');
    }

    public static function validate(?string $token, ?string $ip = null): bool
    {
        if (! self::enabled()) {
            return true;
        }

        if (! filled($token)) {
            return false;
        }

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha_v2.secret_key'),
            'response' => $token,
            'remoteip' => $ip,
        ]);

        return (bool) data_get($response->json(), 'success', false);
    }
}
