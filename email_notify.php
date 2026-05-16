<?php
/**
 * Brevo — use REST API (xkeysib-). Works on localhost (no SMTP IP whitelist).
 *
 * `to` — one email (string) or several (array). All receive each contact notification.
 */
declare(strict_types=1);

return [
    'provider' => 'brevo',
    'api_key' => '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',

    'from_email' => 'KlashIt_PVT@outlook.com',
    'from_label' => 'Website contact',

    /** Everyone who receives contact form alerts */
    'to' => [
        'danish.it@klashpvt.com',
        'waseem.it@klashpvt.com',
    ],
];
