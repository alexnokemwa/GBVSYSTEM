<?php
renderadminHeader();
$counts = $counts ?? (object) [
    'total_cases' => 0,
    'total_organizations' => 0,
    'pending_workers' => 0,
    'total_updates' => 0,
];
$recent_activity = $recent_activity ?? [];
$recent_cases = $recent_cases ?? [];
?>
<?php
renderadminNav();
?>
<!-- Main Content Area -->
<div id="main-content">
    <!-- Top Navbar -->
    <?php
    renderadminTopnav();
    ?>
    <!-- Dashboard Body -->
    <div class="p-4 p-lg-5">
        <!-- Hero Header -->
        <div class="row align-items-end mb-5 g-4">
            <div class="col-md-8">
                <h2 class="display-6 fw-bold mb-2">Systems Overview</h2>
                <p class="text-muted lead mb-0">Safeguarding the digital sanctuary. Monitoring live activity across
                    Kenya.</p>
            </div>
<div class="col-md-4 text-md-end">
                    <div class="d-flex gap-2 justify-content-md-end">
                        <button class="btn btn-haven-secondary" id="exportReportBtn">Export Report</button>
                        <button class="btn btn-haven-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#organizationSignupModal">New Organization</button>
                    </div>
                </div>
        </div>
        <!-- Top Row Metrics -->
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="card-haven">
                    <div class="d-flex justify-content-between">
                        <div class="metric-icon bg-primary-subtle text-primary">
                            <span class="material-symbols-outlined">folder_managed</span>
                        </div>
                        <span
                            class="badge bg-success-subtle text-success rounded-pill px-3 py-2 align-self-start">+12%</span>
                    </div>
                    <h3 class="display-5 fw-black text-dark mb-0"><?= number_format((int) ($counts->total_cases ?? 0)) ?></h3>
                    <p class="text-muted fw-medium mt-1">Total Active Cases</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card-haven">
                    <div class="d-flex justify-content-between">
                        <div class="metric-icon bg-success-subtle text-success">
                            <span class="material-symbols-outlined">verified_user</span>
                        </div>
                        <span class="text-muted small fw-bold mt-1">Action Required</span>
                    </div>
                    <h3 class="display-5 fw-black text-dark mb-0"><?= number_format((int) ($counts->total_organizations ?? 0)) ?></h3>
                    <p class="text-muted fw-medium mt-1">Pending Organization Approvals</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card-haven bg-primary text-white">
                    <div class="d-flex justify-content-between mb-4">
                        <h5 class="fw-bold mb-0">System Health</h5>
                        <span class="material-symbols-outlined">settings_input_antenna</span>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-2 opacity-75">
                            <span>Uptime Status</span>
                            <span><?= number_format(min(99.99, max(0, ((int) ($counts->total_updates ?? 0)) * 9.5)), 2) ?>%</span>
                        </div>
                        <div class="progress bg-white bg-opacity-25" style="height: 6px;">
                            <div class="progress-bar bg-info" style="width: <?= min(100, max(8, ((int) ($counts->total_updates ?? 0)) * 10)) ?>%"></div>
                        </div>
                    </div>
                    <p class="small mb-0 opacity-75"><?= number_format((int) ($counts->pending_workers ?? 0)) ?> pending worker review item(s) currently detected.</p>
                </div>
            </div>
        </div>
        <!-- Middle Row -->
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card-haven">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 d-flex align-items-center">
                            <span class="material-symbols-outlined text-danger me-2">warning</span>
                            System Alerts
                        </h5>
                        <a class="text-decoration-none small fw-bold" href="#">View History</a>
                    </div>
                    <?php if (!empty($recent_cases)): ?>
                        <?php foreach (array_slice($recent_cases, 0, 2) as $index => $case): ?>
                            <?php $isCritical = strtolower((string) $case->priority) === 'critical'; ?>
                            <div class="alert-item d-flex align-items-center <?= $index === 1 ? 'mb-0' : '' ?> <?= $isCritical ? 'border-danger' : 'border-success' ?>">
                                <div class="p-2 <?= $isCritical ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' ?> rounded me-3">
                                    <span class="material-symbols-outlined"><?= $isCritical ? 'warning' : 'inventory_2' ?></span>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold small text-dark"><?= esc($case->case_number ?: ('Case #' . $case->caseid)) ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><?= esc($case->incident_type) ?> reported in <?= esc($case->county) ?>.</div>
                                </div>
                                <span class="<?= $isCritical ? 'text-danger' : 'text-success' ?> small fw-bold ms-2"><?= esc($case->priority ?: 'Standard') ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="alert-item d-flex align-items-center border-success mb-0">
                            <div class="p-2 bg-success-subtle rounded text-success me-3">
                                <span class="material-symbols-outlined">check_circle</span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold small text-dark">No Current Alerts</div>
                                <div class="text-muted" style="font-size: 11px;">No recent cases or updates are available yet.</div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card-haven">
                    <h5 class="fw-bold mb-4">Recent Activity</h5>
                    <div class="timeline">
                        <?php if (!empty($recent_activity)): ?>
                            <?php foreach (array_slice($recent_activity, 0, 3) as $index => $activity): ?>
                                <div class="timeline-item <?= $index === 2 ? 'pb-0' : '' ?>">
                                    <div class="timeline-icon bg-primary-subtle text-primary">
                                        <span class="material-symbols-outlined" style="font-size: 12px;">history</span>
                                    </div>
                                    <div class="fw-bold small text-dark"><?= esc($activity->status ?: 'Update Logged') ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><?= esc(($activity->case_number ?: 'Case update') . ': ' . substr((string) $activity->update_description, 0, 70)) ?></div>
                                    <div class="text-uppercase text-muted fw-bold mt-1" style="font-size: 9px;"><?= date('M d, Y H:i', strtotime((string) $activity->created_at)) ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="timeline-item pb-0">
                                <div class="timeline-icon bg-secondary-subtle text-secondary">
                                    <span class="material-symbols-outlined" style="font-size: 12px;">info</span>
                                </div>
                                <div class="fw-bold small text-dark">No Recent Activity</div>
                                <div class="text-muted" style="font-size: 11px;">Activity will appear here as cases and updates come in.</div>
                                <div class="text-uppercase text-muted fw-bold mt-1" style="font-size: 9px;">Awaiting data</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- Regional Impact Tracker -->
        <div class="card-haven p-0 overflow-hidden mb-4">
            <div class="row g-0">
                <div class="col-lg-5 p-4 p-lg-5">
                    <span class="badge bg-success-subtle text-success mb-3 px-3 py-2 text-uppercase fw-bold"
                        style="font-size: 10px; letter-spacing: 1px;">Live Deployment</span>
                    <h3 class="fw-black mb-4 h2">Regional Impact Tracker</h3>
                    <p class="text-muted mb-5 lead fs-6">Visualizing support distribution across all 47 counties.
                        Centralizing the data to ensure no survivor is left without a pathway to safety.</p>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between small fw-bold mb-2">
                            <span>Nairobi County</span>
                            <span class="text-success">452 Centers</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" style="width: 85%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between small fw-bold mb-2">
                            <span>Kiambu County</span>
                            <span class="text-success">218 Centers</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" style="width: 45%"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 position-relative" style="min-height: 400px;">
                    <img alt="Kenya Map" class="w-100 h-100 object-fit-cover"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAL4VUAE55s5jEcgLnuovCA3aQmoK6cSZwa09BgQXoSgW7wRjA4-bnZUn0T8iCtkjaGEU44iKoY6OmGt_PeJU_N3ZPM1qwtAbvBtEXdHnF5m42QDrZIxGE0wgKRetk6HurFtOLtLRVKweL1Ubk3Fo_T05F8CiK-tss7nqsZEG_ZNWFKxKiAY7_CIRnG8Bd54gJD7ALUXv54rLO0i-G7u3nfu8pSOKre73Wk37liisVLgeoVEiNTzbFuCDJ65JQI0dY3jufZqUGlCz3Z" />
                    <div class="position-absolute top-0 end-0 p-4">
                        <div class="bg-white px-3 py-2 rounded shadow-sm d-flex align-items-center gap-2">
                            <span class="d-inline-block bg-success rounded-circle"
                                style="width: 8px; height: 8px;"></span>
                            <span class="fw-bold small text-dark">Live Feed Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer -->
        <footer
            class="mt-auto pt-5 pb-4 border-top border-light d-flex flex-column flex-md-row justify-content-between align-items-center text-muted small">
            <p class="mb-3 mb-md-0">© 2024 The Sanctuary Admin. All Rights Reserved.</p>
            <div class="d-flex gap-4">
                <a class="text-muted text-decoration-none" href="#">Security Policy</a>
                <a class="text-muted text-decoration-none" href="#">System Status</a>
                <a class="text-muted text-decoration-none" href="#">API Documentation</a>
            </div>
        </footer>
    </div>
</div>
<!-- Mobile Navigation Bar -->
<div class="d-lg-none fixed-bottom bg-white border-top py-2 d-flex justify-content-around align-items-center"
    style="z-index: 1001; box-shadow: 0 -5px 15px rgba(0,0,0,0.05);">
    <a class="text-primary" href="#"><span class="material-symbols-outlined">insights</span></a>
    <a class="text-muted" href="#"><span class="material-symbols-outlined">folder_shared</span></a>
    <a class="text-muted" href="#"><span class="material-symbols-outlined">group</span></a>
    <a class="text-muted" href="#"><span class="material-symbols-outlined">settings</span></a>
</div>
<?=

    renderadminFooter();
?>
