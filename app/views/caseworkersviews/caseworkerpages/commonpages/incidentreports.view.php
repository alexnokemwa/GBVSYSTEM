<?php
if (!function_exists('incidentPriorityBadge')) {
    function incidentPriorityBadge($priority)
    {
        $normalizedPriority = strtolower(trim((string) $priority));

        if ($normalizedPriority === 'critical') {
            return ['CRITICAL', 'bg-danger-subtle text-danger'];
        }

        if ($normalizedPriority === 'urgent') {
            return ['URGENT', 'bg-warning-subtle text-warning'];
        }

        return ['STANDARD', 'bg-secondary-subtle text-secondary'];
    }
}

$reportCases = $all_cases ?? [];
$reportCasesPayload = [];
$hotspotPayload = [];
$staffingReadiness = $staffing_readiness ?? [];

if (!empty($reportCases)) {
    foreach ($reportCases as $reportCase) {
        $reportStatus = $reportCase->status ?? 'Pending';
        $normalizedReportStatus = strtolower(trim((string) $reportStatus));
        $reportPriority = $reportCase->priority ?? 'Standard';
        [$priorityLabel] = incidentPriorityBadge($reportPriority);

        $reportCasesPayload[] = [
            'case_number' => $reportCase->case_number ?? '',
            'incident_date' => !empty($reportCase->incident_date) ? date("M d, Y", strtotime($reportCase->incident_date)) : 'N/A',
            'incident_type' => $reportCase->incident_type ?? '',
            'priority' => $priorityLabel,
            'status' => $reportStatus,
            'latest_description' => $reportCase->latest_description ?? 'No updates recorded',
            'county' => $reportCase->county ?? '',
            'ward' => $reportCase->ward ?? '',
            'village' => $reportCase->village ?? '',
            'latitude' => $reportCase->latitude ?? '',
            'longitude' => $reportCase->longitude ?? '',
            'resolved_group' => $normalizedReportStatus === 'closed' ? 'Resolved' : 'Open',
        ];
    }
}

if (!empty($hotspots)) {
    foreach ($hotspots as $hotspot) {
        $locationLabel = $hotspot->village;
        if (!empty($hotspot->ward) && $hotspot->ward !== $hotspot->village) {
            $locationLabel .= ', ' . $hotspot->ward;
        }
        $hotspotPayload[] = [
            'village' => $locationLabel,
            'count' => (int) ($hotspot->count ?? 0),
            'critical_count' => (int) ($hotspot->critical_count ?? 0),
            'latitude' => $hotspot->latitude,
            'longitude' => $hotspot->longitude,
        ];
    }
}

rendercaseworkerHeader();
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<style>
    #incidentHotspotsMap {
        height: 220px;
        width: 100%;
    }
