<?php
renderadminHeader();
$summary = $summary ?? (object) [
    'total_cases' => 0,
    'avg_resolution_hours' => 0,
    'active_caseworkers' => 0,
    'counties_covered' => 0,
];
$county_distribution = $county_distribution ?? [];
$incident_types = $incident_types ?? [];
$priority_distribution = $priority_distribution ?? [];
$status_distribution = $status_distribution ?? [];
$recent_activity = $recent_activity ?? [];
$monthly_case_counts = $monthly_case_counts ?? [];
?>
<?php
renderadminNav();
?>
<div id="main-content">
    <?php renderadminTopnav(); ?>
    <div class="p-4 p-lg-5">
        <!-- Header -->
        <div class="row align-items-end mb-5 gy-4">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2" style="font-size: 12px; font-weight: 500;">
                        <li class="breadcrumb-item text-muted">Console</li>
                        <li aria-current="page" class="breadcrumb-item active text-primary">Analytics</li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black mb-2">Analytics &amp; System Impact</h1>
                <p class="text-muted mb-0" style="max-width: 720px;">Track resolution performance, response time, advocate coverage, and region-level system trends from a unified dashboard.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex gap-2 justify-content-lg-end">
                    <a class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary border-0"
                       href="<?= ROOTADMIN ?>/reports?report=cases" target="_blank"
                       style="background-color: #e7e8e9;">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">download</span> Export Data
                    </a>
                    <a class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-lg border-0"
                       href="<?= ROOTADMIN ?>/reports" style="background: linear-gradient(to right, #005dac, #1976d2);">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">summarize</span> Generate Report
                    </a>
                </div>
            </div>
        </div>

        <!-- Summary Stats -->
        <div class="row g-4 mb-5">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card primary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">Total Cases Resolved</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format((int)($summary->total_cases ?? 0)) ?></h3>
                    <div class="text-success small fw-bold">Live case volume</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card error">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">Avg Response Time</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format((float)($summary->avg_resolution_hours ?? 0), 1) ?> hrs</h3>
                    <div class="text-danger small fw-bold">Based on created vs updated timestamps</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card secondary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">Active Advocates</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format((int)($summary->active_caseworkers ?? 0)) ?></h3>
                    <div class="text-muted small">Coverage remains steady</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card tertiary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">Data Integrity</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format((int)($summary->counties_covered ?? 0)) ?></h3>
                    <div class="text-success small fw-bold">Counties represented</div>
                </div>
            </div>
        </div>

        <!-- Charts Row 1 -->
        <div class="row g-4 mb-5">
            <!-- Incident Trends Chart -->
            <div class="col-lg-8">
                <div class="table-container shadow-sm h-100">
                    <div class="table-inner">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="fw-bold mb-1">Incident Trends (6 Months)</h4>
                                <p class="text-muted small mb-0">Monthly case volume distribution</p>
                            </div>
                            <div class="badge bg-success-subtle text-success px-3 py-2">
                                Live Data
                            </div>
                        </div>

                        <div style="height: 300px; position: relative;">
                            <canvas id="incidentTrendsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Priority Distribution Donut -->
            <div class="col-lg-4">
                <div class="table-container shadow-sm h-100">
                    <div class="table-inner">
                        <h4 class="fw-bold mb-4">Priority Distribution</h4>
                        <div style="height: 280px; position: relative; display: flex; justify-content: center;">
                            <canvas id="priorityDonutChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row 2 -->
        <div class="row g-4 mb-5">
            <!-- County Distribution -->
            <div class="col-lg-6">
                <div class="table-container shadow-sm h-100">
                    <div class="table-inner">
                        <h4 class="fw-bold mb-4">Top Counties by Case Volume</h4>
                        <?php if (!empty($county_distribution)): ?>
                            <div style="height: 300px; position: relative;">
                                <canvas id="countyBarChart"></canvas>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-muted py-5">No county data available</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Incident Types -->
            <div class="col-lg-6">
                <div class="table-container shadow-sm h-100">
                    <div class="table-inner">
                        <h4 class="fw-bold mb-4">Incident Types Breakdown</h4>
                        <?php if (!empty($incident_types)): ?>
                            <div style="height: 300px; position: relative;">
                                <canvas id="incidentBarChart"></canvas>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-muted py-5">No incident data available</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row 3 -->
        <div class="row g-4 mb-5">
            <!-- Status Funnel/Pie -->
            <div class="col-lg-6">
                <div class="table-container shadow-sm h-100">
                    <div class="table-inner">
                        <h4 class="fw-bold mb-4">Case Status Overview</h4>
                        <?php if (!empty($status_distribution)): ?>
                            <div style="height: 300px; position: relative;">
                                <canvas id="statusChart"></canvas>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-muted py-5">No status data available</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Export Center (unchanged) -->
            <div class="col-lg-6">
                <div class="card-haven h-100">
                    <h4 class="fw-bold mb-2">Export Center</h4>
                    <p class="small opacity-75 mb-4">Generate CSV and PDF reports for stakeholder review and scheduled distribution.</p>
                    <div class="d-grid gap-3">
                        <a class="btn btn-outline-light d-flex align-items-center justify-content-start gap-3 rounded-3 py-3 px-4"
                           href="<?= ROOTADMIN ?>/reports?report=cases&format=csv">
                            <span class="material-symbols-outlined">download</span>
                            <span>Download CSV Dashboard</span>
                        </a>
                        <a class="btn btn-outline-light d-flex align-items-center justify-content-start gap-3 rounded-3 py-3 px-4"
                           href="<?= ROOTADMIN ?>/reports?report=cases&format=print" target="_blank">
                            <span class="material-symbols-outlined">picture_as_pdf</span>
                            <span>System Impact Report</span>
                        </a>
                    </div>
                    <div class="mt-4 pt-4 border-top border-white border-opacity-25">
                        <div class="small text-uppercase fw-bold opacity-75 mb-1" style="letter-spacing: 1px;">Last Sync</div>
                        <div class="fw-bold"><?= date('M j, Y g:i a') ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row g-4">
            <div class="col-lg-12">
                <div class="table-container shadow-sm">
                    <div class="table-inner">
                        <h5 class="fw-bold mb-4">Recent System Activity</h5>
                        <div class="timeline">
                            <?php if (!empty($recent_activity)): ?>
                                <?php foreach ($recent_activity as $index => $activity): ?>
                                    <div class="timeline-item <?= $index === array_key_last($recent_activity) ? 'pb-0' : '' ?>">
                                        <div class="timeline-icon bg-primary-subtle text-primary">
                                            <span class="material-symbols-outlined" style="font-size: 12px;">insights</span>
                                        </div>
                                        <div class="fw-bold small text-dark"><?= esc($activity->status ?: 'Update Logged') ?></div>
                                        <div class="text-muted" style="font-size: 11px;"><?= esc(($activity->case_number ?: 'Case') . ': ' . substr((string)$activity->update_description, 0, 72)) ?></div>
                                        <div class="text-uppercase text-muted fw-bold mt-1" style="font-size: 9px;"><?= date('M d, Y H:i', strtotime((string)$activity->created_at)) ?></div>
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

    <footer class="mt-auto py-4 px-5 border-top border-light d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <div class="text-muted text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 1px;">© 2024 GBV Support Kenya - Analytics</div>
    </footer>
