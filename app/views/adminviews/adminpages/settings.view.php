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
                        <li aria-current="page" class="breadcrumb-item active text-primary">Settings</li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black mb-2" style="font-weight: 900;">System Settings</h1>
                <p class="text-muted mb-0" style="max-width: 720px;">Configure core operations, referral rules, backup
                    strategy, and security controls for the admin environment.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex gap-2 justify-content-lg-end">
                    <button class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary border-0"
                        style="background-color: #e7e8e9;">Discard Changes</button>
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-lg border-0"
                        style="background: linear-gradient(to right, #005dac, #1976d2);">Save Environment</button>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-7">
                <div class="card-haven h-100">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="metric-icon bg-primary-subtle text-primary mb-0">
                            <span class="material-symbols-outlined">settings_applications</span>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">System Configuration</h4>
                            <p class="text-muted small mb-0">Core platform settings and public-facing defaults.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label">Site Name</label>
                            <input class="form-control" type="text" value="GBV System Portal" />
                            <div class="text-muted small mt-2">Visible in browsers, headers, and system notifications.
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="filter-section d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold">Maintenance Mode</div>
                                    <div class="small text-muted">Prevent public access while updates are in progress.
                                    </div>
                                </div>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input" style="width: 2.75rem; height: 1.4rem;"
                                        type="checkbox" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Support Email</label>
                            <input class="form-control" type="email" value="support@gbvsystem.org" />
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-haven-primary w-100 py-3">Verify Address</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="summary-card-blue h-100">
                    <h4 class="fw-bold mb-2">Backup &amp; Restore</h4>
                    <p class="small opacity-75 mb-4">Monitor recovery readiness and trigger secure backup operations on
                        demand.</p>
                    <div class="card border-0 rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-medium text-muted">Storage Status</span>
                                <span class="small fw-bold text-success">Healthy</span>
                            </div>
                            <div class="progress mb-4">
                                <div class="progress-bar bg-success" style="width: 75%"></div>
                            </div>
                            <div class="d-flex flex-column gap-3 mb-4">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="material-symbols-outlined text-primary">history</span>
                                    <div>
                                        <div class="small text-muted">Last manual backup</div>
                                        <div class="small fw-bold">24 Oct 2023, 03:45 AM</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="material-symbols-outlined text-primary">inventory_2</span>
                                    <div>
                                        <div class="small text-muted">Backup size</div>
                                        <div class="small fw-bold">1.2 GB</div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-haven-primary py-3">Run Manual Backup</button>
                                <button class="btn btn-haven-secondary py-3">Select Restore Point</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="card-haven h-100">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="metric-icon bg-secondary-subtle text-success mb-0">
                            <span class="material-symbols-outlined">hub</span>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">Referral Network</h4>
                            <p class="text-muted small mb-0">Assignment rules and routing safeguards.</p>
                        </div>
                    </div>

                    <div class="filter-section mb-4 d-flex justify-content-between align-items-start">
                        <div style="max-width: 75%;">
                            <div class="fw-bold mb-1">Automatic Assignment</div>
                            <div class="small text-muted">Use workload and proximity logic to route new cases to the
                                nearest available responder.</div>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input checked class="form-check-input" style="width: 2.75rem; height: 1.4rem;"
                                type="checkbox" />
                        </div>
                    </div>

                    <label class="form-label d-block mb-3">Global Referral Rules</label>
                    <div class="d-flex flex-column gap-2">
                        <div class="filter-section py-3 d-flex align-items-center gap-3">
                            <span class="material-symbols-outlined text-muted">rule</span>
                            <span class="small">Priority escalation for child protection cases</span>
                            <span class="material-symbols-outlined text-muted ms-auto fs-6">edit</span>
                        </div>
                        <div class="filter-section py-3 d-flex align-items-center gap-3">
                            <span class="material-symbols-outlined text-muted">rule</span>
                            <span class="small">Cross-border jurisdiction routing (SADC Region)</span>
                            <span class="material-symbols-outlined text-muted ms-auto fs-6">edit</span>
                        </div>
                        <button
                            class="btn btn-link text-primary text-decoration-none fw-bold p-0 mt-2 d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined fs-6">add_circle</span> Add New Protocol
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card-haven h-100">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="metric-icon bg-danger-subtle text-danger mb-0">
                            <span class="material-symbols-outlined">admin_panel_settings</span>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">Security Settings</h4>
                            <p class="text-muted small mb-0">Access control, session policy, and 2FA enforcement.</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password Complexity</label>
                        <select class="form-select">
                            <option>Strict (12+ chars, Special, Numeric)</option>
                            <option>Standard (8+ chars, Case sensitive)</option>
                            <option>Relaxed (6+ chars)</option>
                        </select>
                    </div>

                    <div class="filter-section mb-4 d-flex justify-content-between align-items-start"
                        style="background-color: rgba(186, 26, 26, 0.05); border-color: rgba(186, 26, 26, 0.12);">
                        <div>
                            <div class="fw-bold text-danger mb-1">2FA Enforcement</div>
                            <div class="small text-muted">Require TOTP or SMS verification for all administrator
                                levels.</div>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input checked class="form-check-input" style="width: 2.75rem; height: 1.4rem;"
                                type="checkbox" />
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <label class="form-label mb-0">Session Timeout</label>
                            <span class="fw-bold text-primary">15 Minutes</span>
                        </div>
                        <input class="form-range" max="60" min="5" type="range" value="15" />
                        <div class="d-flex justify-content-between mt-1 text-muted"
                            style="font-size: 10px; text-transform: uppercase;">
                            <span>5 min</span>
                            <span>15 min</span>
                            <span>30 min</span>
                            <span>60 min</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="filter-section d-flex flex-column flex-md-row align-items-center justify-content-between gap-4">
            <div class="d-flex align-items-center gap-4">
                <div class="metric-icon bg-primary-subtle text-primary mb-0">
                    <span class="material-symbols-outlined">shield_person</span>
                </div>
                <div>
                    <h4 class="h5 fw-bold mb-1">Safe Haven Protocol</h4>
                    <p class="small text-muted mb-0">Configuration changes are audited and retained for 24 months to
                        protect survivor safety and platform integrity.</p>
                </div>
            </div>
            <div class="d-flex gap-3">
                <button class="btn btn-link text-muted text-decoration-none fw-bold px-4">Discard Changes</button>
                <button class="btn btn-haven-primary px-5">Save Environment Changes</button>
            </div>
        </div>
    </div>
</div>
<?php
renderadminFooter();
?>