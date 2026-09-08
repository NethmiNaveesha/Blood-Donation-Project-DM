<?php
/**
 * LifeLine Connect - Dual Database Configuration
 * 
 * Supports:
 * 1. Oracle Database (Relational - 19c / 21c XE) for core transactions, PL/SQL & business logic.
 * 2. MongoDB (NoSQL) for unstructured campaign media, reviews, and community appeals.
 */

return [
    'oracle' => [
        'host'        => 'localhost',
        'port'        => '1521',
        'service'     => 'LifeLineConnect_PDB', // Or XEPDB1
        'username'    => 'LLC_ADMIN',
        'password'    => 'admin',
        'charset'     => 'AL32UTF8',
        'driver'      => 'auto', // 'auto', 'oci8', or 'pdo_oci'
        'timeout'     => 5,
    ],

    'mongodb' => [
        'uri'         => 'mongodb://127.0.0.1:27017',
        'database'    => 'lifeline_connect',
        'options'     => [
            'connectTimeoutMS' => 3000,
            'serverSelectionTimeoutMS' => 3000,
        ],
    ],
];
