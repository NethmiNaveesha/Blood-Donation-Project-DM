<?php
namespace App\Controllers;

use App\Database\OracleConnection;
use App\Helpers\View;

class HospitalController {
    public function index(): void {
        $requests = [];
        try {
            $oracleConn = OracleConnection::getInstance();
            if ($oracleConn->getStatus()['connected']) {
                $requests = $oracleConn->query("SELECT r.*, h.hospital_name, h.city FROM blood_requests r JOIN hospitals h ON r.hospital_id = h.hospital_id ORDER BY r.request_date DESC");
            }
        } catch (\Throwable $e) {
            $requests = [];
        }

        View::render('hospital.index', [
            'title'    => 'Hospital Blood Supply Requests - LifeLine Connect',
            'requests' => $requests
        ]);
    }
}