</style>
<?php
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
                <?= __('incident_reports_triage_label', 'Incident Reports Triage') ?> logged as <?= esc($user->full_name ?? '') ?>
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
                            <div class="d-flex gap-2 mt-2 mt-sm-0">
                                <div class="dropdown">
                                    <button type="button"
                                        class="btn btn-link text-primary text-decoration-none fw-semibold d-flex align-items-center gap-1 p-0"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="material-symbols-outlined fs-6">filter_list</span>
                                        <?= __('filter_view', 'Filter View') ?>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#"
                                                onclick="filterIncidentReports('all'); return false;">All Cases</a></li>
                                        <li><a class="dropdown-item" href="#"
                                                onclick="filterIncidentReports('CRITICAL'); return false;">Critical Priority</a>
                                        </li>
                                        <li><a class="dropdown-item" href="#"
                                                onclick="filterIncidentReports('URGENT'); return false;">Urgent Priority</a></li>
                                        <li><a class="dropdown-item" href="#"
                                                onclick="filterIncidentReports('STANDARD'); return false;">Standard Priority</a>
                                        </li>
                                    </ul>
                                </div>
                                <button type="button"
                                    class="btn btn-primary rounded-pill px-3 py-1 small fw-bold shadow-sm"
                                    onclick="generateIncidentSecureReport()">
                                    <?= __('generate_secure_report', 'Generate Secure Report') ?>
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="incidentReportsTable">
                                <thead class="bg-light">
                                    <tr class="small text-muted fw-semibold">
                                        <th class="ps-4 py-3 border-0"><?= __('reporter_id', 'Reporter ID') ?></th>
                                        <th class="px-3 py-3 border-0"><?= __('category', 'Category') ?></th>
                                        <th class="px-3 py-3 border-0"><?= __('location', 'Location') ?></th>
                                        <th class="px-3 py-3 border-0"><?= __('priority', 'Priority') ?></th>
                                        <th class="px-3 py-3 border-0"><?= __('latest_update', 'Latest Update') ?></th>
                                        <th class="px-3 py-3 border-0"><?= __('status', 'Status') ?></th>
                                        <th class="px-3 py-3 border-0"><?= __('time', 'Time') ?></th>
                                        <th class="pe-4 py-3 border-0"><?= __('action', 'Action') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($cases)): ?>
                                        <?php foreach ($cases as $case): ?>
                                            <?php
                                            [$priorityLabel, $priorityClass] = incidentPriorityBadge($case->priority ?? 'Standard');
                                            $latestDescription = $case->latest_description ?? 'No updates recorded';
                                            $truncatedDescription = strlen($latestDescription) > 60 ? substr($latestDescription, 0, 60) . '...' : $latestDescription;
                                            ?>
                                            <tr class="border-bottom" data-priority="<?= esc($priorityLabel) ?>">
                                                <td class="ps-4 py-3 fw-semibold text-primary"><?= esc($case->case_number) ?>
                                                </td>
                                                <td class="px-3 py-3 small"><?= esc($case->incident_type) ?></td>
                                                <td class="px-3 py-3 small"><?= esc($case->village) ?></td>
                                                <td class="px-3 py-3">
                                                    <span class="badge <?= $priorityClass ?> rounded-pill px-3 py-1 fw-semibold"
                                                        style="font-size: 0.65rem;"><?= esc($priorityLabel) ?></span>
                                                </td>
                                                <td class="px-3 py-3 text-muted small"><?= esc($truncatedDescription) ?></td>
                                                <td class="px-3 py-3 small fw-semibold"><?= esc($case->status ?? 'Pending') ?>
                                                </td>
                                                <td class="px-3 py-3 text-muted small">
                                                    <?= !empty($case->created_at) ? date("M d, H:i", strtotime($case->created_at)) : date("M d, H:i", strtotime($case->incident_date)) ?>
                                                </td>
                                                <td class="pe-4 py-3">
                                                    <button type="button"
                                                        class="btn btn-link text-primary text-decoration-none fw-semibold p-0"
                                                        onclick="showIncidentCaseDetails('<?= esc($case->caseid) ?>')"><?= __('review', 'Review') ?></button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center py-5 text-muted small">
                                                <?= __('no_incidents_reported', 'No incidents reported in your locality.') ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white border-0 py-3 px-4 d-flex flex-wrap justify-content-between align-items-center">
                            <span class="small text-muted mb-2 mb-sm-0">
                                <?= sprintf(__('showing_cases_in_locality', 'Showing %d cases in your locality'), $total_cases ?? count($cases ?? [])) ?>
                            </span>
                            <?php if (!empty($pager)): ?>
                                <div>
                                    <?php
                                    $pager->ul_class = 'pagination mb-0';
                                    $pager->li_class = 'page-item';
                                    $pager->a_class = 'page-link';
                                    $pager->display(count($cases ?? []));
                                    ?>
                                </div>
                            <?php endif; ?>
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
                            <div class="position-relative">
                                <div id="incidentHotspotsMap"></div>
                                <div
                                    class="position-absolute bottom-0 start-0 m-3 bg-white bg-opacity-90 backdrop-blur-sm px-3 py-1 rounded-pill small fw-bold text-primary shadow-sm">
                                    <?= __('live_intel_feed', 'Live Intel Feed') ?>
                                </div>
                            </div>
                            <div class="p-4">
                                <?php if (!empty($hotspots)): ?>
                                    <?php $maxHotspotCount = max(array_map(fn($item) => (int) ($item->count ?? 0), $hotspots)); ?>
                                    <?php foreach ($hotspots as $index => $hotspot): ?>
                                        <?php
                                        $barWidth = $maxHotspotCount > 0 ? round(($hotspot->count / $maxHotspotCount) * 100) : 0;
                                        $barClass = ($hotspot->critical_count ?? 0) > 0 ? 'bg-danger' : 'bg-primary';
                                        $displayLocation = $hotspot->village;
                                        if (!empty($hotspot->ward) && $hotspot->ward !== $hotspot->village) {
                                            $displayLocation .= ', ' . $hotspot->ward;
                                        }
                                        ?>
                                        <div
                                            class="d-flex justify-content-between align-items-center <?= $index < count($hotspots) - 1 ? 'mb-3' : '' ?>">
                                            <span class="small fw-medium"><?= esc($displayLocation) ?></span>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="small text-muted"><?= (int) $hotspot->count ?></span>
                                                <div class="bg-light rounded-pill overflow-hidden"
                                                    style="width: 100px; height: 6px;">
                                                    <div class="<?= $barClass ?> h-100 rounded-pill"
                                                        style="width: <?= $barWidth ?>%;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="small text-muted mb-0"><?= __('no_incidents_reported', 'No incidents reported in your locality.') ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Staffing Readiness -->
                        <div class="card border-0 shadow-sm p-4" style="border-radius: 1rem;">
                            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined text-success">verified_user</span>
                                <?= __('staffing_readiness', 'Staffing Readiness') ?>
                            </h6>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($staffingReadiness as $member): ?>
                                    <?php
                                    $activeCount = (int) ($member->active ?? 0);
                                    $pendingCount = (int) ($member->pending ?? 0);
                                    $suspendedCount = (int) ($member->suspended ?? 0);
                                    $hasShortage = $activeCount === 0;
                                    $cardClass = $hasShortage ? 'opacity-75' : '';
                                    $iconTone = $hasShortage ? 'text-secondary' : 'text-success';
                                    $iconBgTone = $hasShortage ? 'bg-secondary bg-opacity-10' : 'bg-success bg-opacity-10';
                                    $indicatorClass = $hasShortage ? 'bg-danger' : 'bg-success';
                                    ?>
                                    <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 <?= $cardClass ?>">
                                        <div class="<?= $iconBgTone ?> rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                            style="width: 40px; height: 40px;">
                                            <span class="material-symbols-outlined <?= $iconTone ?>"><?= esc($member->icon) ?></span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="small fw-bold mb-0"><?= esc($member->label) ?></p>
                                            <p class="small <?= $hasShortage ? 'text-danger' : 'text-muted' ?> mb-0">
                                                <?= sprintf('%d Active / %d Pending / %d Suspended', $activeCount, $pendingCount, $suspendedCount) ?>
                                            </p>
                                        </div>
                                        <div class="<?= $indicatorClass ?> rounded-circle" style="width: 8px; height: 8px;"></div>
                                    </div>
                                <?php endforeach; ?>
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
<script>
    const incidentReportCases = <?= json_encode($reportCasesPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const incidentHotspots = <?= json_encode($hotspotPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

    function initIncidentHotspotsMap() {
        const mapElement = document.getElementById('incidentHotspotsMap');
        if (!mapElement || typeof L === 'undefined') {
            return;
        }

        const defaultLat = -1.286389;
        const defaultLng = 36.817223;
        const map = L.map('incidentHotspotsMap', {
            scrollWheelZoom: false
        }).setView([defaultLat, defaultLng], 11);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const points = incidentHotspots.filter((item) => item.latitude !== null && item.longitude !== null);
        const bounds = [];

        points.forEach((item) => {
            const isCritical = (item.critical_count || 0) > 0;
            const color = isCritical ? '#dc3545' : '#0d6efd';

            const marker = L.marker([item.latitude, item.longitude], {
                icon: L.divIcon({
                    className: 'hotspot-marker',
                    html: `<div style="background:${color};width:16px;height:16px;border-radius:50%;border:2px solid white;box-shadow:0 2px 4px rgba(0,0,0,0.3);"></div>`,
                    iconSize: [16, 16],
                    iconAnchor: [8, 8]
                })
            }).addTo(map);

            marker.bindPopup(`
                <strong>${escapeIncidentHtml(item.village)}</strong><br>
                Cases: ${escapeIncidentHtml(item.count)}<br>
                Critical: ${escapeIncidentHtml(item.critical_count)}
            `);

            bounds.push([item.latitude, item.longitude]);
        });

        if (bounds.length > 0) {
            map.fitBounds(bounds, { padding: [20, 20] });
        }
    }

    function getIncidentStatusPillClass(status) {
        const normalizedStatus = (status || '').trim().toLowerCase();

        if (['closed', 'resolved'].includes(normalizedStatus)) {
            return 'status-closed';
        }

        if (['in progress', 'under investigation', 'active'].includes(normalizedStatus)) {
            return 'status-in-progress';
        }

        return 'status-pending';
    }

    function filterIncidentReports(priority) {
        const rows = document.querySelectorAll('#incidentReportsTable tbody tr[data-priority]');

        rows.forEach((row) => {
            if (priority === 'all' || row.dataset.priority === priority) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function escapeIncidentHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    async function showIncidentCaseDetails(caseId) {
        const modalEl = document.getElementById('incidentCaseDetailsModal');
        const myModal = new bootstrap.Modal(modalEl);

        document.getElementById('incident_detail_case_number').innerText = 'Loading...';
        document.getElementById('incident_detail_status_badge').innerHTML = '';
        document.getElementById('incident_detail_timeline').innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>';

        myModal.show();

        try {
            const response = await fetch('<?= ROOTCASEWORKERS ?>/incidentreports/get_case_details/' + caseId);
            const data = await response.json();

            if (data.error) {
                alert(data.error);
                myModal.hide();
                return;
            }

            const latestUpdate = data.latest_update || (data.updates && data.updates.length > 0 ? data.updates[0] : null);
            document.getElementById('incident_detail_case_number').innerText = data.case_number;
            document.getElementById('incident_detail_incident_type').innerText = data.incident_type;
            document.getElementById('incident_detail_date').innerText = data.created_at_fmt;
            document.getElementById('incident_detail_location').innerText = (data.village || '') + ', ' + (data.ward || '') + ', ' + (data.county || '') + ', ' + (data.latitude || '') + ', ' + (data.longitude || '');
            document.getElementById('incident_detail_description').innerText = latestUpdate?.update_description || data.description || 'No description available.';

            const statusBadge = document.getElementById('incident_detail_status_badge');
            if (latestUpdate?.status) {
                statusBadge.innerHTML = `<span class="status-pill ${getIncidentStatusPillClass(latestUpdate.status)}">${latestUpdate.status}</span>`;
            } else {
                statusBadge.innerHTML = '';
            }

            let timelineHtml = '';
            if (data.updates && data.updates.length > 0) {
                data.updates.forEach(update => {
                    timelineHtml += `
                        <div class="timeline-item pb-3 position-relative ps-4 border-start">
                            <div class="timeline-dot position-absolute bg-primary rounded-circle" style="width: 12px; height: 12px; left: -6.5px; top: 5px;"></div>
                            <div class="fw-bold small mb-1">${update.status}</div>
                            <p class="small text-muted mb-1">${update.update_description}</p>
                            <small class="text-xs text-muted opacity-75">${new Date(update.created_at).toLocaleString()}</small>
                        </div>
                    `;
                });
            } else {
                timelineHtml = '<p class="small text-muted">No updates recorded yet.</p>';
            }

            document.getElementById('incident_detail_timeline').innerHTML = timelineHtml;
        } catch (error) {
            console.error(error);
            alert('Failed to fetch case details.');
        }
    }

    function generateIncidentSecureReport() {
        const reportWindow = window.open('', '_blank', 'width=1100,height=800');
        if (!reportWindow) {
            alert('Unable to open the report window. Please allow pop-ups and try again.');
            return;
        }

        const criticalCases = incidentReportCases.filter((item) => item.priority === 'CRITICAL').length;
        const pendingCases = incidentReportCases.filter((item) => item.status === 'Pending').length;
        const resolvedCases = incidentReportCases.filter((item) => item.resolved_group === 'Resolved').length;

        const rowsHtml = incidentReportCases.length
            ? incidentReportCases.map((item) => `
                <tr>
                    <td>${escapeIncidentHtml(item.case_number)}</td>
                    <td>${escapeIncidentHtml(item.incident_date)}</td>
                    <td>${escapeIncidentHtml(item.incident_type)}</td>
                    <td>${escapeIncidentHtml(item.priority)}</td>
                    <td>${escapeIncidentHtml(item.status)}</td>
                    <td>${escapeIncidentHtml(item.latest_description)}</td>
                    <td>${escapeIncidentHtml([item.village, item.ward, item.county].filter(Boolean).join(', '))}
                        <div style="margin-top:6px; font-size:12px; color:#64748b;">
                            ${item.latitude && item.longitude ? 'Available coordinates login required' : 'No coordinates found'}
                        </div>
                    </td>
                </tr>
            `).join('')
            : `<tr><td colspan="7" style="text-align:center; color:#64748b;">No incidents reported in your locality.</td></tr>`;

        reportWindow.document.write(`
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <title>Incident Secure Report</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 32px; color: #0f172a; }
                    .header { display:flex; justify-content:space-between; align-items:flex-start; gap:24px; margin-bottom:24px; }
                    .title { font-size: 28px; font-weight: 700; margin: 0 0 8px; }
                    .subtitle { color:#475569; margin:0; }
                    .badge { display:inline-block; padding:6px 12px; border-radius:999px; background:#dbeafe; color:#1d4ed8; font-weight:700; font-size:12px; text-transform:uppercase; }
                    .summary { display:grid; grid-template-columns: repeat(3, 1fr); gap:16px; margin:24px 0; }
                    .card { border:1px solid #e2e8f0; border-radius:16px; padding:16px; background:#f8fafc; }
                    .card-label { font-size:12px; text-transform:uppercase; color:#64748b; font-weight:700; margin-bottom:8px; }
                    .card-value { font-size:28px; font-weight:700; }
                    table { width:100%; border-collapse:collapse; margin-top:24px; }
                    th, td { border:1px solid #e2e8f0; padding:12px; text-align:left; vertical-align:top; }
                    th { background:#f8fafc; font-size:12px; text-transform:uppercase; letter-spacing:0.05em; color:#475569; }
                    .footer { margin-top:24px; color:#64748b; font-size:12px; }
                    @media print { body { margin: 16px; } }
                </style>
            </head>
            <body>
                <div class="header">
                    <div>
                        <p class="badge">Secure Incident Report</p>
                        <h1 class="title">Incident Reports Triage Printout</h1>
                        <p class="subtitle">Generated on ${escapeIncidentHtml(new Date().toLocaleString())}</p>
                    </div>
                    <div>
                        <button onclick="window.print()">Print Report</button>
                    </div>
                </div>

                <div class="summary">
                    <div class="card">
                        <div class="card-label">Critical Priority</div>
                        <div class="card-value">${criticalCases}</div>
                    </div>
                    <div class="card">
                        <div class="card-label">Pending Triage</div>
                        <div class="card-value">${pendingCases}</div>
                    </div>
                    <div class="card">
                        <div class="card-label">Resolved</div>
                        <div class="card-value">${resolvedCases}</div>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Case ID</th>
                            <th>Incident Date</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Latest Update</th>
                            <th>Location</th>
                        </tr>
                    </thead>
                    <tbody>${rowsHtml}</tbody>
                </table>

                <p class="footer">This document is intended for authorized caseworkers and reflects the latest incident update available at generation time.</p>
            </body>
            </html>
        `);
        reportWindow.document.close();
    }

    document.addEventListener('DOMContentLoaded', function () {
        initIncidentHotspotsMap();
    });
</script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<div class="modal fade" id="incidentCaseDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-light border-0 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">visibility</span>
                    <h5 class="modal-title fw-bold" id="incident_detail_case_number">Case Details</h5>
                    <div id="incident_detail_status_badge"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-7">
                        <section class="mb-4">
                            <h6 class="fw-bold text-uppercase small text-muted mb-3">Incident Information</h6>
                            <div class="card bg-light border-0 p-3">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="d-block small text-muted">Type</label>
                                        <span class="fw-bold" id="incident_detail_incident_type">N/A</span>
                                    </div>
                                    <div class="col-6">
                                        <label class="d-block small text-muted">Date Reported</label>
                                        <span class="fw-bold small" id="incident_detail_date">N/A</span>
                                    </div>
                                    <div class="col-12">
                                        <label class="d-block small text-muted">Location</label>
                                        <span class="fw-bold small" id="incident_detail_location">N/A</span>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section>
                            <h6 class="fw-bold text-uppercase small text-muted mb-3">Description</h6>
                            <p class="small text-dark" id="incident_detail_description"
                                style="white-space: pre-line; line-height: 1.6;"></p>
                        </section>
                    </div>
                    <div class="col-md-5">
                        <h6 class="fw-bold text-uppercase small text-muted mb-3">Case History</h6>
                        <div id="incident_detail_timeline" class="ps-2"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary fw-bold px-4 rounded-pill"
                    data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php

rendercaseworkerFooter();
?>
