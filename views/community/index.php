<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-comments text-success me-2"></i> Community Engagement & Emergency Appeals</h3>
            <p class="text-secondary small mb-0">High-priority regional blood appeals, voluntary donor experience ratings, and awareness media.</p>
        </div>
        <div>
            <button class="btn btn-danger fw-bold rounded-pill px-4 shadow-sm me-2" onclick="window.showToast('warning', 'Emergency Appeal', 'Please enter urgent patient details and required blood group.');">
                <i class="fa-solid fa-bullhorn me-1"></i> Post Emergency Appeal
            </button>
            <button class="btn btn-outline-success fw-bold rounded-pill px-4 shadow-sm" onclick="window.showToast('info', 'Donor Feedback', 'Thank you for sharing your blood donation experience!');">
                <i class="fa-solid fa-star me-1"></i> Submit Camp Review
            </button>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Emergency Appeals Column -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-bell text-danger me-2"></i> Live Emergency Blood Appeals</h5>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">Priority Feed</span>
                </div>
                <div class="card-body px-4">
                    <?php if (empty($appeals)): ?>
                        <div class="text-center py-5 text-secondary">
                            <div class="py-4">
                                <i class="fa-solid fa-bullhorn fa-3x text-muted mb-3 opacity-50"></i>
                                <h6>No emergency blood appeals currently active.</h6>
                                <p class="small text-muted mb-0">Live priority blood appeals broadcasted by regional hospitals will automatically appear here.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($appeals as $appeal): ?>
                            <?php
                                $bGroup = $appeal['required_blood_group'] ?? 'URGENT';
                                $urgency = $appeal['urgency'] ?? 'NORMAL';
                                $threads = $appeal['discussion_threads'] ?? [];
                                $threadCount = is_array($threads) || $threads instanceof \Countable ? count($threads) : 0;
                            ?>
                            <div class="border border-danger-subtle bg-danger-subtle bg-opacity-10 rounded-3 p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <span class="badge bg-danger fs-6 me-2"><?= htmlspecialchars($bGroup) ?> NEEDED</span>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle"><?= htmlspecialchars($urgency) ?></span>
                                    </div>
                                    <small class="text-secondary">
                                        <?= isset($appeal['posted_date']) ? (is_object($appeal['posted_date']) && method_exists($appeal['posted_date'], 'toDateTime') ? $appeal['posted_date']->toDateTime()->format('M d, H:i') : 'Recently') : 'Active' ?>
                                    </small>
                                </div>
                                <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($appeal['title'] ?? 'Urgent Blood Appeal') ?></h6>
                                <p class="small text-secondary mb-2">
                                    <?= htmlspecialchars($appeal['description'] ?? '') ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center small">
                                    <span class="text-muted"><i class="fa-solid fa-phone text-danger me-1"></i> Contact: <?= htmlspecialchars($appeal['contact_number'] ?? 'N/A') ?></span>
                                    <span class="badge bg-light text-dark border"><?= $threadCount ?> Replies</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Donor Reviews & Top-Rated Camps -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-award text-warning me-2"></i> Highest-Rated Donation Venues</h5>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">Verified Ratings</span>
                </div>
                <div class="card-body px-4">
                    <p class="small text-secondary">Ranked based on verified voluntary donor feedback from the database:</p>

                    <?php if (empty($topRatedCamps)): ?>
                        <div class="text-center py-5 text-secondary">
                            <div class="py-4">
                                <i class="fa-solid fa-star-half-stroke fa-3x text-muted mb-3 opacity-50"></i>
                                <h6>No venue ratings available yet.</h6>
                                <p class="small text-muted mb-0">Ratings and reviews submitted by donors will automatically calculate top-rated locations here.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($topRatedCamps as $camp): ?>
                            <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 mb-2">
                                <div>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($camp['venue_name'] ?? ('Camp #' . ($camp['_id'] ?? ''))) ?></div>
                                    <div class="small text-muted"><?= htmlspecialchars($camp['total_reviews'] ?? 0) ?> verified reviews</div>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-warning text-dark fs-6">
                                        <i class="fa-solid fa-star me-1"></i> <?= number_format((float)($camp['average_rating'] ?? 0), 1) ?> / 5
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <div class="p-3 bg-success-subtle bg-opacity-25 rounded-3 border border-success-subtle small text-success-emphasis mt-3">
                        <i class="fa-solid fa-shield-halved me-1"></i> <strong>Quality Assurance Standard:</strong> Community ratings actively assist regional health directors in allocating future mobile units to top-rated facilities.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
