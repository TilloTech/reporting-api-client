<?php
declare(strict_types=1);

return [
    // Keys : report names supported by the reporting-api-client
    //      Report names are in snake_case, following reporting service naming convention
    //          i.e. [who_for]_[what_for_pluralized]_[optional_variant]
    // Values : true = deliver named api report, false = deliver legacy report
    'reports' => [
        'finance-sales-reconciliation' => env('REPORTING_API_FINANCE_SALES_RECONCILIATION_ENABLED', false),
        'partner-sales-history-detail' => env('REPORTING_API_PARTNER_SALES_HISTORY_DETAIL_ENABLED', false),
        'partner-sales-history-summary' => env('REPORTING_API_PARTNER_SALES_HISTORY_SUMMARY_ENABLED', false),
        'agency-sales-history' => env('REPORTING_API_AGENCY_SALES_HISTORY_ENABLED', false),
        'brand-company-sales-history' => env('REPORTING_API_BRAND_COMPANY_SALES_HISTORY_ENABLED', false),
        'brand-sales-history' => env('REPORTING_API_BRAND_SALES_HISTORY_ENABLED', false),
        'brand-transfer-history' => env('REPORTING_API_BRAND_TRANSFER_HISTORY_ENABLED', false),
        'finance-in-flight-sales-transactions' => env('REPORTING_API_FINANCE_IN_FLIGHT_SALES_TRANSACTIONS_ENABLED', false),
    ],
    'status-updates-queue' => env('REPORTING_API_STATUS_UPDATES_QUEUE', 'events-core'),
    // feature flag for sending comparisons
    // 'my_report' will only send comparisons while legacy reporting is active i.e.
    //      send_legacy_comparisons_to_s3 = true
    //      AND reports.my_report = false
    'send_legacy_comparisons_to_s3' => env('REPORTING_API_SEND_LEGACY_COMPARISONS_TO_S3', false),
    'url' => env('REPORTING_API_URL', 'http://reporting.dev.tillo.dev:8080'),
    'timeout' => env('REPORTING_API_TIMEOUT', 5),
    'retries' => env('REPORTING_API_RETRIES', 3),
];