</div>

<?php renderadminFooter(); ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart.js default styling to match your theme
    Chart.defaults.color = '#666';
    Chart.defaults.font.family = 'Inter';
    Chart.defaults.borderColor = '#e9ecef';

    // 1. Incident Trends Line Chart (Monthly)
    const monthlyCtx = document.getElementById('incidentTrendsChart').getContext('2d');
    const monthlyData = <?= json_encode($monthly_case_counts) ?>;
    new Chart(monthlyCtx, {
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
                pointRadius: 4,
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

    // 2. Priority Donut Chart
    const priorityData = <?= json_encode($priority_distribution) ?>;
    if (priorityData.length > 0) {
        const priorityCtx = document.getElementById('priorityDonutChart').getContext('2d');
        new Chart(priorityCtx, {
            type: 'doughnut',
            data: {
                labels: priorityData.map(item => item.priority),
                datasets: [{
                    data: priorityData.map(item => parseInt(item.count)),
                    backgroundColor: [
                        'rgba(220, 53, 69, 0.9)',   // Critical - red
                        'rgba(253, 126, 20, 0.9)',  // Urgent - orange
                        'rgba(25, 135, 84, 0.9)'    // Standard - green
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

    // 3. County Bar Chart (Horizontal)
    const countyData = <?= json_encode($county_distribution) ?>;
    if (countyData.length > 0) {
        const countyCtx = document.getElementById('countyBarChart').getContext('2d');
        new Chart(countyCtx, {
            type: 'bar',
            data: {
                labels: countyData.map(item => item.county),
                datasets: [{
                    label: 'Cases',
                    data: countyData.map(item => parseInt(item.total_cases)),
                    backgroundColor: 'rgba(13, 110, 253, 0.8)',
                    borderRadius: 4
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

    // 4. Incident Types Horizontal Bar
    const incidentData = <?= json_encode($incident_types) ?>;
    if (incidentData.length > 0) {
        const incidentCtx = document.getElementById('incidentBarChart').getContext('2d');
        new Chart(incidentCtx, {
            type: 'bar',
            data: {
                labels: incidentData.map(item => item.incident_type),
                datasets: [{
                    label: 'Incidents',
                    data: incidentData.map(item => parseInt(item.count)),
                    backgroundColor: 'rgba(25, 135, 84, 0.8)',
                    borderRadius: 4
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

    // 5. Status Pie Chart
    const statusData = <?= json_encode($status_distribution) ?>;
    if (statusData.length > 0) {
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusColors = {
            'Open': 'rgba(220, 53, 69, 0.9)',
            'In Progress': 'rgba(253, 126, 20, 0.9)',
            'Resolved': 'rgba(40, 167, 69, 0.9)',
            'Closed': 'rgba(108, 117, 125, 0.9)'
        };
        new Chart(statusCtx, {
            type: 'pie',
            data: {
                labels: statusData.map(item => item.latest_status),
                datasets: [{
                    data: statusData.map(item => parseInt(item.count)),
                    backgroundColor: statusData.map(item => statusColors[item.latest_status] || 'rgba(108, 117, 125, 0.9)'),
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true, font: {size: 11} } }
                }
            }
        });
    }
});
</script>