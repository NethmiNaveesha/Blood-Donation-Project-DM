<?php
use App\Database\OracleConnection;

$hospitals_data = [];
$requests_data = [];
try {
    $oracleConn = OracleConnection::getInstance();
    if ($oracleConn->getStatus()['connected']) {
        $hospitals_data = $oracleConn->query("SELECT * FROM hospitals ORDER BY hospital_id ASC");
        $requests_data = $oracleConn->query("SELECT r.*, h.hospital_name, h.city FROM blood_requests r JOIN hospitals h ON r.hospital_id = h.hospital_id ORDER BY r.request_date DESC");
    }
} catch (\Throwable $e) {
    $hospitals_data = [];
    $requests_data = [];
}

$totalHospitals   = count($hospitals_data);
$totalRequests    = count($requests_data);
$criticalRequests = count(array_filter($requests_data, fn($r) => ($r['urgency_level'] ?? '') === 'CRITICAL_EMERGENCY'));
$districtsList    = array_filter(array_column($hospitals_data, 'district'));
$totalDistricts   = count(array_unique($districtsList));
?>

<div class="container">
    <!-- Page Header & Action Bar -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-hospital text-danger me-2"></i> Hospitals & Blood Requests</h3>
            <p class="text-secondary small mb-0">Registered healthcare facilities, emergency blood supply requests, and cold-chain priority dispatch.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-danger fw-bold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#registerHospitalModal">
                <i class="fa-solid fa-plus me-1"></i> Register Hospital
            </button>
            <button class="btn btn-danger fw-bold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#submitRequestModal">
                <i class="fa-solid fa-truck-medical me-1"></i> Submit Emergency Request
            </button>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 stat-card stat-red">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase text-secondary fw-semibold small">Network Hospitals</div>
                        <h3 class="fw-bold mb-0 text-danger"><?= number_format($totalHospitals) ?></h3>
                    </div>
                    <div class="stat-icon-wrapper bg-danger-subtle text-danger">
                        <i class="fa-solid fa-hospital-user fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 stat-card stat-orange">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase text-secondary fw-semibold small">Active Requests</div>
                        <h3 class="fw-bold mb-0 text-warning-emphasis"><?= number_format($totalRequests) ?></h3>
                    </div>
                    <div class="stat-icon-wrapper bg-warning-subtle text-warning">
                        <i class="fa-solid fa-truck-medical fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 stat-card stat-burgundy">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase text-secondary fw-semibold small">Critical Urgencies</div>
                        <h3 class="fw-bold mb-0 text-danger"><?= number_format($criticalRequests) ?></h3>
                    </div>
                    <div class="stat-icon-wrapper bg-danger-subtle text-danger">
                        <i class="fa-solid fa-bell fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 stat-card stat-green">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase text-secondary fw-semibold small">Districts Covered</div>
                        <h3 class="fw-bold mb-0 text-success"><?= number_format($totalDistricts) ?></h3>
                    </div>
                    <div class="stat-icon-wrapper bg-success-subtle text-success">
                        <i class="fa-solid fa-map-pin fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 1. Registered Hospitals Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-hospital text-danger me-2"></i> Registered Partner Hospitals
            </h5>
            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">
                <i class="fa-solid fa-database me-1"></i> <?= $totalHospitals ?> Institutions
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-secondary">
                            <th>ID</th>
                            <th>Hospital Name</th>
                            <th>Reg No</th>
                            <th>City & District</th>
                            <th>Emergency Hotline</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($hospitals_data)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-secondary">
                                    <div class="py-4">
                                        <i class="fa-solid fa-hospital-slash fa-3x text-muted mb-3 opacity-50"></i>
                                        <h6>No registered hospital records found.</h6>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($hospitals_data as $h): ?>
                                <tr>
                                    <td class="fw-bold">#H<?= htmlspecialchars($h['hospital_id']) ?></td>
                                    <td class="fw-semibold text-dark"><?= htmlspecialchars($h['hospital_name']) ?></td>
                                    <td><span class="badge bg-light text-secondary border font-monospace"><?= htmlspecialchars($h['registration_no']) ?></span></td>
                                    <td><?= htmlspecialchars($h['city']) ?> <small class="text-secondary">(<?= htmlspecialchars($h['district']) ?>)</small></td>
                                    <td><span class="text-danger fw-bold small"><i class="fa-solid fa-phone-volume me-1"></i><?= htmlspecialchars($h['emergency_hotline']) ?></span></td>
                                    <td><span class="badge bg-success-subtle text-success border border-success-subtle">Verified</span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 2. Requests Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-truck-medical text-danger me-2"></i> Hospital Requests Queue
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-secondary">
                            <th>Request ID</th>
                            <th>Hospital</th>
                            <th>Blood Group</th>
                            <th>Units</th>
                            <th>Urgency</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($requests_data)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-secondary">
                                    <div class="py-4">
                                        <i class="fa-solid fa-truck-medical fa-3x text-muted mb-3 opacity-50"></i>
                                        <h6>No pending requests.</h6>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($requests_data as $r): ?>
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
                                    <td><?= htmlspecialchars(date('M d', strtotime($r['request_date']))) ?></td>
                                    <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= htmlspecialchars($r['status']) ?></span></td>
                                    <td class="text-end">
                                        <?php if ($r['status'] !== 'FULFILLED'): ?>
                                        <form action="index.php?route=hospital" method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="dispatch_request">
                                            <input type="hidden" name="request_id" value="<?= htmlspecialchars($r['request_id']) ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold rounded-pill px-3">
                                                <i class="fa-solid fa-truck-fast me-1"></i> Dispatch
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Register Hospital -->
<div class="modal fade" id="registerHospitalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="index.php?route=hospital" method="POST">
                <input type="hidden" name="action" value="register_hospital">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-hospital-user text-danger me-2"></i> Register Partner Hospital</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Hospital Name</label>
                        <input type="text" name="hospital_name" class="form-control" required placeholder="e.g. National Hospital Colombo">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Registration No</label>
                        <input type="text" name="registration_no" class="form-control" required placeholder="e.g. MOH/REG/001">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">City</label>
                            <input type="text" name="city" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">District</label>
                            <input type="text" name="district" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">General Contact No</label>
                            <input type="text" name="contact_no" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Emergency Hotline</label>
                            <input type="text" name="emergency_hotline" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger fw-bold">Register Hospital</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Submit Emergency Request -->
<div class="modal fade" id="submitRequestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="index.php?route=hospital" method="POST">
                <input type="hidden" name="action" value="submit_request">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-truck-medical text-danger me-2"></i> Submit Emergency Blood Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Requesting Hospital</label>
                        <select name="hospital_id" class="form-select" required>
                            <option value="">Select Hospital...</option>
                            <?php foreach ($hospitals_data as $h): ?>
                                <option value="<?= htmlspecialchars($h['hospital_id']) ?>"><?= htmlspecialchars($h['hospital_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Blood Group Needed</label>
                            <select name="blood_group_needed" class="form-select" required>
                                <option value="O-">O- (Universal)</option>
                                <option value="O+">O+</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Units Requested</label>
                            <input type="number" name="units_requested" class="form-control" required min="1" value="2">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Urgency Level</label>
                        <select name="urgency_level" class="form-select" required>
                            <option value="NORMAL">NORMAL (Ward Stock)</option>
                            <option value="URGENT">URGENT (24 Hours)</option>
                            <option value="CRITICAL_EMERGENCY">CRITICAL EMERGENCY (Trauma)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Required By Date</label>
                        <input type="date" name="required_by_date" class="form-control" required value="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger fw-bold">Transmit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
