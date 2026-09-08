<?php
namespace App\Controllers;

use App\Database\OracleConnection;
use App\Helpers\View;

class InventoryController {
    public function index(): void {
        $inventory = [];
        $groupStats = [];
        try {
            $oracleConn = OracleConnection::getInstance();
            if ($oracleConn->getStatus()['connected']) {
                $groupStats = $oracleConn->query("SELECT blood_group, COUNT(*) as units FROM blood_inventory WHERE status = 'AVAILABLE' GROUP BY blood_group ORDER BY blood_group");
                $inventory = $oracleConn->query("SELECT * FROM blood_inventory ORDER BY expiry_date ASC");
            }
        } catch (\Throwable $e) {
            $inventory = [];
            $groupStats = [];
        }

        View::render('inventory.index', [
            'title'      => 'Blood Inventory & Expiry Management - LifeLine Connect',
            'inventory'  => $inventory,
            'groupStats' => $groupStats
        ]);
    }
}
