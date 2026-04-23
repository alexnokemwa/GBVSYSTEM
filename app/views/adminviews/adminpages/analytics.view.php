<?php
renderadminHeader();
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
                    <h3 class="fw-black mb-3" style="font-weight: 900;">14,208</h3>
                    <div class="text-success small fw-bold">+12.5% this month</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card error">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Avg Response Time</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">18.4 min</h3>
                    <div class="text-danger small fw-bold">3 minutes faster</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card secondary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Active Advocates</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">842</h3>
                    <div class="text-muted small">Coverage remains steady</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card tertiary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Data Integrity</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">99.8%</h3>
                    <div class="text-success small fw-bold">Optimal health score</div>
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

                    <div class="bar-chart-mock align-items-end" style="height: 220px;">
                        <div style="height: 50%; width: 12%;"></div>
                        <div style="height: 75%; width: 12%;"></div>
                        <div style="height: 40%; width: 12%;"></div>
                        <div style="height: 92%; width: 12%;"></div>
                        <div style="height: 80%; width: 12%;"></div>
                        <div style="height: 30%; width: 12%;"></div>
                        <div style="height: 20%; width: 12%;"></div>
                    </div>
                    <div class="d-flex justify-content-between small fw-bold text-muted mt-3 px-1">
                        <span>MON</span>
                        <span>TUE</span>
                        <span>WED</span>
                        <span>THU</span>
                        <span>FRI</span>
                        <span>SAT</span>
                        <span>SUN</span>
                    </div>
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
                            <div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="small fw-bold">Nairobi County</span>
                                    <span class="small fw-bold text-primary">4,280 cases</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" style="width: 85%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="small fw-bold">Mombasa County</span>
                                    <span class="small fw-bold text-primary">2,115 cases</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" style="width: 45%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="small fw-bold">Kiambu County</span>
                                    <span class="small fw-bold text-primary">1,940 cases</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" style="width: 38%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="small fw-bold">Kisumu County</span>
                                    <span class="small fw-bold text-primary">820 cases</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" style="width: 18%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card-haven h-100">
                    <h5 class="fw-bold mb-4">Recent System Activity</h5>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-icon bg-success-subtle text-success">
                                <span class="material-symbols-outlined" style="font-size: 12px;">task_alt</span>
                            </div>
                            <div class="fw-bold small text-dark">Database Optimization Completed</div>
                            <div class="text-muted" style="font-size: 11px;">System-wide performance enhancement
                                finished successfully.</div>
                            <div class="text-uppercase text-muted fw-bold mt-1" style="font-size: 9px;">12 minutes ago
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-icon bg-primary-subtle text-primary">
                                <span class="material-symbols-outlined" style="font-size: 12px;">person_add</span>
                            </div>
                            <div class="fw-bold small text-dark">New Advocate Onboarding</div>
                            <div class="text-muted" style="font-size: 11px;">12 new accounts were verified and made
                                active.</div>
                            <div class="text-uppercase text-muted fw-bold mt-1" style="font-size: 9px;">2 hours ago
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-icon bg-danger-subtle text-danger">
                                <span class="material-symbols-outlined" style="font-size: 12px;">warning</span>
                            </div>
                            <div class="fw-bold small text-dark">Security Alert Resolved</div>
                            <div class="text-muted" style="font-size: 11px;">Unauthorized access attempt was blocked in
                                the county branch.</div>
                            <div class="text-uppercase text-muted fw-bold mt-1" style="font-size: 9px;">5 hours ago
                            </div>
                        </div>
                        <div class="timeline-item pb-0">
                            <div class="timeline-icon bg-info-subtle text-info">
                                <span class="material-symbols-outlined" style="font-size: 12px;">cloud_sync</span>
                            </div>
                            <div class="fw-bold small text-dark">System Backup Success</div>
                            <div class="text-muted" style="font-size: 11px;">Global platform data archived to secure
                                storage.</div>
                            <div class="text-uppercase text-muted fw-bold mt-1" style="font-size: 9px;">Yesterday</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
renderadminFooter();
?>
