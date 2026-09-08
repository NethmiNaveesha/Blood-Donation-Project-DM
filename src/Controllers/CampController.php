<?php
namespace App\Controllers;

use App\Database\OracleConnection;
use App\Helpers\View;

class CampController {
    public function index(): void {
        $camps = [];
        try {
            $oracleConn = OracleConnection::getInstance();
            if ($oracleConn->getStatus()['connected']) {
                $camps = $oracleConn->query("SELECT c.*, v.venue_name, v.city FROM camps c LEFT JOIN venues v ON c.venue_id = v.venue_id ORDER BY c.camp_date DESC");
            }
        } catch (\Throwable $e) {
            $camps = [];
        }

        View::render('camps.index', [
            'title' => 'Blood Donation Camps & Venues - LifeLine Connect',
            'camps' => $camps
        ]);
    }
}
