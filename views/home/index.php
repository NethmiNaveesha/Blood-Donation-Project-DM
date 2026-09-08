<div class="container">

    <!-- Welcome Hero Section -->
    <div class="card hero-banner border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-body p-4 p-lg-5 text-white position-relative">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-white text-danger fw-bold px-3 py-2 rounded-pill mb-3 shadow-sm">
                        <i class="fa-solid fa-heart-pulse me-1"></i> Regional Blood Network Management
                    </span>
                    <h1 class="display-5 fw-extrabold mb-3">Saving Lives Through Unified Healthcare Data</h1>
                    <p class="lead opacity-90 mb-4" style="max-width: 650px;">
                        LifeLine Connect centralizes voluntary donor records, camp scheduling, blood inventory tracking, and hospital distribution using a powerful hybrid architecture connecting <strong>Enterprise Relational Core</strong> and <strong>Community Storage</strong>.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="index.php?route=donors" class="btn btn-light btn-lg px-4 fw-bold text-danger rounded-pill shadow-sm">
                            <i class="fa-solid fa-user-plus me-1"></i> Register Donor
                        </a>
                        <a href="index.php?route=camps" class="btn btn-outline-light btn-lg px-4 fw-bold rounded-pill">
                            <i class="fa-solid fa-calendar-check me-1"></i> View Camps
                        </a>
                        <a href="index.php?route=reports" class="btn btn-dark btn-lg px-4 fw-bold rounded-pill">
                            <i class="fa-solid fa-chart-line me-1"></i> Analytical Reports
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 text-center d-none d-lg-block">
                    <div class="hero-icon-blob">
                        <i class="fa-solid fa-droplet fa-6x text-white opacity-90 pulse-animation"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 stat-card stat-red">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase text-secondary fw-semibold small">Registered Donors</div>
                        <h3 class="fw-bold mb-0 text-danger"><?= number_format($stats['total_donors']) ?></h3>
                        <div class="small text-muted mt-1"><i class="fa-solid fa-database text-danger me-1"></i> Active Registry</div>
                    </div>
                    <div class="stat-icon-wrapper bg-danger-subtle text-danger">
                        <i class="fa-solid fa-users fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 stat-card stat-burgundy">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase text-secondary fw-semibold small">Available Units</div>
                        <h3 class="fw-bold mb-0 text-primary"><?= number_format($stats['available_units']) ?></h3>
                        <div class="small text-muted mt-1"><i class="fa-solid fa-boxes-stacked text-primary me-1"></i> Tested & Stored</div>
                    </div>
                    <div class="stat-icon-wrapper bg-primary-subtle text-primary">
                        <i class="fa-solid fa-box-archive fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 stat-card stat-green">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase text-secondary fw-semibold small">Active / Sched. Camps</div>
                        <h3 class="fw-bold mb-0 text-success"><?= number_format($stats['active_camps']) ?></h3>
                        <div class="small text-muted mt-1"><i class="fa-solid fa-location-dot text-success me-1"></i> Venues Allocated</div>
                    </div>
                    <div class="stat-icon-wrapper bg-success-subtle text-success">
                        <i class="fa-solid fa-tent fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 stat-card stat-orange">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase text-secondary fw-semibold small">Hospital Requests</div>
                        <h3 class="fw-bold mb-0 text-warning-emphasis"><?= number_format($stats['pending_requests']) ?></h3>
                        <div class="small text-muted mt-1"><i class="fa-solid fa-clock text-warning me-1"></i> Priority Queue</div>
                    </div>
                    <div class="stat-icon-wrapper bg-warning-subtle text-warning">
                        <i class="fa-solid fa-truck-medical fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Unified Infrastructure & Data Management Status -->
    <div class="row g-4 mb-4">
        <!-- Enterprise Relational Core Card -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="badge-icon bg-danger-subtle text-danger">
                            <i class="fa-solid fa-database"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Enterprise Database (Relational)</h5>
                            <small class="text-secondary">Core Clinical Schema & Transactional Control</small>
                        </div>
                    </div>
                    <?php if ($oracleStatus['connected']): ?>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                            <i class="fa-solid fa-check-circle me-1"></i> Operational
                        </span>
                    <?php else: ?>
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2 rounded-pill">
                            <i class="fa-solid fa-circle-dot me-1"></i> Standby Mode
                        </span>
                    <?php endif; ?>
                </div>
                <div class="card-body px-4">
                    <div class="p-3 bg-light rounded-3 mb-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-secondary">Service Status:</span>
                            <span class="fw-semibold <?= $oracleStatus['connected'] ? 'text-success' : 'text-secondary' ?>">
                                <?= $oracleStatus['connected'] ? 'Online & Synchronized' : 'Ready for Connection' ?>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-secondary">Infrastructure Type:</span>
                            <span class="fw-medium text-dark">Oracle Enterprise Relational Engine</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">System Message:</span>
                            <span class="text-truncate" style="max-width: 250px;"><?= htmlspecialchars($oracleStatus['user_friendly_msg'] ?? 'Operational') ?></span>
                        </div>
                    </div>

                    <h6 class="fw-bold small text-uppercase text-secondary mb-2">Core Operational Capabilities:</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-check text-success"></i>
                            <span><strong>10 Normalized Entities:</strong> Donors, Camps, Venues, Inventory, Hospitals, Requests, Distributions, Staff.</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-check text-success"></i>
                            <span><strong>Automated Processing:</strong> Eligibility checks, 35-day expiry calculations, and FIFO priority dispatch.</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-check text-success"></i>
                            <span><strong>5 Business Intelligence Reports:</strong> Cross-camp collections, stock balance, and fulfillment tracking.</span>
                        </li>
                    </ul>
                </div>
                <div class="card-footer bg-white border-0 px-4 pb-4 pt-0">
                    <a href="index.php?route=reports" class="btn btn-outline-danger btn-sm w-100 fw-semibold rounded-3">
                        <i class="fa-solid fa-file-invoice me-1"></i> View Analytical Reports
                    </a>
                </div>
            </div>
        </div>

        <!-- Community Storage Card -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="badge-icon bg-success-subtle text-success">
                            <i class="fa-solid fa-leaf"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Community Database (NoSQL)</h5>
                            <small class="text-secondary">Engagement Feeds, Reviews & Emergency Broadcasts</small>
                        </div>
                    </div>
                    <?php if ($mongoStatus['connected']): ?>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                            <i class="fa-solid fa-check-circle me-1"></i> Operational
                        </span>
                    <?php else: ?>
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2 rounded-pill">
                            <i class="fa-solid fa-circle-dot me-1"></i> Standby Mode
                        </span>
                    <?php endif; ?>
                </div>
                <div class="card-body px-4">
                    <div class="p-3 bg-light rounded-3 mb-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-secondary">Service Status:</span>
                            <span class="fw-semibold <?= $mongoStatus['connected'] ? 'text-success' : 'text-secondary' ?>">
                                <?= $mongoStatus['connected'] ? 'Online & Synchronized' : 'Ready for Connection' ?>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-secondary">Infrastructure Type:</span>
                            <span class="fw-medium text-dark">MongoDB Schema-flexible Cluster</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">System Message:</span>
                            <span class="text-truncate" style="max-width: 250px;"><?= htmlspecialchars($mongoStatus['user_friendly_msg'] ?? 'Operational') ?></span>
                        </div>
                    </div>

                    <h6 class="fw-bold small text-uppercase text-secondary mb-2">Community Engagement Channels:</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-check text-success"></i>
                            <span><strong>Campaign Media Store:</strong> Medical awareness guidelines, event banners, and promotional content.</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-check text-success"></i>
                            <span><strong>Donor Experience Reviews:</strong> Qualitative feedback and 5-star venue ratings.</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-check text-success"></i>
                            <span><strong>Emergency Broadcast Forum:</strong> High-priority blood appeal notices and community discussions.</span>
                        </li>
                    </ul>
                </div>
                <div class="card-footer bg-white border-0 px-4 pb-4 pt-0">
                    <a href="index.php?route=community" class="btn btn-outline-success btn-sm w-100 fw-semibold rounded-3">
                        <i class="fa-solid fa-comments me-1"></i> Explore Community & Appeals
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Eligibility Self-Checker Widget -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
            <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-stethoscope text-danger me-2"></i> Voluntary Donor Health Eligibility Check</h5>
            <p class="text-secondary small mb-0">Instant validation based on National Blood Transfusion Service medical eligibility standards.</p>
        </div>
        <div class="card-body px-4 pb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-secondary">Donor Age (Years)</label>
                    <input type="number" id="checkAge" class="form-control" value="25" min="18" max="65">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-secondary">Weight (kg) <span class="text-muted">(Min 50kg)</span></label>
                    <input type="number" id="checkWeight" class="form-control" value="62" min="40" max="150">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-secondary">Months Since Last Donation</label>
                    <input type="number" id="checkMonths" class="form-control" value="5" min="0" max="60">
                </div>
                <div class="col-md-3">
                    <button type="button" id="btnTestEligibility" class="btn btn-danger w-100 fw-bold">
                        <i class="fa-solid fa-clipboard-check me-1"></i> Check Eligibility
                    </button>
                </div>
            </div>
            <div id="eligibilityResultBox" class="mt-3 p-3 rounded-3 d-none">
                <!-- Result dynamically rendered via main.js with Toast -->
            </div>
        </div>
    </div>

</div>
