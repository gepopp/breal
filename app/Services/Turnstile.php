<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Cloudflare Turnstile, the spam protection of the contact form: the widget in the browser yields a token that is
 * valid once and for five minutes, and Cloudflare tells the server whether it is genuine.
 */
class Turnstile
{
    private const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    public static function siteKey(): ?string
    {
        return self::isConfigured() ? config('services.turnstile.site_key') : null;
    }

    /**
     * Whether the visitor passed the check. When the check itself is not possible (no keys, Cloudflare not reachable)
     * the answer is yes: a real inquiry must not get lost, and a sender cannot bring about either case.
     */
    public static function passes(string $token, ?string $ip = null): bool
    {
        if (! self::isConfigured()) {
            Log::warning('Turnstile keys are missing, the contact form is sent without spam protection.');

            return true;
        }

        if ($token === '') {
            return false;
        }

        try {
            $response = Http::asForm()->connectTimeout(3)->timeout(5)->post(self::VERIFY_URL, array_filter([
                'secret' => config('services.turnstile.secret_key'),
                'response' => $token,
                'remoteip' => $ip,
            ]));
        } catch (ConnectionException $exception) {
            report($exception);

            return true;
        }

        if ($response->serverError()) {
            Log::error('Turnstile verification is not available.', ['status' => $response->status()]);

            return true;
        }

        if ($response->json('success') === true) {
            return true;
        }

        // A wrong secret key would refuse every visitor, so the reason must be visible in the log.
        Log::warning('Turnstile refused a contact form.', ['errors' => $response->json('error-codes')]);

        return false;
    }

    private static function isConfigured(): bool
    {
        return filled(config('services.turnstile.site_key')) && filled(config('services.turnstile.secret_key'));
    }
}
