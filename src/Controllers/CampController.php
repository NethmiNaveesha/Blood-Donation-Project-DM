<?php
namespace App\Controllers;

use App\Database\OracleConnection;
use App\Helpers\View;
use App\Helpers\Session;

class CampController {
    public function index(): void {
        try {
            $oracleConn = OracleConnection::getInstance();
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $oracleConn->getStatus()['connected']) {
                $action = $_POST['action'] ?? '';
                if ($action === 'schedule_camp') {
                    // Simple Oracle DATE format conversion for date fields
                    // The schema expects DATE (e.g. TO_DATE(?, 'YYYY-MM-DD'))
                    
                    $sql = "INSERT INTO camps (camp_name, venue_id, camp_date, organizer_name, contact_number, target_units, status) 
                            VALUES (:camp_name, :venue_id, TO_DATE(:camp_date, 'YYYY-MM-DD'), :organizer_name, :contact_number, :target_units, 'SCHEDULED')";
                    
                    $bindings = [
                        'camp_name' => $_POST['camp_name'],
                        'venue_id' => $_POST['venue_id'],
                        'camp_date' => $_POST['camp_date'],
                        'organizer_name' => $_POST['organizer_name'],
                        'contact_number' => $_POST['contact_number'],
                        'target_units' => $_POST['target_units']
                    ];
                    
                    $success = $oracleConn->execute($sql, $bindings);
                    
                    if ($success) {
                        Session::setToast('success', 'Camp Scheduled', 'New blood donation camp successfully registered.');
                    } else {
                        Session::setToast('danger', 'Error', 'Failed to schedule camp. Please verify inputs.');
                    }
                    header('Location: index.php?route=camps');
                    exit;
                }
            }
        } catch (\Throwable $e) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                Session::setToast('danger', 'Error', 'An unexpected error occurred.');
                header('Location: index.php?route=camps');
                exit;
            }
        }

        View::render('camps.index', [
            'title' => 'Blood Donation Camps & Venues - LifeLine Connect'
        ]);
    }
}
