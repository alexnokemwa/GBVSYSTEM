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
$monthly_case_counts = $monthly_case_counts ?? [];
$county_distribution = $county_distribution ?? [];
$incident_types = $incident_types ?? [];
?>
<?php
renderadminNav();
?>
<!-- Main Content -->
<div id="main-content">
    <!-- Top Nav -->
    <?php
    renderadminTopnav();
    ?>
    <!-- Page Content -->
    <div class="p-4 p-lg-5">
        <!-- Header Section -->
        <div class="row align-items-end mb-5 gy-4">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2" style="font-size: 12px; font-weight: 500;">
                        <li class="breadcrumb-item text-muted">Console</li>
                        <li aria-current="page" class="breadcrumb-item active text-primary">Systems Overview</li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black mb-2" style="font-weight: 900;">Systems Overview</h1>
                <p class="text-muted mb-0" style="max-width: 600px;">Safeguarding the digital sanctuary. Monitoring live
                    activity across Kenya.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex gap-2 justify-content-lg-end">
                    <a href="<?= ROOTADMIN ?>/adminhome/exportreport" target="_blank" class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary border-0 text-decoration-none"
                        style="background-color: #e7e8e9;">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">download</span> Export
                        Report
                    </a>

                </div>
            </div>
        </div>
        <!-- Stats Grid -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card primary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Total Cases</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($counts->total_cases ?? 0)) ?></h3>
                    <div class="d-flex align-items-center text-success small fw-bold">
                        <span class="material-symbols-outlined me-1" style="font-size: 16px;">trending_up</span>
                        Active cases
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card secondary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Organizations</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($counts->total_organizations ?? 0)) ?>
                    </h3>
                    <div class="text-muted small">Partner network</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card tertiary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Pending Workers</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($counts->pending_workers ?? 0)) ?>
                    </h3>
                    <div class="text-warning small fw-bold">Awaiting review</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card error">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Total Updates</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($counts->total_updates ?? 0)) ?>
                    </h3>
                    <div class="text-primary small fw-bold">System activity</div>
                </div>
            </div>
        </div>
        <!-- Middle Row -->
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="table-container shadow-sm h-100">
                    <div class="table-inner">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0 d-flex align-items-center">
                                <span class="material-symbols-outlined text-danger me-2">warning</span>
                                System Alerts
                            </h5>
                            <a class="text-decoration-none small fw-bold" href="<?= ROOTADMIN ?>/managecases">View All</a>
                        </div>
                        <?php if (!empty($recent_cases)): ?>
                            <?php foreach (array_slice($recent_cases, 0, 3) as $index => $case): ?>
                                <?php $isCritical = strtolower((string) $case->priority) === 'critical'; ?>
                                <div
                                    class="alert-item d-flex align-items-center mb-3 <?= $index === 2 ? 'mb-0' : '' ?> <?= $isCritical ? 'border-danger' : 'border-success' ?>">
                                    <div
                                        class="p-2 <?= $isCritical ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' ?> rounded me-3">
                                        <span
                                            class="material-symbols-outlined"><?= $isCritical ? 'warning' : 'inventory_2' ?></span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold small text-dark">
                                            <?= esc($case->case_number ?: ('Case #' . $case->caseid)) ?></div>
                                        <div class="text-muted" style="font-size: 11px;"><?= esc($case->incident_type) ?>
                                            reported in <?= esc($case->county) ?>.</div>
                                    </div>
                                    <span
                                        class="<?= $isCritical ? 'text-danger' : 'text-success' ?> small fw-bold ms-2"><?= esc($case->priority ?: 'Standard') ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert-item d-flex align-items-center border-success mb-0">
                                <div class="p-2 bg-success-subtle rounded text-success me-3">
                                    <span class="material-symbols-outlined">check_circle</span>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold small text-dark">No Current Alerts</div>
                                    <div class="text-muted" style="font-size: 11px;">No recent cases or updates are
                                        available yet.</div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="table-container shadow-sm h-100">
                    <div class="table-inner">
                        <h5 class="fw-bold mb-4">Recent Activity</h5>
                        <div class="timeline">
                            <?php if (!empty($recent_activity)): ?>
                                <?php foreach (array_slice($recent_activity, 0, 4) as $index => $activity): ?>
                                    <div class="timeline-item <?= $index === 3 ? 'pb-0' : '' ?>">
                                        <div class="timeline-icon bg-primary-subtle text-primary">
                                            <span class="material-symbols-outlined" style="font-size: 12px;">history</span>
                                        </div>
                                        <div class="fw-bold small text-dark"><?= esc($activity->status ?: 'Update Logged') ?>
                                        </div>
                                        <div class="text-muted" style="font-size: 11px;">
                                            <?= esc(($activity->case_number ?: 'Case update') . ': ' . substr((string) $activity->update_description, 0, 70)) ?>
                                        </div>
                                        <div class="text-uppercase text-muted fw-bold mt-1" style="font-size: 9px;">
                                            <?= date('M d, Y H:i', strtotime((string) $activity->created_at)) ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="timeline-item pb-0">
                                    <div class="timeline-icon bg-secondary-subtle text-secondary">
                                        <span class="material-symbols-outlined" style="font-size: 12px;">info</span>
                                    </div>
                                    <div class="fw-bold small text-dark">No Recent Activity</div>
                                    <div class="text-muted" style="font-size: 11px;">Activity will appear here as cases and
                                        updates come in.</div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Trends Chart -->
        <?php if (!empty($monthly_case_counts)): ?>
            <div class="row g-4 mb-5">
                <div class="col-12">
                    <div class="table-container shadow-sm">
                        <div class="table-inner">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <h4 class="fw-bold mb-1">Incident Trends (6 Months)</h4>
                                    <p class="text-muted small mb-0">Monthly case volume distribution</p>
                                </div>
                            </div>
                            <div style="height: 300px; position: relative;">
                                <canvas id="adminMonthlyTrendChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Middle Row -->
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="table-container shadow-sm h-100">
                    <div class="table-inner">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0 d-flex align-items-center">
                                <span class="material-symbols-outlined text-danger me-2">warning</span>
                                System Alerts
                            </h5>
                            <a class="text-decoration-none small fw-bold" href="<?= ROOTADMIN ?>/managecases">View All</a>
                        </div>
                        <?php if (!empty($recent_cases)): ?>
                            <?php foreach (array_slice($recent_cases, 0, 3) as $index => $case): ?>
                                <?php $isCritical = strtolower((string) $case->priority) === 'critical'; ?>
                                <div class="alert-item d-flex align-items-center mb-3 <?= $index === 2 ? 'mb-0' : '' ?> <?= $isCritical ? 'border-danger' : 'border-success' ?>">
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
            </div>
            <div class="col-lg-4">
                <div class="table-container shadow-sm h-100">
                    <div class="table-inner">
                        <h5 class="fw-bold mb-4">Recent Activity</h5>
                        <div class="timeline">
                            <?php if (!empty($recent_activity)): ?>
                                <?php foreach (array_slice($recent_activity, 0, 4) as $index => $activity): ?>
                                    <div class="timeline-item <?= $index === 3 ? 'pb-0' : '' ?>">
                                        <div class="timeline-icon bg-primary-subtle text-primary">
                                            <span class="material-symbols-outlined" style="font-size: 12px;">history</span>
                                        </div>
                                        <div class="fw-bold small text-dark"><?= esc($activity->status ?: 'Update Logged') ?></div>
                                        <div class="text-muted" style="font-size: 11px;">
                                            <?= esc(($activity->case_number ?: 'Case update') . ': ' . substr((string) $activity->update_description, 0, 70)) ?>
                                        </div>
                                        <div class="text-uppercase text-muted fw-bold mt-1" style="font-size: 9px;">
                                            <?= date('M d, Y H:i', strtotime((string) $activity->created_at)) ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="timeline-item pb-0">
                                    <div class="timeline-icon bg-secondary-subtle text-secondary">
                                        <span class="material-symbols-outlined" style="font-size: 12px;">info</span>
                                    </div>
                                    <div class="fw-bold small text-dark">No Recent Activity</div>
                                    <div class="text-muted" style="font-size: 11px;">Activity will appear here as cases and updates come in.</div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- County Distribution Chart -->
        <?php if (!empty($county_distribution)): ?>
            <div class="row g-4 mb-5">
                <div class="col-12">
                    <div class="table-container shadow-sm">
                        <div class="table-inner">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <h4 class="fw-bold mb-0">Geographic Distribution</h4>
                                    <p class="text-muted small mb-0">Top counties by reported incidents</p>
                                </div>
                            </div>
                            <div style="height: 350px; position: relative;">
                                <canvas id="adminCountyChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Incident Types Chart -->
        <?php if (!empty($incident_types)): ?>
            <div class="row g-4 mb-5">
                <div class="col-lg-6">
                    <div class="table-container shadow-sm h-100">
                        <div class="table-inner">
                            <h4 class="fw-bold mb-4">Incident Categories</h4>
                            <div style="height: 300px; position: relative;">
                                <canvas id="adminIncidentChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Priority Distribution -->
                <div class="col-lg-6">
                    <div class="table-container shadow-sm h-100">
                        <div class="table-inner">
                            <h4 class="fw-bold mb-4">Priority Breakdown</h4>
                            <div style="height: 300px; position: relative; display: flex; justify-content: center;">
                                <canvas id="adminPriorityChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="mt-auto py-4 px-5 border-top border-light d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <div class="text-muted text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 1px;">© 2024 GBV
            Support Kenya - Admin Console</div>
        <div class="d-flex gap-4">
            <a class="text-decoration-none text-muted text-uppercase fw-bold" href="#"
                style="font-size: 10px; letter-spacing: 1px;">Privacy Protocol</a>
            <a class="text-decoration-none text-muted text-uppercase fw-bold" href="#"
                style="font-size: 10px; letter-spacing: 1px;">Security Audit</a>
            <a class="text-decoration-none text-muted text-uppercase fw-bold" href="#"
                style="font-size: 10px; letter-spacing: 1px;">System Health: 99.9%</a>
        </div>
    </footer>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    Chart.defaults.color = '#666';
    Chart.defaults.font.family = 'Inter';
    Chart.defaults.borderColor = '#e9ecef';

    // Monthly Trend Line Chart
    const monthlyData = <?= json_encode($monthly_case_counts) ?>;
    if (monthlyData && monthlyData.length > 0) {
        const ctx = document.getElementById('adminMonthlyTrendChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: monthlyData.map(item => item.month_name),
                datasets: [{
                    label: 'Cases',
                    data: monthlyData.map(item => parseInt(item.total_cases)),
                    borderColor: '#005dac',
                    backgroundColor: 'rgba(0, 93, 172, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#005dac'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f3f5' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // County Horizontal Bar Chart
    const countyData = <?= json_encode($county_distribution) ?>;
    if (countyData && countyData.length > 0) {
        const ctx = document.getElementById('adminCountyChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: countyData.map(item => item.county),
                datasets: [{
                    label: 'Cases',
                    data: countyData.map(item => parseInt(item.total_cases)),
                    backgroundColor: 'rgba(13, 110, 253, 0.8)',
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, grid: { color: '#f1f3f5' } },
                    y: { grid: { display: false } }
                }
            }
        });
    }

    // Incident Types Horizontal Bar
    const incidentData = <?= json_encode($incident_types) ?>;
    if (incidentData && incidentData.length > 0) {
        const ctx = document.getElementById('adminIncidentChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: incidentData.map(item => item.incident_type),
                datasets: [{
                    label: 'Incidents',
                    data: incidentData.map(item => parseInt(item.count)),
                    backgroundColor: 'rgba(40, 167, 69, 0.8)',
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, grid: { color: '#f1f3f5' } },
                    y: { grid: { display: false } }
                }
            }
        });
    }

    // Priority Donut Chart
    const priorityData = <?= json_encode($priority_distribution) ?>;
    if (priorityData && priorityData.length > 0) {
        const ctx = document.getElementById('adminPriorityChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: priorityData.map(item => item.priority),
                datasets: [{
                    data: priorityData.map(item => parseInt(item.count)),
                    backgroundColor: [
                        'rgba(220, 53, 69, 0.9)',
                        'rgba(253, 126, 20, 0.9)',
                        'rgba(40, 167, 69, 0.9)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true, font: {size: 11} } }
                }
            }
        });
    }
});
</script>