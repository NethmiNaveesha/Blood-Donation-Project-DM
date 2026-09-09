<?php
use App\Database\MongoConnection;

$appeals_data = [];
$topRatedCamps_data = [];

try {
    $mongoConn = MongoConnection::getInstance();
    $status = $mongoConn->getStatus();
    
    if ($status['connected']) {
        $appealsColl = $mongoConn->getCollection('emergency_appeals_forum');
        if ($appealsColl) {
            $cursor = $appealsColl->find([], ['sort' => ['posted_date' => -1], 'limit' => 10]);
            $appeals_data = iterator_to_array($cursor);
        }

        $reviewsColl = $mongoConn->getCollection('donor_feedback_reviews');
        if ($reviewsColl) {
            $pipeline = [
                [
                    '$group' => [
                        '_id'            => '$camp_id',
                        'venue_name'     => ['$first' => '$venue_name'],
                        'average_rating' => ['$avg' => '$rating'],
                        'total_reviews'  => ['$sum' => 1]
                    ]
                ],
                ['$sort' => ['average_rating' => -1]],
                ['$limit' => 5]
            ];
            $aggCursor = $reviewsColl->aggregate($pipeline);
            $topRatedCamps_data = iterator_to_array($aggCursor);
        }
    }
} catch (\Throwable $e) {
    $appeals_data = [];
    $topRatedCamps_data = [];
}
?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-comments text-success me-2"></i> Community Engagement & Emergency Appeals</h3>
            <p class="text-secondary small mb-0">High-priority regional blood appeals, voluntary donor experience ratings, and awareness media.</p>
        </div>
        <div>
            <button class="btn btn-danger fw-bold rounded-pill px-4 shadow-sm me-2" data-bs-toggle="modal" data-bs-target="#postAppealModal">
                <i class="fa-solid fa-bullhorn me-1"></i> Post Emergency Appeal
            </button>
            <button class="btn btn-outline-success fw-bold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#submitReviewModal">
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
                    <?php if (empty($appeals_data)): ?>
                        <div class="text-center py-5 text-secondary">
                            <div class="py-4">
                                <i class="fa-solid fa-bullhorn fa-3x text-muted mb-3 opacity-50"></i>
                                <h6>No emergency blood appeals currently active.</h6>
                                <p class="small text-muted mb-0">Live priority blood appeals broadcasted by regional hospitals will automatically appear here.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($appeals_data as $appeal): ?>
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

                    <?php if (empty($topRatedCamps_data)): ?>
                        <div class="text-center py-5 text-secondary">
                            <div class="py-4">
                                <i class="fa-solid fa-star-half-stroke fa-3x text-muted mb-3 opacity-50"></i>
                                <h6>No venue ratings available yet.</h6>
                                <p class="small text-muted mb-0">Ratings and reviews submitted by donors will automatically calculate top-rated locations here.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($topRatedCamps_data as $camp): ?>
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

<!-- Modals -->
<div class="modal fade" id="postAppealModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="index.php?route=community" method="POST">
                <input type="hidden" name="action" value="post_appeal">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-bullhorn text-danger me-2"></i> Post Emergency Appeal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. Urgent Blood needed for surgery">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3" required placeholder="Provide patient and hospital details..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Blood Group Needed</label>
                            <select name="required_blood_group" class="form-select" required>
                                <option value="">Select...</option>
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
                            <label class="form-label fw-bold">Urgency Level</label>
                            <select name="urgency" class="form-select" required>
                                <option value="HIGH">HIGH</option>
                                <option value="CRITICAL">CRITICAL</option>
                                <option value="NORMAL">NORMAL</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Contact Number</label>
                        <input type="text" name="contact_number" class="form-control" required placeholder="07XXXXXXXX">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger fw-bold">Post Appeal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="submitReviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="index.php?route=community" method="POST">
                <input type="hidden" name="action" value="submit_review">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-star text-success me-2"></i> Submit Camp Review</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Camp ID</label>
                        <input type="number" name="camp_id" class="form-control" required placeholder="e.g. 1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Venue Name</label>
                        <input type="text" name="venue_name" class="form-control" required placeholder="e.g. Royal College Main Hall">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Rating (1 to 5)</label>
                        <select name="rating" class="form-select" required>
                            <option value="5">5 - Excellent</option>
                            <option value="4">4 - Good</option>
                            <option value="3">3 - Average</option>
                            <option value="2">2 - Poor</option>
                            <option value="1">1 - Terrible</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Review (Optional)</label>
                        <textarea name="review_text" class="form-control" rows="2" placeholder="Tell us about your experience..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success fw-bold">Submit Review</button>
                </div>
            </form>
        </div>
    </div>
</div>
