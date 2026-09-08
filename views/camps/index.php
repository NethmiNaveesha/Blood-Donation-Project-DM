<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-tent text-danger me-2"></i> Blood Donation Camps & Venues</h3>
            <p class="text-secondary small mb-0">Schedule regional mobile blood drives, assign clinical staff, and monitor target collection units.</p>
        </div>
        <div>
            <button class="btn btn-danger fw-bold rounded-pill px-4 shadow-sm" onclick="window.showToast('info', 'Camp Scheduling', 'Please provide venue booking confirmation and medical team roster.');">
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
                    <?php if (empty($camps)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-secondary">
                                <div class="py-4">
                                    <i class="fa-solid fa-calendar-xmark fa-3x text-muted mb-3 opacity-50"></i>
                                    <h6>No blood donation camps scheduled at this time.</h6>
                                    <p class="small text-muted mb-3">Upcoming mobile blood donation campaigns organized by regional committees will appear here.</p>
                                    <button class="btn btn-sm btn-outline-danger fw-semibold rounded-pill px-3" onclick="window.showToast('info', 'Camp Scheduling', 'Please provide venue booking confirmation and medical team roster.');">
                                        <i class="fa-solid fa-plus me-1"></i> Schedule First Camp
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($camps as $c): ?>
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
