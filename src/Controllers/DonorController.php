<?php
namespace App\Controllers;

use App\Database\OracleConnection;
use App\Helpers\View;
use App\Helpers\Session;

class DonorController {
    public function index(): void {
        try {
            $oracleConn = OracleConnection::getInstance();
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $oracleConn->getStatus()['connected']) {
                $action = $_POST['action'] ?? '';
                if ($action === 'register_donor') {
                    $sql = "INSERT INTO donors (first_name, last_name, nic_passport, gender, dob, blood_group, contact_no, email, city, weight_kg) 
                            VALUES (:first_name, :last_name, :nic_passport, :gender, TO_DATE(:dob, 'YYYY-MM-DD'), :blood_group, :contact_no, :email, :city, :weight_kg)";
                    
                    $bindings = [
                        'first_name' => $_POST['first_name'],
                        'last_name' => $_POST['last_name'],
                        'nic_passport' => $_POST['nic_passport'],
                        'gender' => $_POST['gender'],
                        'dob' => $_POST['dob'],
                        'blood_group' => $_POST['blood_group'],
                        'contact_no' => $_POST['contact_no'],
                        'email' => $_POST['email'],
                        'city' => $_POST['city'],
                        'weight_kg' => $_POST['weight_kg']
                    ];
                    
                    $success = $oracleConn->execute($sql, $bindings);
                    
                    if ($success) {
                        Session::setToast('success', 'Donor Registered', 'New voluntary donor successfully added.');
                    } else {
                        Session::setToast('danger', 'Error', 'Failed to register donor. Please check inputs.');
                    }
                    header('Location: index.php?route=donors');
                    exit;
                }
            }
        } catch (\Throwable $e) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                Session::setToast('danger', 'Error', 'An unexpected error occurred.');
                header('Location: index.php?route=donors');
                exit;
            }
        }

        View::render('donors.index', [
            'title'  => 'Voluntary Donor Registry - LifeLine Connect'
        ]);
    }
}
