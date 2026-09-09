<?php
use App\Database\OracleConnection;

$donors_data = [];
try {
    $oracleConn = OracleConnection::getInstance();
    if ($oracleConn->getStatus()['connected']) {
        $donors_data = $oracleConn->query("SELECT * FROM donors ORDER BY created_at DESC");
    }
} catch (\Throwable $e) {
    $donors_data = [];
}
?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-users text-danger me-2"></i> Voluntary Donor Registry</h3>
            <p class="text-secondary small mb-0">Manage donor profiles, health eligibility records, and mandatory donation intervals.</p>
        </div>
        <div>
            <button class="btn btn-danger fw-bold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#registerDonorModal">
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
                    <?php if (empty($donors_data)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5 text-secondary">
                                <div class="py-4">
                                    <i class="fa-solid fa-users-slash fa-3x text-muted mb-3 opacity-50"></i>
                                    <h6>No voluntary donor records currently registered.</h6>
                                    <p class="small text-muted mb-3">Donor records will automatically appear here once intake questionnaires are submitted.</p>
                                    <button class="btn btn-sm btn-outline-danger fw-semibold rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#registerDonorModal">
                                        <i class="fa-solid fa-plus me-1"></i> Register First Donor
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($donors_data as $d): ?>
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

<!-- Modal -->
<div class="modal fade" id="registerDonorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="index.php?route=donors" method="POST">
                <input type="hidden" name="action" value="register_donor">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-user-plus text-danger me-2"></i> Register New Donor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">First Name</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Last Name</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">NIC / Passport</label>
                            <input type="text" name="nic_passport" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Date of Birth</label>
                            <input type="date" name="dob" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Gender</label>
                            <select name="gender" class="form-select" required>
                                <option value="MALE">MALE</option>
                                <option value="FEMALE">FEMALE</option>
                                <option value="OTHER">OTHER</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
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
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Weight (kg)</label>
                            <input type="number" step="0.1" name="weight_kg" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Contact No</label>
                            <input type="text" name="contact_no" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">City</label>
                            <input type="text" name="city" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger fw-bold">Register Donor</button>
                </div>
            </form>
        </div>
    </div>
</div>
