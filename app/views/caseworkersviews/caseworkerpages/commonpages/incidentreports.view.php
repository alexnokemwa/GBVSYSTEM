<?php
// reader caseworker header
rendercaseworkerHeader();
?>

<?php
//<!-- Desktop Sidebar (Hidden on Mobile) -->

//<!-- Offcanvas Sidebar for Mobile and  -->

rendercaseworkerNav();
?>


<!-- Main Content Area -->
<main class="main-content">
    <!-- Top Navbar (from reference) -->
    <header class="top-navbar d-flex align-items-center justify-content-between px-3 px-lg-4">
        <div class="d-flex align-items-center gap-2">
            <button aria-controls="mobileSidebar" class="btn d-lg-none p-0 border-0 me-2"
                data-bs-target="#mobileSidebar" data-bs-toggle="offcanvas" type="button">
                <span class="material-symbols-outlined fs-2">menu</span>
            </button>
            <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">
                <?= __('incident_reports_triage_label', 'Incident Reports Triage') ?>
            </h2>
            <h2 class="h6 fw-bold mb-0 text-primary d-sm-none"><?= __('incident_reports_triage_short', 'Triage') ?></h2>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-4">
            <div class="search-bar d-none d-md-flex align-items-center">
                <span class="material-symbols-outlined text-muted fs-5">search</span>
                <input class="form-control form-control-sm"
                    placeholder="<?= __('search_case_id', 'Search case ID...') ?>" type="text" />
            </div>
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <button class="btn p-0 text-muted border-0"><span
                        class="material-symbols-outlined">notifications</span></button>
                <button class="btn p-0 text-muted border-0 d-none d-sm-block"><span
                        class="material-symbols-outlined">help_outline</span></button>
                <div class="rounded-circle overflow-hidden bg-light" style="width: 32px; height: 32px;">
                    <img alt="Profile" class="w-100 h-100 object-fit-cover"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCj3T1--qwHklSTMCblRgXEPWSWL7w0Orek9F4qlM6h-J6p5Od4IlibTUSq89RWEYxtU8kIGuDOzazEMSWAl1HFf1_IymcKGq7wG6tNZrgIWhINPG9qIpxNIt0EWgcohcT3qUtZvAIGI9f1IcGDQuWkQI7Z0ldQm1H3E2aPFLNMZQ7aA1n5FCXzvV_5F_KeZuyX9LMUzy9P9R6fJ6tla7LubkDvtmMF1OrxD_6FEQs2ddf2cscH_KGptEoGGdxq99kfP6cNneZKgnKa" />
                </div>
            </div>
        </div>
    </header>

    <div class="container-fluid p-3 p-lg-4">
        <div class="mx-auto" style="max-width: 1200px;">

            <!-- Header Section -->
            <div class="mb-4 mb-lg-5">
                <h1 class="display-6 fw-bold text-dark"><?= __('incident_reports_triage', 'Incident Reports Triage') ?>
                </h1>
                <p class="text-muted mt-2 fs-5">
                    <?= __('incident_reports_triage_desc', 'Real-time surveillance and rapid response coordination for Kenya regions.') ?>
                </p>
            </div>

            <!-- Triage Bento Grid - 3 Cards -->
            <div class="row g-4 mb-5">
                <!-- Critical Priority Card -->
                <div class="col-md-4">
                    <div class="card border-0 h-100 p-3 p-lg-4 position-relative overflow-hidden"
                        style="border-radius: 0.75rem; background-color: #fce4e4; border-left: 6px solid #dc3545;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="material-symbols-outlined text-danger" style="font-size: 2rem;">warning</span>
                            <span
                                class="badge bg-danger px-3 py-1 rounded-pill small fw-bold"><?= __('urgent', 'URGENT') ?></span>
                        </div>
                        <h5 class="fw-bold text-dark mb-1"><?= __('critical_priority', 'Critical Priority') ?></h5>
                        <p class="display-4 fw-bold text-dark mt-1 mb-1"><?= sprintf("%02d", $stats['critical'] ?? 0) ?>
                        </p>
                        <p class="small text-dark opacity-75 mb-0">
                            <?= __('unassigned_high_risk_cases', 'Unassigned high-risk cases in your area.') ?></p>
                    </div>
                </div>

                <!-- Pending Triage Card -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4"
                        style="border-radius: 0.75rem; border-left: 6px solid #0d6efd;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="material-symbols-outlined text-primary"
                                style="font-size: 2rem;">pending_actions</span>
                        </div>
                        <h5 class="fw-bold text-dark mb-1"><?= __('pending_triage', 'Pending Triage') ?></h5>
                        <p class="display-4 fw-bold text-primary mt-1 mb-1">
                            <?= sprintf("%02d", $stats['pending'] ?? 0) ?>
                        </p>
                        <p class="small text-muted mb-0">
                            <?= __('pending_triage_desc', 'Cases awaiting review in your locality.') ?>
                        </p>
                    </div>
                </div>

                <!-- Resolved Today Card -->
                <div class="col-md-4">
                    <div class="card border-0 h-100 p-3 p-lg-4"
                        style="border-radius: 0.75rem; background-color: #d1e7dd; border-left: 6px solid #198754;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="material-symbols-outlined text-success"
                                style="font-size: 2rem; font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <h5 class="fw-bold text-dark mb-1"><?= __('resolved_today', 'Resolved Today') ?></h5>
                        <p class="display-4 fw-bold text-dark mt-1 mb-1"><?= sprintf("%02d", $stats['resolved'] ?? 0) ?>
                        </p>
                        <p class="small text-dark opacity-75 mb-0">
                            <?= __('resolved_today_desc', 'Successfully closed cases in your region.') ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Two Column Layout: Pipeline Table + Side Panel -->
            <div class="row g-4">
                <!-- Left Column: Incoming Pipeline Table -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                        <div
                            class="card-header bg-white border-0 pt-4 pb-3 px-4 d-flex flex-wrap justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0"><?= __('incoming_pipeline', 'Incoming Pipeline') ?></h5>
                            <button
                                class="btn btn-link text-primary text-decoration-none fw-semibold d-flex align-items-center gap-1 p-0">
                                <span class="material-symbols-outlined fs-6">filter_list</span>
                                <?= __('filter_view', 'Filter View') ?>
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr class="small text-muted fw-semibold">
                                        <th class="ps-4 py-3 border-0"><?= __('reporter_id', 'Reporter ID') ?></th>
                                        <th class="px-3 py-3 border-0"><?= __('category', 'Category') ?></th>
                                        <th class="px-3 py-3 border-0"><?= __('location', 'Location') ?></th>
                                        <th class="px-3 py-3 border-0"><?= __('priority', 'Priority') ?></th>
                                        <th class="px-3 py-3 border-0"><?= __('time', 'Time') ?></th>
                                        <th class="pe-4 py-3 border-0"><?= __('action', 'Action') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($cases)): ?>
                                        <?php foreach ($cases as $case): ?>
                                            <tr class="border-bottom">
                                                <td class="ps-4 py-3 fw-semibold text-primary"><?= esc($case->case_number) ?>
                                                </td>
                                                <td class="px-3 py-3 small"><?= esc($case->incident_type) ?></td>
                                                <td class="px-3 py-3 small"><?= esc($case->village) ?></td>
                                                <td class="px-3 py-3">
                                                    <?php
                                                    $priority = 'MEDIUM';
                                                    $priorityClass = 'bg-secondary-subtle text-secondary';
                                                    // Example logic for priority
                                                    if (stripos($case->incident_type, 'sexual') !== false || stripos($case->incident_type, 'physical') !== false) {
                                                        $priority = 'CRITICAL';
                                                        $priorityClass = 'bg-danger-subtle text-danger';
                                                    }
                                                    ?>
                                                    <span class="badge <?= $priorityClass ?> rounded-pill px-3 py-1 fw-semibold"
                                                        style="font-size: 0.65rem;"><?= $priority ?></span>
                                                </td>
                                                <td class="px-3 py-3 text-muted small">
                                                    <?= date("M d, H:i", strtotime($case->incident_date)) ?>
                                                </td>
                                                <td class="pe-4 py-3">
                                                    <button
                                                        class="btn btn-link text-primary text-decoration-none fw-semibold p-0"><?= __('review', 'Review') ?></button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted small">
                                                <?= __('no_incidents_reported', 'No incidents reported in your locality.') ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Geographic Hotspots + Staffing Readiness -->
                <div class="col-lg-4">
                    <div class="d-flex flex-column gap-4">
                        <!-- Geographic Hotspots Map Container -->
                        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 1rem;">
                            <div
                                class="bg-light px-4 py-3 d-flex justify-content-between align-items-center border-bottom">
                                <h6 class="fw-bold mb-0"><?= __('geographic_hotspots', 'Geographic Hotspots') ?></h6>
                                <span class="material-symbols-outlined text-primary">my_location</span>
                            </div>
                            <div class="position-relative" style="height: 180px;">
                                <img class="w-100 h-100 object-fit-cover" style="object-fit: cover;"
                                    alt="Map of Kenya regions with activity indicators"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCP981rOQWJ0sTGnqJZSJHTsUmWE0HczV251QkyZ_EzwJWpoELwzj7Ra7cyNLQ0aUi369qDCOejKsPHYzQWBI0W44xsfCsIqARNr1sRzMc4cU2ayAzrIGC6rcAcaoWy7WZ0GBH4oOdtzIEL4K8dfbxDPvWTjDfI4oRvUlngoyj0lVTtbenFxJBSV7jnCyrk8wzDL5o5tI-FFZYnHPzCwhJ0IW5u3OWhGBY_EJqkyuidHnBuLAK7moV41R2DZMHhqjuyq1Q9yx6CUXwY" />
                                <div
                                    class="position-absolute bottom-0 start-0 m-3 bg-white bg-opacity-90 backdrop-blur-sm px-3 py-1 rounded-pill small fw-bold text-primary shadow-sm">
                                    <?= __('live_intel_feed', 'Live Intel Feed') ?>
                                </div>
                            </div>
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="small fw-medium"><?= __('nairobi_west', 'Nairobi West') ?></span>
                                    <div class="bg-light rounded-pill overflow-hidden"
                                        style="width: 100px; height: 6px;">
                                        <div class="bg-danger h-100 rounded-pill" style="width: 85%;"></div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small fw-medium"><?= __('coast_region', 'Coast Region') ?></span>
                                    <div class="bg-light rounded-pill overflow-hidden"
                                        style="width: 100px; height: 6px;">
                                        <div class="bg-primary h-100 rounded-pill" style="width: 40%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Staffing Readiness -->
                        <div class="card border-0 shadow-sm p-4" style="border-radius: 1rem;">
                            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined text-success">verified_user</span>
                                <?= __('staffing_readiness', 'Staffing Readiness') ?>
                            </h6>
                            <div class="d-flex flex-column gap-3">
                                <!-- Counseling Team -->
                                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
                                    <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                        style="width: 40px; height: 40px;">
                                        <span class="material-symbols-outlined text-success">psychology</span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="small fw-bold mb-0"><?= __('counseling_team', 'Counseling Team') ?>
                                        </p>
                                        <p class="small text-muted mb-0">
                                            <?= __('counseling_team_status', '12 Active / 4 Standby') ?>
                                        </p>
                                    </div>
                                    <div class="bg-success rounded-circle" style="width: 8px; height: 8px;"></div>
                                </div>
                                <!-- Legal Aid -->
                                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                        style="width: 40px; height: 40px;">
                                        <span class="material-symbols-outlined text-primary">gavel</span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="small fw-bold mb-0"><?= __('legal_aid', 'Legal Aid') ?></p>
                                        <p class="small text-muted mb-0">
                                            <?= __('legal_aid_status', '5 Active / 2 Standby') ?>
                                        </p>
                                    </div>
                                    <div class="bg-success rounded-circle" style="width: 8px; height: 8px;"></div>
                                </div>
                                <!-- Emergency Medics - Critical Shortage -->
                                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 opacity-75">
                                    <div class="bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                        style="width: 40px; height: 40px;">
                                        <span class="material-symbols-outlined text-secondary">local_hospital</span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="small fw-bold mb-0"><?= __('emergency_medics', 'Emergency Medics') ?>
                                        </p>
                                        <p class="small text-danger mb-0">
                                            <?= __('critical_shortage', 'Critical Shortage: 0 Active') ?>
                                        </p>
                                    </div>
                                    <div class="bg-danger rounded-circle" style="width: 8px; height: 8px;"></div>
                                </div>
                            </div>
                            <button
                                class="btn btn-link text-primary text-decoration-none fw-semibold small mt-4 p-0 w-100 text-center">
                                <?= __('request_backup_support', 'Request Backup Support') ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>
<?php

rendercaseworkerFooter();
?>