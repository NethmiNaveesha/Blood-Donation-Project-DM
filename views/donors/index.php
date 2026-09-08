<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-users text-danger me-2"></i> Voluntary Donor Registry</h3>
            <p class="text-secondary small mb-0">Manage donor profiles, health eligibility records, and mandatory donation intervals.</p>
        </div>
        <div>
            <button class="btn btn-danger fw-bold rounded-pill px-4 shadow-sm" onclick="window.showToast('info', 'Registration Portal', 'Please complete the donor health assessment questionnaire.');">
                <i class="fa-solid fa-plus me-1"></i> Register New Donor
            </button>
        </div>
    </div>

    <!-- Donors Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-uppercase text-secondary">
                        <th>Donor ID</th>
                        <th>Full Name</th>
                        <th>NIC / Passport</th>
                        <th>Blood Group</th>
                        <th>Gender</th>
                        <th>Weight</th>
                        <th>Last Donation</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($donors)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5 text-secondary">
                                <div class="py-4">
                                    <i class="fa-solid fa-users-slash fa-3x text-muted mb-3 opacity-50"></i>
                                    <h6>No voluntary donor records currently registered.</h6>
                                    <p class="small text-muted mb-3">Donor records will automatically appear here once intake questionnaires are submitted.</p>
                                    <button class="btn btn-sm btn-outline-danger fw-semibold rounded-pill px-3" onclick="window.showToast('info', 'Registration Portal', 'Please complete the donor health assessment questionnaire.');">
                                        <i class="fa-solid fa-plus me-1"></i> Register First Donor
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($donors as $d): ?>
                            <tr>
                                <td class="fw-bold">#D<?= htmlspecialchars($d['donor_id']) ?></td>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($d['first_name'] . ' ' . $d['last_name']) ?></td>
                                <td><?= htmlspecialchars($d['nic_passport']) ?></td>
                                <td><span class="badge bg-danger fs-6"><?= htmlspecialchars($d['blood_group']) ?></span></td>
                                <td><?= htmlspecialchars($d['gender']) ?></td>
                                <td><?= htmlspecialchars($d['weight_kg']) ?> kg</td>
                                <td><?= htmlspecialchars($d['last_donation_date'] ?? 'Never') ?></td>
                                <td>
                                    <?php if ($d['eligibility_status'] === 'ELIGIBLE'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">ELIGIBLE</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">DEFERRED</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-light border" title="View Dossier" onclick="window.showToast('info', 'Donor Dossier', 'Opening medical history for #D<?= htmlspecialchars($d['donor_id']) ?>');">
                                        <i class="fa-solid fa-eye text-secondary"></i>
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
