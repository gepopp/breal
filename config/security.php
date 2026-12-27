<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Response headers
    |--------------------------------------------------------------------------
    |
    | Sent by App\Http\Middleware\SecurityHeaders on every response.
    |
    */

    'headers' => [
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'SAMEORIGIN',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'Permissions-Policy' => 'camera=(), microphone=(), payment=(), usb=(), geolocation=(self)',
    ],

    /*
    |--------------------------------------------------------------------------
    | HTTP Strict Transport Security
    |--------------------------------------------------------------------------
    |
    | Only sent for HTTPS requests in the listed environments, so staging and
    | local never pin a browser to HTTPS. includeSubDomains and preload are left
    | out on purpose until every subdomain and company domain was checked.
    |
    */

    'hsts' => [
        'max_age' => (int) env('SECURITY_HSTS_MAX_AGE', 31536000),
        'environments' => ['production'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Content Security Policy
    |--------------------------------------------------------------------------
    |
    | "report-only" only logs violations in the browser console, "enforce"
    | blocks them and "off" sends no policy. Alpine and Livewire need inline
    | and eval scripts, so the script policy is a first step, not a lockdown.
    |
    | TODO: every host listed below needs a review (why is it used, is it still
    | needed, is it named in the privacy statement?), see the section "Third-party
    | hosts to review" in AUDIT-2026-10-31.md.
    |
    */

    'csp' => [
        'mode' => env('SECURITY_CSP_MODE', 'report-only'),

        /*
        | Browsers post violations here (App\Http\Controllers\CspReportController writes them to the "csp" log
        | channel). Set to null to send no reporting directives.
        */
        'report_path' => '/csp-report',
        'report_group' => 'csp-endpoint',

        // Receives the weekly summary of the violations (csp:summary); empty sends no summary.
        'summary_recipient' => env('SECURITY_CSP_SUMMARY_RECIPIENT', 'markus.oehler@mangoart.at'),

        'directives' => [
            'default-src' => ["'self'"],
            'script-src' => [
                "'self'", "'unsafe-inline'", "'unsafe-eval'",
                'https://www.googletagmanager.com', 'https://maps.googleapis.com', 'https://player.vimeo.com',
                'https://challenges.cloudflare.com',
                // Google Ads conversion measurement, loaded by the Google tag after consent.
                'https://www.googleadservices.com', 'https://googleads.g.doubleclick.net',
            ],
            // The image editor of the admin uploads (FilePond) runs in a worker created from a blob.
            'worker-src' => ["'self'", 'blob:'],
            'style-src' => [
                "'self'", "'unsafe-inline'",
            ],
            'font-src' => ["'self'", 'data:'],
            'img-src' => ["'self'", 'data:', 'blob:', 'https:'],
            'media-src' => ["'self'", 'blob:', 'https:'],
            'frame-src' => ["'self'", 'https://player.vimeo.com', 'https://challenges.cloudflare.com'],
            // Only what the pages really contact: Livewire (self), Google Analytics 4 and Ads conversion
            // measurement (after consent), the Google Maps script and the object storage, from which the admin
            // uploads load existing images. Refine with the collected reports.
            'connect-src' => [
                "'self'",
                'https://*.google-analytics.com', 'https://*.analytics.google.com', 'https://*.googletagmanager.com',
                'https://www.google.com', 'https://www.googleadservices.com',
                'https://googleads.g.doubleclick.net', 'https://stats.g.doubleclick.net',
                'https://ad.doubleclick.net', 'https://pagead2.googlesyndication.com',
                // Google Ads redirects to the Google domain of the visitor's country; a policy cannot use a
                // wildcard for the ending, so every country needs its own entry.
                'https://www.google.at', 'https://www.google.de', 'https://www.google.ch',
                'https://maps.googleapis.com',
                'https://fsn1.your-objectstorage.com',
            ],
            'object-src' => ["'none'"],
            'base-uri' => ["'self'"],
            'form-action' => ["'self'"],
            'frame-ancestors' => ["'self'"],
        ],
    ],

];
