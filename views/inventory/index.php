<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-boxes-stacked text-danger me-2"></i> Blood Inventory & Expiry Management</h3>
            <p class="text-secondary small mb-0">Track tested blood unit batches, group balances, and 35-day whole blood shelf-life alerts.</p>
        </div>
        <div>
            <button class="btn btn-outline-danger fw-bold rounded-pill px-4 shadow-sm me-2" onclick="window.showToast('warning', 'Expiry Scan', 'Scanning storage racks for units expiring within 14 days.');">
                <i class="fa-solid fa-triangle-exclamation me-1"></i> Expiry Alert Scan
            </button>
            <button class="btn btn-danger fw-bold rounded-pill px-4 shadow-sm" onclick="window.showToast('info', 'Unit Intake', 'Please scan barcoded unit bag and enter laboratory test clearance.');">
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
            foreach ($groupStats as $stat) {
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
                    <?php if (empty($inventory)): ?>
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
                        <?php foreach ($inventory as $item): ?>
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
