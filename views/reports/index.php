<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-chart-pie text-danger me-2"></i> Healthcare Network Analytical Reports</h3>
            <p class="text-secondary small mb-0">Executive operational intelligence, cross-regional inventory analytics, and clinical fulfillment metrics.</p>
        </div>
        <div>
            <button class="btn btn-outline-dark fw-bold rounded-pill px-4 shadow-sm" onclick="window.showToast('info', 'Report Generation', 'Preparing PDF analytics export for regional health authorities.');">
                <i class="fa-solid fa-file-pdf me-1"></i> Export Analytics Summary
            </button>
        </div>
    </div>

    <!-- 5 Reports Tabs -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white border-bottom p-3">
            <ul class="nav nav-pills nav-fill flex-column flex-sm-row gap-2" id="reportTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active fw-semibold" id="tab1-tab" data-bs-toggle="pill" data-bs-target="#tab1" type="button">
                        <i class="fa-solid fa-droplet me-1"></i> 1. Units by Blood Group
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-semibold" id="tab2-tab" data-bs-toggle="pill" data-bs-target="#tab2" type="button">
                        <i class="fa-solid fa-clock-rotate-left me-1"></i> 2. Expiring Units Alert
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-semibold" id="tab3-tab" data-bs-toggle="pill" data-bs-target="#tab3" type="button">
                        <i class="fa-solid fa-address-card me-1"></i> 3. Donor Health History
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-semibold" id="tab4-tab" data-bs-toggle="pill" data-bs-target="#tab4" type="button">
                        <i class="fa-solid fa-hospital-user me-1"></i> 4. Request Fulfillment
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-semibold" id="tab5-tab" data-bs-toggle="pill" data-bs-target="#tab5" type="button">
                        <i class="fa-solid fa-bullseye me-1"></i> 5. Camp Performance
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body p-4 tab-content" id="reportTabContent">
            <!-- Tab 1: Units by Blood Group across Camps -->
            <div class="tab-pane fade show active" id="tab1">
                <h5 class="fw-bold text-dark mb-2">Report 1: Whole Blood Units Collected by Blood Group Across Camps</h5>
                <p class="text-secondary small">Comprehensive distribution analysis across regional donation venues categorized by ABO and Rh factor.</p>
                
                <?php if (!empty($reports['chart_data'])): ?>
                    <div class="p-4 bg-light rounded-3 text-center my-3">
                        <canvas id="chartBloodGroups" style="max-height: 280px;" data-chart='<?= htmlspecialchars(json_encode($reports['chart_data'])) ?>'></canvas>
                    </div>
                <?php endif; ?>

                <?php if (empty($reports['report1'])): ?>
                    <div class="text-center py-5 text-secondary">
                        <i class="fa-solid fa-chart-simple fa-3x text-muted mb-3 opacity-50"></i>
                        <h6>No blood collection records found in the database.</h6>
                        <p class="small text-muted mb-0">Records will be generated dynamically once donation camps and units are recorded.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive mt-3">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-uppercase text-secondary">
                                    <th>Camp / Source</th>
                                    <th>Blood Group</th>
                                    <th>Units Collected</th>
                                    <th>Total Volume</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reports['report1'] as $row): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= htmlspecialchars($row['camp_name']) ?></td>
                                        <td><span class="badge bg-danger fs-6"><?= htmlspecialchars($row['blood_group']) ?></span></td>
                                        <td class="fw-bold"><?= htmlspecialchars($row['total_units']) ?></td>
                                        <td><?= htmlspecialchars($row['total_volume'] ?? 0) ?> ml</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tab 2: Expiring Units Alert -->
            <div class="tab-pane fade" id="tab2">
                <h5 class="fw-bold text-dark mb-2">Report 2: Inventory Shelf-Life Levels & 14-Day Expiry Forecast</h5>
                <p class="text-secondary small">Proactively flags blood units approaching the 35-day whole blood lifespan to enable zero-wastage reallocation to surgical wards.</p>

                <?php if (empty($reports['report2'])): ?>
                    <div class="text-center py-5 text-secondary">
                        <i class="fa-solid fa-shield-heart fa-3x text-muted mb-3 opacity-50"></i>
                        <h6>No units currently expiring within the 14-day window.</h6>
                        <p class="small text-muted mb-0">All active inventory units meet safe shelf-life thresholds or inventory is empty.</p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning d-flex align-items-center gap-2 mb-3">
                        <i class="fa-solid fa-triangle-exclamation fs-4"></i>
                        <div>Priority Dispatch: Total <strong><?= count($reports['report2']) ?></strong> unit(s) requiring allocation within 14 days.</div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-uppercase text-secondary">
                                    <th>Unit ID</th>
                                    <th>Blood Group</th>
                                    <th>Collection Date</th>
                                    <th>Expiry Date</th>
                                    <th>Days Remaining</th>
                                    <th>Storage Location</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reports['report2'] as $unit): ?>
                                    <tr>
                                        <td class="fw-bold">#U<?= htmlspecialchars($unit['unit_id']) ?></td>
                                        <td><span class="badge bg-danger fs-6"><?= htmlspecialchars($unit['blood_group']) ?></span></td>
                                        <td><?= htmlspecialchars($unit['collection_date']) ?></td>
                                        <td class="text-danger fw-semibold"><?= htmlspecialchars($unit['expiry_date']) ?></td>
                                        <td><span class="badge bg-warning text-dark"><?= htmlspecialchars($unit['days_remaining']) ?> Days Left</span></td>
                                        <td><?= htmlspecialchars($unit['storage_location'] ?? 'Main Storage') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tab 3: Donor Health History -->
            <div class="tab-pane fade" id="tab3">
                <h5 class="fw-bold text-dark mb-2">Report 3: Voluntary Donor Health Dossier & Eligibility Status</h5>
                <p class="text-secondary small">Individual clinical donor records showing cumulative donations, medical screening parameters, and future eligibility dates.</p>

                <?php if (empty($reports['report3'])): ?>
                    <div class="text-center py-5 text-secondary">
                        <i class="fa-solid fa-id-card-clip fa-3x text-muted mb-3 opacity-50"></i>
                        <h6>No voluntary donor health records found in the database.</h6>
                        <p class="small text-muted mb-0">Registered voluntary donors and their screening dossiers will appear here.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-uppercase text-secondary">
                                    <th>Donor ID</th>
                                    <th>Name</th>
                                    <th>Blood Group</th>
                                    <th>Weight</th>
                                    <th>Lifetime Donations</th>
                                    <th>Last Donation</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reports['report3'] as $donor): ?>
                                    <tr>
                                        <td class="fw-bold">#D<?= htmlspecialchars($donor['donor_id']) ?></td>
                                        <td class="fw-semibold text-dark"><?= htmlspecialchars($donor['first_name'] . ' ' . $donor['last_name']) ?></td>
                                        <td><span class="badge bg-danger fs-6"><?= htmlspecialchars($donor['blood_group']) ?></span></td>
                                        <td><?= htmlspecialchars($donor['weight_kg']) ?> kg</td>
                                        <td class="fw-bold"><?= htmlspecialchars($donor['total_donations'] ?? 0) ?></td>
                                        <td><?= htmlspecialchars($donor['last_donation_date'] ?? 'Never') ?></td>
                                        <td>
                                            <?php if ($donor['eligibility_status'] === 'ELIGIBLE'): ?>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">ELIGIBLE</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">DEFERRED</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tab 4: Hospital Supply Fulfillment -->
            <div class="tab-pane fade" id="tab4">
                <h5 class="fw-bold text-dark mb-2">Report 4: Hospital Supply Fulfillment & Demand-Supply Analysis</h5>
                <p class="text-secondary small">Evaluates fulfillment percentage across regional hospitals and identifies unmet critical blood demands.</p>

                <?php if (empty($reports['report4'])): ?>
                    <div class="text-center py-5 text-secondary">
                        <i class="fa-solid fa-hospital-user fa-3x text-muted mb-3 opacity-50"></i>
                        <h6>No hospital fulfillment records found in the database.</h6>
                        <p class="small text-muted mb-0">Demand and supply fulfillment metrics will appear once hospital requests are recorded.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-uppercase text-secondary">
                                    <th>Hospital Name</th>
                                    <th>Blood Group</th>
                                    <th>Units Requested</th>
                                    <th>Units Dispatched</th>
                                    <th>Fulfillment Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reports['report4'] as $hf): ?>
                                    <tr>
                                        <td class="fw-semibold text-dark"><?= htmlspecialchars($hf['hospital_name']) ?></td>
                                        <td><span class="badge bg-danger fs-6"><?= htmlspecialchars($hf['blood_group_needed']) ?></span></td>
                                        <td><?= htmlspecialchars($hf['total_demanded']) ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($hf['total_supplied']) ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 6px;">
                                                    <div class="progress-bar bg-success" style="width: <?= min(100, (float)($hf['fulfillment_pct'] ?? 0)) ?>%;"></div>
                                                </div>
                                                <span class="small fw-semibold"><?= htmlspecialchars($hf['fulfillment_pct'] ?? 0) ?>%</span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tab 5: Mobile Camp Performance -->
            <div class="tab-pane fade" id="tab5">
                <h5 class="fw-bold text-dark mb-2">Report 5: Mobile Camp Performance vs Target Unit Achievement</h5>
                <p class="text-secondary small">Compares planned blood collection targets against actual clinical yield per camp to guide future venue selections.</p>

                <?php if (empty($reports['report5'])): ?>
                    <div class="text-center py-5 text-secondary">
                        <i class="fa-solid fa-bullseye fa-3x text-muted mb-3 opacity-50"></i>
                        <h6>No camp performance records found in the database.</h6>
                        <p class="small text-muted mb-0">Performance comparisons will be generated once mobile blood drives are scheduled and logged.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-uppercase text-secondary">
                                    <th>Camp Name</th>
                                    <th>City</th>
                                    <th>Target Units</th>
                                    <th>Actual Collected</th>
                                    <th>Achievement Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reports['report5'] as $cp): ?>
                                    <tr>
                                        <td class="fw-semibold text-dark"><?= htmlspecialchars($cp['camp_name']) ?></td>
                                        <td><?= htmlspecialchars($cp['city']) ?></td>
                                        <td><?= htmlspecialchars($cp['target_units']) ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($cp['actual_units'] ?? 0) ?></td>
                                        <td>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                                <?= htmlspecialchars($cp['achievement_rate'] ?? 0) ?>% Achieved
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
