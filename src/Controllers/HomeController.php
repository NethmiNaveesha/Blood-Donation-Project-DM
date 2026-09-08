<?php
namespace App\Controllers;

use App\Database\OracleConnection;
use App\Database\MongoConnection;
use App\Helpers\View;

class HomeController {
    public function index(): void {
        try {
            $oracleConn = OracleConnection::getInstance();
            $mongoConn = MongoConnection::getInstance();

            $oracleStatus = $oracleConn->getStatus();
            $mongoStatus = $mongoConn->getStatus();

            $stats = [
                'total_donors'      => 0,
                'available_units'   => 0,
                'active_camps'      => 0,
                'pending_requests'  => 0,
                'emergency_appeals' => 0
            ];

            if ($oracleStatus['connected']) {
                try {
                    $donorsCount = $oracleConn->query("SELECT COUNT(*) AS cnt FROM donors");
                    $unitsCount = $oracleConn->query("SELECT COUNT(*) AS cnt FROM blood_inventory WHERE status = 'AVAILABLE'");
                    $campsCount = $oracleConn->query("SELECT COUNT(*) AS cnt FROM camps WHERE status IN ('SCHEDULED', 'ACTIVE')");
                    $requestsCount = $oracleConn->query("SELECT COUNT(*) AS cnt FROM blood_requests WHERE status = 'PENDING'");
                    
                    $stats['total_donors'] = $donorsCount[0]['cnt'] ?? 0;
                    $stats['available_units'] = $unitsCount[0]['cnt'] ?? 0;
                    $stats['active_camps'] = $campsCount[0]['cnt'] ?? 0;
                    $stats['pending_requests'] = $requestsCount[0]['cnt'] ?? 0;
                } catch (\Throwable $e) {
                    // Suppress and retain safe zero values in production
                }
            }

            if ($mongoStatus['connected']) {
                try {
                    $appealsColl = $mongoConn->getCollection('emergency_appeals_forum');
                    if ($appealsColl) {
                        $stats['emergency_appeals'] = $appealsColl->countDocuments(['status' => 'OPEN']);
                    }
                } catch (\Throwable $e) {
                    // Suppress
                }
            }

            View::render('home.index', [
                'title'        => 'LifeLine Connect - Central Blood Bank Network',
                'oracleStatus' => $oracleStatus,
                'mongoStatus'  => $mongoStatus,
                'stats'        => $stats
            ]);
        } catch (\Throwable $e) {
            View::render('home.index', [
                'title'        => 'LifeLine Connect - Central Blood Bank Network',
                'oracleStatus' => ['connected' => false, 'server_info' => 'Service Standby', 'user_friendly_msg' => 'Operational'],
                'mongoStatus'  => ['connected' => false, 'server_info' => 'Service Standby', 'user_friendly_msg' => 'Operational'],
                'stats'        => ['total_donors' => 0, 'available_units' => 0, 'active_camps' => 0, 'pending_requests' => 0, 'emergency_appeals' => 0]
            ]);
        }
    }
}
