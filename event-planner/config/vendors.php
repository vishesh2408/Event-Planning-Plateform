<?php

return [
    // Whether the cleanup job should write ActivityLog entries when clearing expired previous secrets
    'cleanup' => [
        'log_activity' => env('VENDORS_CLEANUP_LOG', true),
        // Comma-separated list of admin emails to receive daily cleanup reports (optional)
        'report_recipients' => env('VENDORS_CLEANUP_REPORT_TO', null),
        // Optional system user id to attribute automated actions to (optional)
        'system_user_id' => env('VENDORS_CLEANUP_SYSTEM_USER_ID', null),
    ],
];
