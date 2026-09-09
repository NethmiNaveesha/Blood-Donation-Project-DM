<?php
use App\Database\OracleConnection;

$camps_data = [];
$venues_data = [];
try {
    $oracleConn = OracleConnection::getInstance();
    if ($oracleConn->getStatus()['connected']) {
        $camps_data = $oracleConn->query("SELECT c.*, v.venue_name, v.city FROM camps c LEFT JOIN venues v ON c.venue_id = v.venue_id ORDER BY c.camp_date DESC");
        $venues_data = $oracleConn->query("SELECT * FROM venues ORDER BY venue_name ASC");
    }
} catch (\Throwable $e) {
    $camps_data = [];
    $venues_data = [];
}
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-tent text-danger me-2"></i> Blood Donation Camps & Venues</h3>
            <p class="text-secondary small mb-0">Schedule regional mobile blood drives, assign clinical staff, and monitor target collection units.</p>
        </div>
        <div>
            <button class="btn btn-danger fw-bold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#scheduleCampModal">
                <i class="fa-solid fa-plus me-1"></i> Schedule New Camp
            </button>
        </div>
    </div>

    <!-- Camps Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-uppercase text-secondary">
                        <th>Camp ID</th>
                        <th>Camp Name</th>
                        <th>Venue & City</th>
                        <th>Date & Time</th>
                        <th>Organizer</th>
                        <th>Target Units</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($camps_data)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-secondary">
                                <div class="py-4">
                                    <i class="fa-solid fa-calendar-xmark fa-3x text-muted mb-3 opacity-50"></i>
                                    <h6>No blood donation camps scheduled at this time.</h6>
                                    <p class="small text-muted mb-3">Upcoming mobile blood donation campaigns organized by regional committees will appear here.</p>
                                    <button class="btn btn-sm btn-outline-danger fw-semibold rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#scheduleCampModal">
                                        <i class="fa-solid fa-plus me-1"></i> Schedule First Camp
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($camps_data as $c): ?>
                            <tr>
                                <td class="fw-bold">#C<?= htmlspecialchars($c['camp_id']) ?></td>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($c['camp_name']) ?></td>
                                <td><?= htmlspecialchars($c['venue_name'] . ' (' . $c['city'] . ')') ?></td>
                                <td><?= htmlspecialchars($c['camp_date']) ?></td>
                                <td><?= htmlspecialchars($c['organizer_name']) ?></td>
                                <td><span class="badge bg-info-subtle text-info border border-info-subtle"><?= htmlspecialchars($c['target_units']) ?> Units</span></td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= htmlspecialchars($c['status']) ?></span>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-light border" title="View Details" onclick="window.showToast('info', 'Camp Details', 'Displaying allocation roster for #C<?= htmlspecialchars($c['camp_id']) ?>');">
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
<div class="modal fade" id="scheduleCampModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="index.php?route=camps" method="POST">
                <input type="hidden" name="action" value="schedule_camp">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-tent text-danger me-2"></i> Schedule New Camp</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Camp Name</label>
                        <input type="text" name="camp_name" class="form-control" required placeholder="e.g. Annual Blood Drive 2026">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Venue</label>
                        <select name="venue_id" class="form-select" required>
                            <option value="">Select Venue...</option>
                            <?php foreach ($venues_data as $v): ?>
                                <option value="<?= htmlspecialchars($v['venue_id']) ?>"><?= htmlspecialchars($v['venue_name'] . ' (' . $v['city'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Date</label>
                            <input type="date" name="camp_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Target Units</label>
                            <input type="number" name="target_units" class="form-control" required placeholder="e.g. 100">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Organizer Name</label>
                        <input type="text" name="organizer_name" class="form-control" required placeholder="e.g. Lions Club">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Contact Number</label>
                        <input type="text" name="contact_number" class="form-control" required placeholder="07XXXXXXXX">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger fw-bold">Schedule Camp</button>
                </div>
            </form>
        </div>
    </div>
</div>
