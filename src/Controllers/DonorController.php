<?php
namespace App\Controllers;

use App\Database\OracleConnection;
use App\Helpers\View;

class DonorController {
    public function index(): void {
        $donors = [];
        try {
            $oracleConn = OracleConnection::getInstance();
            if ($oracleConn->getStatus()['connected']) {
                $donors = $oracleConn->query("SELECT * FROM donors ORDER BY created_at DESC");
            }
        } catch (\Throwable $e) {
            $donors = [];
        }

        View::render('donors.index', [
            'title'  => 'Voluntary Donor Registry - LifeLine Connect',
            'donors' => $donors
        ]);
    }
}
