<?php
namespace App\Controllers;

use App\Database\OracleConnection;
use App\Helpers\View;
use App\Helpers\Session;

class InventoryController {
    public function index(): void {
        try {
            $oracleConn = OracleConnection::getInstance();
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $oracleConn->getStatus()['connected']) {
                $action = $_POST['action'] ?? '';
                if ($action === 'log_unit') {
                    // Trigger trg_set_inventory_expiry will set expiry_date automatically if it runs.
                    // But if it requires NOT NULL, we provide it. Actually trigger overrides it anyway.
                    // Let's pass SYSDATE + 35 for safety.
                    $sql = "INSERT INTO blood_inventory (donor_id, camp_id, blood_group, collection_date, expiry_date, volume_ml, status) 
                            VALUES (:donor_id, :camp_id, SYSDATE, SYSDATE + 35, :volume_ml, 'AVAILABLE')";
                    
                    $bindings = [
                        'donor_id' => $_POST['donor_id'],
                        'camp_id' => !empty($_POST['camp_id']) ? $_POST['camp_id'] : null,
                        'blood_group' => $_POST['blood_group'],
                        'volume_ml' => $_POST['volume_ml']
                    ];
                    
                    $success = $oracleConn->execute($sql, $bindings);
                    
                    if ($success) {
                        Session::setToast('success', 'Unit Logged', 'New blood unit has been successfully registered to inventory.');
                    } else {
                        Session::setToast('danger', 'Error', 'Failed to log blood unit. Please verify inputs.');
                    }
                    header('Location: index.php?route=inventory');
                    exit;
                }
            }
        } catch (\Throwable $e) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                Session::setToast('danger', 'Error', 'An unexpected error occurred.');
                header('Location: index.php?route=inventory');
                exit;
            }
        }

        View::render('inventory.index', [
            'title'      => 'Blood Inventory & Expiry Management - LifeLine Connect'
        ]);
    }
}
