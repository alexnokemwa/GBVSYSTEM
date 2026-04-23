<?php
renderadminHeader();
$summary = $summary ?? (object) [
    'total_events' => 0,
    'pending_events' => 0,
    'resolved_events' => 0,
    'active_days' => 0,
];
$events = $events ?? [];
?>
<?php
renderadminNav();
?>
<!-- Main Content -->
<div id="main-content">
    <!-- Top Navbar -->
    <?php
    renderadminTopnav();
    ?>
    <!-- Filters Section -->
    <div class="filter-section shadow-sm mb-4">
        <form class="row g-4 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Date Range</label>
                <input class="form-control" type="date" />
            </div>
            <div class="col-md-3">
                <label class="form-label">User Role</label>
                <select class="form-select">
                    <option>All Roles</option>
                    <option>Super Admin</option>
                    <option>Case Manager</option>
                    <option>Auditor</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Action Type</label>
                <select class="form-select">
                    <option>All Actions</option>
                    <option>User Update</option>
                    <option>Org Approved</option>
                    <option>Settings Changed</option>
                </select>
            </div>
            <div class="col-md-3 text-end">
                <button class="btn btn-haven-primary w-100 py-2 d-flex align-items-center justify-content-center gap-2"
                    type="submit">
                    <span class="material-symbols-outlined">filter_list</span> Apply Filters
                </button>
            </div>
        </form>
    </div>
    <!-- Audit Table -->
    <div class="card card-haven overflow-hidden">
        <div class="table-responsive">
            <table class="table audit-table mb-0">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Entity</th>
                        <th>IP Address</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($events)): ?>
                        <?php foreach ($events as $event): ?>
                            <?php
                            $initials = '';
                            foreach (preg_split('/\s+/', trim((string) ($event->user_name ?: 'System'))) as $part) {
                                if ($part !== '') {
                                    $initials .= strtoupper(substr($part, 0, 1));
                                }
                            }
                            $initials = substr($initials, 0, 2) ?: 'SY';
                            $isSuccess = strtolower((string) $event->status) !== 'pending';
                            ?>
                            <tr>
                                <td class="fw-medium"><?= date('Y-m-d H:i:s', strtotime((string) $event->created_at)) ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-circle bg-primary-subtle text-primary"><?= esc($initials) ?></div>
                                        <div>
                                            <div class="fw-bold small"><?= esc($event->user_name ?: 'System') ?></div>
                                            <div class="text-muted" style="font-size: 0.65rem;">Audit Event</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-haven bg-primary-subtle text-primary"><?= esc($event->status) ?></span></td>
                                <td class="fst-italic text-muted small"><?= esc($event->case_number ?: ('Case #' . $event->caseid)) ?></td>
                                <td class="font-monospace small">N/A</td>
                                <td>
                                    <span class="d-flex align-items-center gap-1 <?= $isSuccess ? 'text-success' : 'text-danger' ?> fw-bold small">
                                        <span class="material-symbols-outlined fs-6 icon-fill"><?= $isSuccess ? 'check_circle' : 'error' ?></span>
                                        <?= $isSuccess ? 'Success' : 'Pending' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td class="py-4 text-muted" colspan="6">No audit events are available yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <!-- Pagination Footer -->
        <div class="px-4 py-3 bg-light d-flex justify-content-between align-items-center border-top">
            <span class="small text-muted fw-medium">Showing <?= count($events) ?> audit event<?= count($events) === 1 ? '' : 's' ?></span>
            <nav>
                <ul class="pagination pagination-sm mb-0 align-items-center">
                    <li class="page-item"><a class="page-link" href="#"><span
                                class="material-symbols-outlined fs-6">chevron_left</span></a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item disabled"><span class="px-2 small text-muted">...</span></li>
                    <li class="page-item"><a class="page-link" href="#">245</a></li>
                    <li class="page-item"><a class="page-link" href="#"><span
                                class="material-symbols-outlined fs-6">chevron_right</span></a></li>
                </ul>
            </nav>
        </div>
    </div>
    <!-- Stats Section -->
    <div class="row g-4 mt-2">
        <div class="col-lg-8">
            <div class="summary-card-blue h-100">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h3 class="fw-bold mb-2">Audit Summary</h3>
                        <p class="text-white opacity-75 small">Visual overview of security critical actions
                            detected in the last 24 hours.</p>
                        <div class="bar-chart-mock">
                            <div style="height: 40%;"></div>
                            <div style="height: 70%;"></div>
                            <div style="height: 55%;"></div>
                            <div style="height: 90%;"></div>
                            <div style="height: 65%;"></div>
                            <div style="height: 80%;"></div>
                        </div>
                    </div>
                    <div class="col-md-5 text-end d-none d-md-block">
                        <span class="material-symbols-outlined"
                            style="font-size: 8rem; opacity: 0.1; transform: rotate(15deg);">shield_with_heart</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-haven p-4 h-100 bg-light border">
                <div class="mb-4">
                    <span class="material-symbols-outlined text-primary fs-1 icon-fill">security</span>
                </div>
                <h4 class="fw-bold mb-2">Security Pulse</h4>
                <p class="small text-muted mb-4">All system nodes report normal operation status.</p>
                <div class="mt-auto">
                    <div class="progress mb-2" style="height: 6px;">
                        <div class="progress-bar bg-success shadow-sm" role="progressbar" style="width: <?= min(100, max(8, ((int) ($summary->resolved_events ?? 0)) * 10)) ?>%">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-uppercase fw-bold text-muted" style="font-size: 0.65rem;">Integrity
                            Check</span>
                        <span class="fw-bold text-dark" style="font-size: 0.65rem;"><?= number_format((int) ($summary->total_events ?? 0)) ?> events</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?=

    renderadminFooter();
?>
