<?php
/**
 * LifeLine Connect - Application Configuration
 * Production Environment Configuration
 */

return [
    'app_name'        => 'LifeLine Connect',
    'app_tagline'     => 'Central Regional Blood Bank Network Portal',
    'app_version'     => '1.0.0',
    'coursework_info' => 'NIBM HDSE 26.1 - Data Management 2 (DM2)',
    'base_url'        => rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\'),
    'timezone'        => 'Asia/Colombo',
    'debug'           => false,
    'env'             => 'production',
];
