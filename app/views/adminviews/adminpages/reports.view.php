<?php
renderadminHeader();
$selectedReport = $selected_report ?? 'cases';
$reportTypes = $report_types ?? [];
$filters = $filters ?? [];
$data = $data ?? [];
$counties = $counties ?? [];
$incidentTypes = $incident_types ?? [];
?>
<?php
renderadminNav();
?>
<!-- Main Content -->
<div id="main-content">
    <?php renderadminTopnav(); ?>
    <div class="p-4 p-lg-5">
        <!-- Header -->
        <div class="row align-items-end mb-5 gy-4">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2" style="font-size: 12px; font-weight: 500;">
                        <li class="breadcrumb-item text-muted">Console</li>
                        <li aria-current="page" class="breadcrumb-item active text-primary">Reports Center</li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black mb-2">Reports Center</h1>
                <p class="text-muted mb-0" style="max-width: 600px;">Generate comprehensive reports. Choose a category
                    and apply filters.</p>
            </div>
        </div>

        <!-- Report Type Selector & Filters -->
        <div class="row g-4 mb-5">
            <div class="col-12">
                <div class="table-container shadow-sm">
                    <div class="table-inner">
                        <h5 class="fw-bold mb-4">Select Report Type</h5>
                        <form method="get" id="reportForm">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-uppercase">Report Category</label>
                                    <select class="form-select" id="reportType" name="report" required>
                                        <?php foreach ($reportTypes as $key => $type): ?>
                                            <option value="<?= esc($key) ?>" <?= $selectedReport === $key ? 'selected' : '' ?>>
                                                <?= esc($type['label']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <?php
                                $currentFilters = $reportTypes[$selectedReport]['filters'] ?? [];
                                ?>
                                <div class="col-12 mt-3">
                                    <div class="row g-3">
                                        <?php if (in_array('date_from', $currentFilters)): ?>
                                            <div class="col-md-2">
                                                <label class="form-label small fw-bold text-uppercase">From Date</label>
                                                <input type="date" class="form-control" name="date_from"
                                                    value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label small fw-bold text-uppercase">To Date</label>
                                                <input type="date" class="form-control" name="date_to"
                                                    value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>">
                                            </div>
                                        <?php endif; ?>

                                        <?php if (in_array('county', $currentFilters)): ?>
                                            <div class="col-md-2">
                                                <label class="form-label small fw-bold text-uppercase">County</label>
                                                <select class="form-select" name="county">
                                                    <option value="">All Counties</option>
                                                    <?php foreach ($counties as $c): ?>
                                                        <option value="<?= htmlspecialchars($c->county) ?>"
                                                            <?= (isset($filters['county']) && $filters['county'] === $c->county) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($c->county) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (in_array('incident_type', $currentFilters)): ?>
                                            <div class="col-md-2">
                                                <label class="form-label small fw-bold text-uppercase">Incident Type</label>
                                                <select class="form-select" name="incident_type">
                                                    <option value="">All Types</option>
                                                    <?php foreach ($incidentTypes as $t): ?>
                                                        <option value="<?= htmlspecialchars($t->incident_type) ?>"
                                                            <?= (isset($filters['incident_type']) && $filters['incident_type'] === $t->incident_type) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($t->incident_type) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (in_array('priority', $currentFilters)): ?>
                                            <div class="col-md-2">
                                                <label class="form-label small fw-bold text-uppercase">Priority</label>
                                                <select class="form-select" name="priority">
                                                    <option value="">All</option>
                                                    <option value="Critical" <?= (isset($filters['priority']) && $filters['priority'] === 'Critical') ? 'selected' : '' ?>>Critical
                                                    </option>
                                                    <option value="Urgent" <?= (isset($filters['priority']) && $filters['priority'] === 'Urgent') ? 'selected' : '' ?>>Urgent
                                                    </option>
                                                    <option value="Standard" <?= (isset($filters['priority']) && $filters['priority'] === 'Standard') ? 'selected' : '' ?>>Standard
                                                    </option>
                                                </select>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (in_array('status', $currentFilters)): ?>
                                            <div class="col-md-2">
                                                <label class="form-label small fw-bold text-uppercase">Status</label>
                                                <select class="form-select" name="status">
                                                    <option value="">All</option>
                                                    <?php
                                                    $statuses = $selectedReport === 'caseworkers' ? ['active', 'pending', 'suspended'] : (['Open', 'In Progress', 'Resolved']);
                                                    foreach ($statuses as $s):
                                                        ?>
                                                        <option value="<?= esc($s) ?>" <?= (isset($filters['status']) && $filters['status'] === $s) ? 'selected' : '' ?>>
                                                            <?= ucwords(str_replace('_', ' ', esc($s))) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (in_array('org_type', $currentFilters)): ?>
                                            <div class="col-md-2">
                                                <label class="form-label small fw-bold text-uppercase">Organization
                                                    Type</label>
                                                <select class="form-select" name="org_type">
                                                    <option value="">All Types</option>
                                                    <option value="NGO" <?= (isset($filters['org_type']) && $filters['org_type'] === 'NGO') ? 'selected' : '' ?>>NGO</option>
                                                    <option value="Hospital" <?= (isset($filters['org_type']) && $filters['org_type'] === 'Hospital') ? 'selected' : '' ?>>Hospital
                                                    </option>
                                                    <option value="Community" <?= (isset($filters['org_type']) && $filters['org_type'] === 'Community') ? 'selected' : '' ?>>Community
                                                        Org
                                                    </option>
                                                </select>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (in_array('department', $currentFilters)): ?>
                                            <div class="col-md-2">
                                                <label class="form-label small fw-bold text-uppercase">Department</label>
                                                <select class="form-select" name="department">
                                                    <option value="">All Departments</option>
                                                    <option value="Infrastructure Operations"
                                                        <?= (isset($filters['department']) && $filters['department'] === 'Infrastructure Operations') ? 'selected' : '' ?>>Infrastructure Operations</option>
                                                    <option value="Security Governance" <?= (isset($filters['department']) && $filters['department'] === 'Security Governance') ? 'selected' : '' ?>>
                                                        Security Governance</option>
                                                    <option value="Regional Logistics" <?= (isset($filters['department']) && $filters['department'] === 'Regional Logistics') ? 'selected' : '' ?>>
                                                        Regional Logistics</option>
                                                    <option value="Data Integrity" <?= (isset($filters['department']) && $filters['department'] === 'Data Integrity') ? 'selected' : '' ?>>Data
                                                        Integrity</option>
                                                </select>
                                            </div>
                                        <?php endif; ?>

                                        <div class="col-md-12 d-flex gap-2 mt-2">
                                            <button type="submit" class="btn btn-primary">
                                                <span class="material-symbols-outlined me-1">search</span> Generate
                                                Report
                                            </button>
                                            <a href="<?= ROOTADMIN ?>/reports" class="btn btn-outline-secondary">
                                                <span class="material-symbols-outlined">clear</span> Clear
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Report Results -->
        <?php if (!empty($_GET)): ?>
            <!-- Summary Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="stat-card primary">
                        <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                            Total Records</p>
                        <h3 class="fw-black mb-3"><?= number_format((int) ($data['summary']->total ?? 0)) ?></h3>
                    </div>
                </div>
                <?php if ($selectedReport === 'cases'): ?>
                    <div class="col-md-3">
                        <div class="stat-card tertiary">
                            <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                                Critical</p>
                            <h3 class="fw-black mb-3" style="color: #dc3545;">
                                <?= number_format((int) ($data['summary']->critical ?? 0)) ?>
                            </h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card" style="border-left-color: #fd7e14;">
                            <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                                Urgent</p>
                            <h3 class="fw-black mb-3" style="color: #fd7e14;">
                                <?= number_format((int) ($data['summary']->urgent ?? 0)) ?>
                            </h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card secondary">
                            <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">Open
                                Cases</p>
                            <h3 class="fw-black mb-3"><?= number_format((int) ($data['summary']->open ?? 0)) ?></h3>
                        </div>
                    </div>
                <?php elseif ($selectedReport === 'caseworkers'): ?>
                    <div class="col-md-3">
                        <div class="stat-card tertiary">
                            <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                                Active</p>
                            <h3 class="fw-black mb-3" style="color: #198754;">
                                <?= number_format((int) ($data['summary']->active ?? 0)) ?>
                            </h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card" style="border-left-color: #ffc107;">
                            <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                                Pending</p>
                            <h3 class="fw-black mb-3" style="color: #ffc107;">
                                <?= number_format((int) ($data['summary']->pending ?? 0)) ?>
                            </h3>
                        </div>
                    </div>
                <?php elseif ($selectedReport === 'audit'): ?>
                    <div class="col-md-3">
                        <div class="stat-card tertiary">
                            <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                                Pending</p>
                            <h3 class="fw-black mb-3" style="color: #ffc107;">
                                <?= number_format((int) ($data['summary']->pending ?? 0)) ?>
                            </h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card secondary">
                            <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                                Resolved</p>
                            <h3 class="fw-black mb-3"><?= number_format((int) ($data['summary']->resolved ?? 0)) ?></h3>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Data Table -->
            <div class="row g-4 mb-4">
                <div class="col-12">
                    <div class="table-container shadow-sm">
                        <div class="table-inner">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold mb-0 d-flex align-items-center">
                                    <span class="material-symbols-outlined text-primary me-2">description</span>
                                    Report Results
                                </h5>
                                <span class="badge bg-primary-subtle text-primary px-3 py-2">
                                    <?= number_format((int) ($data['summary']->total ?? 0)) ?> records
                                </span>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <?php
                                            switch ($selectedReport) {
                                                case 'cases':
                                                    echo '<th>Case #</th><th>Incident Type</th><th>County</th><th>Priority</th><th>Status</th><th>Case Worker</th><th>Reported</th>';
                                                    break;
                                                case 'users':
                                                    echo '<th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>County</th><th>Registered</th>';
                                                    break;
                                                case 'caseworkers':
                                                    echo '<th>ID</th><th>Full Name</th><th>Department</th><th>Status</th><th>Org</th><th>Case Load</th><th>Joined</th>';
                                                    break;
                                                case 'organizations':
                                                    echo '<th>Org Name</th><th>Type</th><th>Contact</th><th>Email</th><th>County</th><th>Established</th>';
                                                    break;
                                                case 'audit':
                                                    echo '<th>ID</th><th>Case #</th><th>User</th><th>Description</th><th>Status</th><th>Date</th>';
                                                    break;
                                                default:
                                                    echo '<th>ID</th><th>Data</th>';
                                            }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($data['rows'])): ?>
                                            <?php foreach ($data['rows'] as $row): ?>
                                                <tr>
                                                    <?php
                                                    switch ($selectedReport) {
                                                        case 'cases':
                                                            echo '<td><span class="fw-bold">' . esc($row->case_number ?: ('#' . $row->caseid)) . '</span></td>';
                                                            echo '<td>' . esc($row->incident_type) . '</td>';
                                                            echo '<td>' . esc($row->county) . '</td>';
                                                            echo '<td><span class="badge ' . ($row->priority === 'Critical' ? 'bg-danger-subtle text-danger' : ($row->priority === 'Urgent' ? 'bg-warning-subtle text-warning' : 'bg-success-subtle text-success')) . ' px-2 py-1">' . esc($row->priority) . '</span></td>';
                                                            echo '<td><span class="badge ' . ($row->latest_status === 'Resolved' ? 'bg-success-subtle text-success' : ($row->latest_status === 'In Progress' ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger')) . ' px-2 py-1">' . esc($row->latest_status ?: 'Unknown') . '</span></td>';
                                                            echo '<td>' . esc($row->caseworker_name ?: 'Unassigned') . '</td>';
                                                            echo '<td class="text-muted small">' . date('M d, Y', strtotime((string) $row->created_at)) . '</td>';
                                                            break;
                                                        case 'users':
                                                            echo '<td><span class="fw-bold">#' . esc($row->userid) . '</span></td>';
                                                            echo '<td>' . esc($row->name) . '</td>';
                                                            echo '<td>' . esc($row->email) . '</td>';
                                                            echo '<td>' . esc($row->phone_number) . '</td>';
                                                            echo '<td>' . esc($row->county) . '</td>';
                                                            echo '<td class="text-muted small">' . date('M d, Y', strtotime((string) $row->created_at)) . '</td>';
                                                            break;
                                                        case 'caseworkers':
                                                            echo '<td><span class="fw-bold">#' . esc($row->caseworkerid) . '</span></td>';
                                                            echo '<td>' . esc($row->full_name) . '</td>';
                                                            echo '<td>' . esc($row->department) . '</td>';
                                                            echo '<td><span class="badge ' . ($row->status === 'active' ? 'bg-success-subtle text-success' : ($row->status === 'pending' ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger')) . ' px-2 py-1">' . esc(ucfirst($row->status)) . '</span></td>';
                                                            echo '<td>' . esc($row->org_name ?: 'Unassigned') . '</td>';
                                                            echo '<td class="fw-bold text-primary">' . number_format((int) $row->case_count) . '</td>';
                                                            echo '<td class="text-muted small">' . date('M d, Y', strtotime((string) $row->created_at)) . '</td>';
                                                            break;
                                                        case 'organizations':
                                                            echo '<td><span class="fw-bold">' . esc($row->org_name) . '</span></td>';
                                                            echo '<td>' . esc($row->org_type) . '</td>';
                                                            echo '<td>' . esc($row->admin_name) . '</td>';
                                                            echo '<td>' . esc($row->org_email) . '</td>';
                                                            echo '<td>' . esc($row->county) . '</td>';
                                                            echo '<td class="text-muted small">' . date('M d, Y', strtotime((string) $row->date_created)) . '</td>';
                                                            break;
                                                        case 'audit':
                                                            echo '<td>#' . esc($row->updateid) . '</td>';
                                                            echo '<td>' . esc($row->case_number ?: 'N/A') . '</td>';
                                                            echo '<td>' . esc($row->user_name) . '</td>';
                                                            echo '<td style="max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="' . esc($row->update_description) . '">' . esc(substr((string) $row->update_description, 0, 80)) . '</td>';
                                                            echo '<td><span class="badge ' . ($row->status === 'Resolved' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning') . ' px-2 py-1">' . esc($row->status) . '</span></td>';
                                                            echo '<td class="text-muted small">' . date('M d, Y H:i', strtotime((string) $row->created_at)) . '</td>';
                                                            break;
                                                    }
                                                    ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="8" class="text-center py-5 text-muted">
                                                    <span
                                                        class="material-symbols-outlined display-6 d-block mb-2">search_off</span>
                                                    No records match the current filters
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <?php if (!empty($data['rows'])): ?>
                                <div class="mt-3 text-end">
                                    <small class="text-muted">Showing <?= number_format(count($data['rows'])) ?> records</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts (Cases Report Only) -->
            <?php if ($selectedReport === 'cases' && (!empty($data['county_breakdown']) || !empty($data['incident_breakdown']))): ?>
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="table-container shadow-sm">
                            <div class="table-inner">
                                <h5 class="fw-bold mb-4">County Distribution</h5>
                                <?php if (!empty($data['county_breakdown'])): ?>
                                    <?php $max = max(array_column($data['county_breakdown'], 'count')); ?>
                                    <?php foreach ($data['county_breakdown'] as $c): ?>
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between small fw-bold mb-1">
                                                <span><?= esc($c->county) ?></span>
                                                <span class="text-primary"><?= number_format((int) $c->count) ?> cases</span>
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-primary"
                                                    style="width: <?= round((($c->count ?? 0) / $max) * 100) ?>%"></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center text-muted py-4">No county data</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="table-container shadow-sm">
                            <div class="table-inner">
                                <h5 class="fw-bold mb-4">Incident Types</h5>
                                <?php if (!empty($data['incident_breakdown'])): ?>
                                    <?php $total = array_sum(array_column($data['incident_breakdown'], 'count')); ?>
                                    <?php foreach ($data['incident_breakdown'] as $t): ?>
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between small fw-bold mb-1">
                                                <span><?= esc($t->incident_type) ?></span>
                                                <span class="text-success"><?= number_format((int) $t->count) ?></span>
                                            </div>
                                            <div class="progress" style="height: 8px; background-color: #e9ecef;">
                                                <div class="progress-bar bg-success"
                                                    style="width: <?= round((($t->count ?? 0) / $total) * 100) ?>%"></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center text-muted py-4">No incident type data</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined display-1 text-muted mb-3">assessment</span>
                <h4 class="fw-bold">Select a Report Type to Begin</h4>
                <p class="text-muted">Choose a category above and click Generate Report.</p>
            </div>
        <?php endif; ?>
    </div>

    <footer
        class="mt-auto py-4 px-5 border-top border-light d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <div class="text-muted text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 1px;">© 2024 GBV Support
            Kenya - Reports</div>
    </footer>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const reportTypeSelect = document.getElementById('reportType');
        if (reportTypeSelect) {
            reportTypeSelect.addEventListener('change', function () {
                this.form.submit();
            });
        }
    });
</script>
<?php renderadminFooter(); ?>