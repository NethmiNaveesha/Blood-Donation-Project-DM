<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-hospital text-danger me-2"></i> Hospital Requests & Blood Distribution</h3>
            <p class="text-secondary small mb-0">Emergency blood supply requests, priority-based unit allocation, and cold-chain dispatch tracking.</p>
        </div>
        <div>
            <button class="btn btn-danger fw-bold rounded-pill px-4 shadow-sm" onclick="window.showToast('warning', 'Emergency Portal', 'Please provide Hospital Registration ID and clinical urgency category.');">
                <i class="fa-solid fa-plus me-1"></i> Submit Emergency Request
            </button>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-uppercase text-secondary">
                        <th>Request ID</th>
                        <th>Hospital Name</th>
                        <th>Blood Group Needed</th>
                        <th>Units</th>
                        <th>Urgency Level</th>
                        <th>Request Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($requests)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-secondary">
                                <div class="py-4">
                                    <i class="fa-solid fa-truck-medical fa-3x text-muted mb-3 opacity-50"></i>
                                    <h6>No pending hospital requests at this time.</h6>
                                    <p class="small text-muted mb-0">All regional hospital blood supply requests are currently satisfied. New emergency requests will appear here.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($requests as $r): ?>
                            <tr>
                                <td class="fw-bold">#R<?= htmlspecialchars($r['request_id']) ?></td>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($r['hospital_name'] . ' (' . $r['city'] . ')') ?></td>
                                <td><span class="badge bg-danger fs-6"><?= htmlspecialchars($r['blood_group_needed']) ?></span></td>
                                <td class="fw-bold"><?= htmlspecialchars($r['units_requested']) ?></td>
                                <td>
                                    <?php if ($r['urgency_level'] === 'CRITICAL_EMERGENCY'): ?>
                                        <span class="badge bg-danger pulse-badge">CRITICAL</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle"><?= htmlspecialchars($r['urgency_level']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($r['request_date']) ?></td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= htmlspecialchars($r['status']) ?></span>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-danger fw-semibold rounded-pill px-3" onclick="window.showToast('success', 'Fulfillment Queue', 'Initiated automated priority dispatch for Request #R<?= htmlspecialchars($r['request_id']) ?>.');">
                                        <i class="fa-solid fa-truck-fast me-1"></i> Process & Dispatch
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
