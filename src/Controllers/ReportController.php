<?php
namespace App\Controllers;

use App\Database\OracleConnection;
use App\Helpers\View;

class ReportController {
    public function index(): void {
        $reports = [
            'chart_data' => [],
            'report1'    => [],
            'report2'    => [],
            'report3'    => [],
            'report4'    => [],
            'report5'    => []
        ];

        try {
            $oracleConn = OracleConnection::getInstance();
            // ONLY fetch real data if database connection is TRUE
            if ($oracleConn->getStatus()['connected']) {
                // Chart Data (Real counts by blood group)
                $reports['chart_data'] = $oracleConn->query(
                    "SELECT blood_group, COUNT(*) as units FROM blood_inventory WHERE status = 'AVAILABLE' GROUP BY blood_group ORDER BY blood_group"
                );

                // Report 1: Units by Blood Group across Camps
                $reports['report1'] = $oracleConn->query(
                    "SELECT NVL(c.camp_name, 'Direct Hospital Intake') as camp_name, i.blood_group, COUNT(i.unit_id) as total_units, SUM(i.volume_ml) as total_volume 
                     FROM blood_inventory i 
                     LEFT JOIN camps c ON i.camp_id = c.camp_id 
                     GROUP BY c.camp_name, i.blood_group 
                     ORDER BY c.camp_name, i.blood_group"
                );

                // Report 2: Inventory Units Expiring within 14 Days
                $reports['report2'] = $oracleConn->query(
                    "SELECT unit_id, blood_group, collection_date, expiry_date, ROUND(expiry_date - SYSDATE) as days_remaining, storage_location 
                     FROM blood_inventory 
                     WHERE status = 'AVAILABLE' AND expiry_date <= SYSDATE + 14 
                     ORDER BY expiry_date ASC"
                );

                // Report 3: Individual Donor Health & Eligibility Summary
                $reports['report3'] = $oracleConn->query(
                    "SELECT d.donor_id, d.first_name, d.last_name, d.blood_group, d.weight_kg, d.last_donation_date, d.eligibility_status, COUNT(dh.donation_id) as total_donations 
                     FROM donors d 
                     LEFT JOIN donation_history dh ON d.donor_id = dh.donor_id 
                     GROUP BY d.donor_id, d.first_name, d.last_name, d.blood_group, d.weight_kg, d.last_donation_date, d.eligibility_status 
                     ORDER BY d.donor_id"
                );

                // Report 4: Hospital Request Demand-Supply Fulfillment
                $reports['report4'] = $oracleConn->query(
                    "SELECT h.hospital_name, r.blood_group_needed, SUM(r.units_requested) as total_demanded, SUM(r.units_fulfilled) as total_supplied, ROUND((SUM(r.units_fulfilled) / NULLIF(SUM(r.units_requested), 0)) * 100, 1) as fulfillment_pct 
                     FROM blood_requests r 
                     JOIN hospitals h ON r.hospital_id = h.hospital_id 
                     GROUP BY h.hospital_name, r.blood_group_needed 
                     ORDER BY h.hospital_name"
                );

                // Report 5: Camp Performance vs Target Collection
                $reports['report5'] = $oracleConn->query(
                    "SELECT c.camp_id, c.camp_name, v.city, c.target_units, COUNT(i.unit_id) as actual_units, ROUND((COUNT(i.unit_id) / NULLIF(c.target_units, 0)) * 100, 1) as achievement_rate 
                     FROM camps c 
                     JOIN venues v ON c.venue_id = v.venue_id 
                     LEFT JOIN blood_inventory i ON c.camp_id = i.camp_id 
                     GROUP BY c.camp_id, c.camp_name, v.city, c.target_units 
                     ORDER BY c.camp_name"
                );
            }
        } catch (\Throwable $e) {
            // Keep empty arrays if connection is not ready
        }

        View::render('reports.index', [
            'title'   => 'Business Intelligence Analytics - LifeLine Connect',
            'reports' => $reports
        ]);
    }
}
