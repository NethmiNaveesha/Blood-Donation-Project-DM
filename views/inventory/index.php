<?php
use App\Database\OracleConnection;

$inventory_data = [];
$groupStats_data = [];
$donors_data = [];
$camps_data = [];
$isExpiryScan = ($_GET['scan'] ?? '') === 'expiry';

try {
    $oracleConn = OracleConnection::getInstance();
    if ($oracleConn->getStatus()['connected']) {
        $groupStats_data = $oracleConn->query("SELECT blood_group, COUNT(*) as units FROM blood_inventory WHERE status = 'AVAILABLE' GROUP BY blood_group ORDER BY blood_group");
        
        if ($isExpiryScan) {
            $inventory_data = $oracleConn->query("SELECT * FROM blood_inventory WHERE expiry_date <= SYSDATE + 14 AND status = 'AVAILABLE' ORDER BY expiry_date ASC");
        } else {
            $inventory_data = $oracleConn->query("SELECT * FROM blood_inventory ORDER BY expiry_date ASC");
        }
        
        // Fetch donors and camps for the modal form
        $donors_data = $oracleConn->query("SELECT donor_id, first_name, last_name, blood_group FROM donors ORDER BY first_name ASC");
        $camps_data = $oracleConn->query("SELECT camp_id, camp_name FROM camps ORDER BY camp_date DESC");
    }
} catch (\Throwable $e) {
    $inventory_data = [];
    $groupStats_data = [];
}
?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-boxes-stacked text-danger me-2"></i> Blood Inventory & Expiry Management</h3>
            <p class="text-secondary small mb-0">Track tested blood unit batches, group balances, and 35-day whole blood shelf-life alerts.</p>
        </div>
        <div>
            <?php if ($isExpiryScan): ?>
                <a href="index.php?route=inventory" class="btn btn-secondary fw-bold rounded-pill px-4 shadow-sm me-2">
                    <i class="fa-solid fa-xmark me-1"></i> Clear Filter
                </a>
            <?php else: ?>
                <a href="index.php?route=inventory&scan=expiry" class="btn btn-outline-danger fw-bold rounded-pill px-4 shadow-sm me-2">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Expiry Alert Scan
                </a>
            <?php endif; ?>
            
            <button class="btn btn-danger fw-bold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#logUnitModal">
                <i class="fa-solid fa-plus me-1"></i> Log New Unit
            </button>
        </div>
    </div>

    <!-- Blood Group Stock Status Pills -->
    <div class="row g-3 mb-4">
        <?php
        $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        foreach ($bloodGroups as $bg):
            $units = 0;
            foreach ($groupStats_data as $stat) {
                if (($stat['blood_group'] ?? '') === $bg) {
                    $units = $stat['units'];
                    break;
                }
            }
        ?>
            <div class="col-6 col-sm-4 col-md-3 col-lg">
                <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                    <span class="fs-4 fw-extrabold text-danger"><?= $bg ?></span>
                    <h4 class="fw-bold my-1 text-dark"><?= $units ?></h4>
                    <span class="small text-secondary">Units</span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Units Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-uppercase text-secondary">
                        <th>Unit ID</th>
                        <th>Blood Group</th>
                        <th>Donor ID</th>
                        <th>Collection Date</th>
                        <th>Expiry Date</th>
                        <th>Volume</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($inventory_data)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-secondary">
                                <div class="py-4">
                                    <i class="fa-solid fa-box-open fa-3x text-muted mb-3 opacity-50"></i>
                                    <h6>Blood inventory is currently empty.</h6>
                                    <p class="small text-muted mb-0">Newly tested blood units will appear here upon clinical laboratory verification.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($inventory_data as $item): ?>
                            <tr>
                                <td class="fw-bold">#U<?= htmlspecialchars($item['unit_id']) ?></td>
                                <td><span class="badge bg-danger fs-6"><?= htmlspecialchars($item['blood_group']) ?></span></td>
                                <td>#D<?= htmlspecialchars($item['donor_id']) ?></td>
                                <td><?= htmlspecialchars($item['collection_date']) ?></td>
                                <td class="fw-semibold text-danger"><?= htmlspecialchars($item['expiry_date']) ?></td>
                                <td><?= htmlspecialchars($item['volume_ml'] ?? 450) ?> ml</td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle"><?= htmlspecialchars($item['status']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="logUnitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="index.php?route=inventory" method="POST">
                <input type="hidden" name="action" value="log_unit">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-plus text-danger me-2"></i> Log New Blood Unit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Donor</label>
                        <select name="donor_id" class="form-select" required>
                            <option value="">Select Donor...</option>
                            <?php foreach ($donors_data as $d): ?>
                                <option value="<?= htmlspecialchars($d['donor_id']) ?>"><?= htmlspecialchars($d['first_name'] . ' ' . $d['last_name'] . ' (' . $d['blood_group'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Camp (Optional)</label>
                        <select name="camp_id" class="form-select">
                            <option value="">In-house Donation</option>
                            <?php foreach ($camps_data as $c): ?>
                                <option value="<?= htmlspecialchars($c['camp_id']) ?>"><?= htmlspecialchars($c['camp_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Blood Group</label>
                            <select name="blood_group" class="form-select" required>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Volume (ml)</label>
                            <input type="number" name="volume_ml" class="form-control" value="450" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger fw-bold">Log Unit</button>
                </div>
            </form>
        </div>
    </div>
</div>
