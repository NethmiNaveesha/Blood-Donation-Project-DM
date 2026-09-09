<?php
namespace App\Controllers;

use App\Database\OracleConnection;
use App\Helpers\View;
use App\Helpers\Session;

class HospitalController {
    public function index(): void {
        try {
            $oracleConn = OracleConnection::getInstance();
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $oracleConn->getStatus()['connected']) {
                $action = $_POST['action'] ?? '';

                if ($action === 'submit_request') {
                    $sql = "INSERT INTO blood_requests (hospital_id, blood_group_needed, units_requested, urgency_level, required_by_date, status) 
                            VALUES (:hospital_id, :blood_group_needed, :units_requested, :urgency_level, TO_DATE(:required_by_date, 'YYYY-MM-DD'), 'PENDING')";
                    $bindings = [
                        'hospital_id' => $_POST['hospital_id'],
                        'blood_group_needed' => $_POST['blood_group_needed'],
                        'units_requested' => $_POST['units_requested'],
                        'urgency_level' => $_POST['urgency_level'],
                        'required_by_date' => $_POST['required_by_date']
                    ];
                    if ($oracleConn->execute($sql, $bindings)) {
                        Session::setToast('success', 'Request Submitted', 'Priority blood supply request has been queued.');
                    } else {
                        Session::setToast('danger', 'Error', 'Failed to submit request.');
                    }
                    header('Location: index.php?route=hospital');
                    exit;

                } elseif ($action === 'register_hospital') {
                    $sql = "INSERT INTO hospitals (hospital_name, registration_no, city, district, contact_no, emergency_hotline, email) 
                            VALUES (:hospital_name, :registration_no, :city, :district, :contact_no, :emergency_hotline, :email)";
                    $bindings = [
                        'hospital_name' => $_POST['hospital_name'],
                        'registration_no' => $_POST['registration_no'],
                        'city' => $_POST['city'],
                        'district' => $_POST['district'],
                        'contact_no' => $_POST['contact_no'],
                        'emergency_hotline' => $_POST['emergency_hotline'],
                        'email' => $_POST['email']
                    ];
                    if ($oracleConn->execute($sql, $bindings)) {
                        Session::setToast('success', 'Hospital Registered', 'Healthcare institution added to network.');
                    } else {
                        Session::setToast('danger', 'Error', 'Failed to register hospital.');
                    }
                    header('Location: index.php?route=hospital');
                    exit;

                } elseif ($action === 'dispatch_request') {
                    $requestId = $_POST['request_id'];
                    $dispatchedBy = 'System Admin'; // Hardcoded for now
                    
                    if ($oracleConn->getStatus()['driver'] === 'oci8') {
                        $params = [
                            'p_request_id'      => ['value' => $requestId, 'type' => SQLT_INT, 'length' => -1],
                            'p_dispatched_by'   => ['value' => $dispatchedBy, 'type' => SQLT_CHR, 'length' => -1],
                            'o_units_allocated' => ['value' => null, 'type' => SQLT_INT, 'length' => -1],
                            'o_status'          => ['value' => null, 'type' => SQLT_CHR, 'length' => 100],
                            'o_message'         => ['value' => null, 'type' => SQLT_CHR, 'length' => 500]
                        ];
                        $success = $oracleConn->executeProcedure('sp_fulfill_hospital_request', $params);
                        if ($success && isset($params['o_status']['value']) && $params['o_status']['value'] === 'SUCCESS') {
                            Session::setToast('success', 'Dispatched', $params['o_message']['value']);
                        } else {
                            $msg = $params['o_message']['value'] ?? 'Fulfillment failed or insufficient stock.';
                            Session::setToast('warning', 'Dispatch Note', $msg);
                        }
                    } else {
                        // Fallback simple UPDATE if not using OCI8 driver
                        $sql = "UPDATE blood_requests SET status = 'FULFILLED' WHERE request_id = :id";
                        if ($oracleConn->execute($sql, ['id' => $requestId])) {
                            Session::setToast('success', 'Dispatched', 'Request marked as fulfilled (Fallback mode).');
                        }
                    }
                    header('Location: index.php?route=hospital');
                    exit;
                }
            }
        } catch (\Throwable $e) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                Session::setToast('danger', 'Error', 'An unexpected error occurred.');
                header('Location: index.php?route=hospital');
                exit;
            }
        }

        View::render('hospital.index', [
            'title' => 'Hospitals & Blood Requests - LifeLine Connect'
        ]);
    }
}
