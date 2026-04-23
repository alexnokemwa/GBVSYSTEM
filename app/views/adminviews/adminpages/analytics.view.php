<?php
renderadminHeader();
$summary = $summary ?? (object) [
    'total_cases' => 0,
    'avg_resolution_hours' => 0,
    'active_caseworkers' => 0,
    'counties_covered' => 0,
];
$county_distribution = $county_distribution ?? [];
$recent_activity = $recent_activity ?? [];
$monthly_case_counts = $monthly_case_counts ?? [];
?>
<?php
renderadminNav();
?>
<div id="main-content">
    <?php
    renderadminTopnav();
    ?>
    <div class="p-4 p-lg-5">
        <div class="row align-items-end mb-5 gy-4">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2" style="font-size: 12px; font-weight: 500;">
                        <li class="breadcrumb-item text-muted">Console</li>
                        <li aria-current="page" class="breadcrumb-item active text-primary">Analytics</li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black mb-2" style="font-weight: 900;">Analytics &amp; System Impact</h1>
                <p class="text-muted mb-0" style="max-width: 720px;">Track resolution performance, response time,
                    advocate coverage, and region-level system trends from a unified dashboard.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex gap-2 justify-content-lg-end">
                    <button class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary border-0"
                        style="background-color: #e7e8e9;">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">download</span> Export
                        Data
                    </button>
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-lg border-0"
                        style="background: linear-gradient(to right, #005dac, #1976d2);">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">summarize</span> Generate
                        Report
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card primary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Total Cases Resolved</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format((int) ($summary->total_cases ?? 0)) ?></h3>
                    <div class="text-success small fw-bold">Live case volume</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card error">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Avg Response Time</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format((float) ($summary->avg_resolution_hours ?? 0), 1) ?> hrs</h3>
                    <div class="text-danger small fw-bold">Based on created vs updated timestamps</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card secondary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Active Advocates</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format((int) ($summary->active_caseworkers ?? 0)) ?></h3>
                    <div class="text-muted small">Coverage remains steady</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card tertiary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Data Integrity</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format((int) ($summary->counties_covered ?? 0)) ?></h3>
                    <div class="text-success small fw-bold">Counties represented</div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="card-haven">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1">Incident Trends</h4>
                            <p class="text-muted small mb-0">Weekly distribution of reported cases</p>
                        </div>
                        <div class="d-flex p-1 bg-light rounded-pill" style="background-color: #f1f3f5 !important;">
                            <button class="filter-pill active">Weekly</button>
                            <button class="filter-pill">Monthly</button>
                        </div>
                    </div>

                    <?php if (!empty($monthly_case_counts)): ?>
                        <?php $maxCount = max(array_map(fn($item) => (int) $item->total_cases, $monthly_case_counts)); ?>
                        <div class="bar-chart-mock align-items-end" style="height: 220px;">
                            <?php foreach ($monthly_case_counts as $item): ?>
                                <?php $height = $maxCount > 0 ? max(12, (int) round(((int) $item->total_cases / $maxCount) * 100)) : 12; ?>
                                <div style="height: <?= $height ?>%; width: <?= floor(70 / max(1, count($monthly_case_counts))) ?>%;"></div>
                            <?php endforeach; ?>
                        </div>
                        <div class="d-flex justify-content-between small fw-bold text-muted mt-3 px-1">
                            <?php foreach ($monthly_case_counts as $item): ?>
                                <span><?= esc($item->month_name) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-muted small">Not enough case history to render a trend chart yet.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="summary-card-blue h-100">
                    <h4 class="fw-bold mb-2">Export Center</h4>
                    <p class="small opacity-75 mb-4">Generate CSV and PDF reports for stakeholder review and scheduled
                        distribution.</p>
                    <div class="d-grid gap-3">
                        <button
                            class="btn btn-outline-light d-flex align-items-center justify-content-start gap-3 rounded-3 py-3 px-4">
                            <span class="material-symbols-outlined">download</span>
                            <span>Download CSV Dashboard</span>
                        </button>
                        <button
                            class="btn btn-outline-light d-flex align-items-center justify-content-start gap-3 rounded-3 py-3 px-4">
                            <span class="material-symbols-outlined">picture_as_pdf</span>
                            <span>System Impact Report</span>
                        </button>
                    </div>
                    <div class="mt-4 pt-4 border-top border-white border-opacity-25">
                        <div class="small text-uppercase fw-bold opacity-75 mb-1" style="letter-spacing: 1px;">Last
                            Sync</div>
                        <div class="fw-bold">Just now</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="table-container shadow-sm h-100">
                    <div class="table-inner h-100">
                        <h5 class="fw-bold mb-4">County-wise Distribution</h5>
                        <div class="d-flex flex-column gap-4">
                            <?php if (!empty($county_distribution)): ?>
                                <?php $maxCases = max(array_map(fn($item) => (int) $item->total_cases, $county_distribution)); ?>
                                <?php foreach ($county_distribution as $item): ?>
                                    <?php $width = $maxCases > 0 ? max(10, (int) round(((int) $item->total_cases / $maxCases) * 100)) : 10; ?>
                                    <div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="small fw-bold"><?= esc($item->county) ?></span>
                                            <span class="small fw-bold text-primary"><?= number_format((int) $item->total_cases) ?> cases</span>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: <?= $width ?>%"></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-muted small">No county distribution data is available yet.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card-haven h-100">
                    <h5 class="fw-bold mb-4">Recent System Activity</h5>
                    <div class="timeline">
                        <?php if (!empty($recent_activity)): ?>
                            <?php foreach ($recent_activity as $index => $activity): ?>
                                <div class="timeline-item <?= $index === array_key_last($recent_activity) ? 'pb-0' : '' ?>">
                                    <div class="timeline-icon bg-primary-subtle text-primary">
                                        <span class="material-symbols-outlined" style="font-size: 12px;">insights</span>
                                    </div>
                                    <div class="fw-bold small text-dark"><?= esc($activity->status ?: 'Update Logged') ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><?= esc(($activity->case_number ?: 'Case') . ': ' . substr((string) $activity->update_description, 0, 72)) ?></div>
                                    <div class="text-uppercase text-muted fw-bold mt-1" style="font-size: 9px;"><?= date('M d, Y H:i', strtotime((string) $activity->created_at)) ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="timeline-item pb-0">
                                <div class="timeline-icon bg-info-subtle text-info">
                                    <span class="material-symbols-outlined" style="font-size: 12px;">info</span>
                                </div>
                                <div class="fw-bold small text-dark">No Activity Yet</div>
                                <div class="text-muted" style="font-size: 11px;">Activity will appear here once the system records more updates.</div>
                                <div class="text-uppercase text-muted fw-bold mt-1" style="font-size: 9px;">Awaiting data</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
renderadminFooter();
?>
