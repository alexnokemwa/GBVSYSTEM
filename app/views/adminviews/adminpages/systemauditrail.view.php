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
                        <li aria-current="page" class="breadcrumb-item active text-primary">Audit Trail</li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black mb-2" style="font-weight: 900;">Audit Trail</h1>
                <p class="text-muted mb-0" style="max-width: 600px;">Track and monitor all system activities, user actions, and security events across the platform.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex gap-2 justify-content-lg-end">
                    <a class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary border-0"
                        href="<?= ROOTADMIN ?>/systemauditrail/exportaudits" target="_blank"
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
                        Total Events</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format(count($events)) ?></h3>
                    <div class="d-flex align-items-center text-success small fw-bold">
                        <span class="material-symbols-outlined me-1" style="font-size: 16px;">trending_up</span>
                        Live audit snapshot
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card secondary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Pending Events</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->pending_events ?? 0)) ?></h3>
                    <div class="text-warning small fw-bold">Awaiting review</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card tertiary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Resolved Events</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->resolved_events ?? 0)) ?></h3>
                    <div class="text-success small fw-bold">Completed</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card error">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Active Days</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->active_days ?? 0)) ?></h3>
                    <div class="text-primary small fw-bold">System activity</div>
                </div>
            </div>
        </div>
        <!-- Table Container -->
        <div class="table-container shadow-sm">
            <div class="table-inner">
                <!-- Filters Row -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mb-4">
                    <div class="d-flex p-1 bg-light rounded-pill" style="background-color: #f1f3f5 !important;">
                        <button class="filter-pill active" type="button" data-filter="all">All Events</button>
                        <button class="filter-pill" type="button" data-filter="resolved">Resolved</button>
                        <button class="filter-pill" type="button" data-filter="pending">Pending</button>
                    </div>
                    <div class="position-relative w-100" style="max-width: 320px;">
                        <span class="material-symbols-outlined search-icon">filter_list</span>
                        <input class="form-control border-0 rounded-3 py-2 ps-5" id="auditSearchInput"
                            placeholder="Filter by user or action..." style="background-color: #f1f3f5; font-size: 14px;"
                            type="text" />
                    </div>
                </div>
                <?php if ($msg = message('', true)): ?>
                    <div class="alert alert-success py-2 px-3 mb-3 small fw-semibold"><?= esc($msg) ?></div>
                <?php endif; ?>
                <!-- Bootstrap Table -->
                <div class="table-responsive">
                    <table class="table custom-table mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Timestamp</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Case</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Actions</th>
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
                                    $status = strtolower((string) ($event->status ?? 'pending'));
                                    ?>
                                    <tr data-filter-type="<?= $status ?>"
                                        data-search="<?= esc(strtolower((string) ($event->user_name ?: 'System') . ' ' . (string) $event->update_description)) ?>">
                                        <td class="ps-3 fw-medium"><?= date('M d, Y H:i', strtotime((string) $event->created_at)) ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar-circle bg-primary-subtle text-primary"><?= esc($initials) ?></div>
                                                <span class="fw-medium"><?= esc($event->user_name ?: 'System') ?></span>
                                            </div>
                                        </td>
                                        <td class="small"><?= esc(substr((string) $event->update_description, 0, 50)) ?></td>
                                        <td class="fw-medium text-primary"><?= esc($event->case_number ?: ('Case #' . $event->caseid)) ?></td>
                                        <td>
                                            <div class="<?= $status === 'resolved' || $status === 'closed' ? 'status-active' : ($status === 'pending' ? 'status-pending' : 'status-suspended text-danger') ?> small fw-bold">
                                                <span class="status-dot"></span>
                                                <?= ucfirst($status) ?>
                                            </div>
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="d-flex justify-content-end gap-1">
                                                <button class="action-btn" title="View Details" type="button">
                                                    <span class="material-symbols-outlined">visibility</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td class="ps-3 py-4 text-muted" colspan="6">No audit events are available yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-4 border-top border-light">
                    <p class="text-muted small fw-medium mb-0">Showing <?= count($events) ?>
                        event<?= count($events) === 1 ? '' : 's' ?> in the current snapshot</p>
                    <nav aria-label="Page navigation" class="mt-3 mt-md-0">
                        <ul class="pagination pagination-sm mb-0 gap-1 border-0">
                            <li class="page-item">
                                <a class="page-link border-0 rounded-3 text-muted" href="#"
                                    style="background-color: #f1f3f5;">
                                    <span class="material-symbols-outlined" style="font-size: 14px;">arrow_back_ios</span>
                                </a>
                            </li>
                            <li class="page-item"><a class="page-link border-0 rounded-3 active fw-bold" href="#"
                                    style="background-color: var(--bs-primary); width: 32px; height: 32px; text-align: center;">1</a>
                            </li>
                            <li class="page-item"><a class="page-link border-0 rounded-3 text-dark fw-bold" href="#"
                                    style="width: 32px; height: 32px; text-align: center; background: transparent;">2</a>
                            </li>
                            <li class="page-item px-2 d-flex align-items-center text-muted">...</li>
                            <li class="page-item">
                                <a class="page-link border-0 rounded-3 text-muted" href="#"
                                    style="background-color: #f1f3f5;">
                                    <span class="material-symbols-outlined" style="font-size: 14px;">arrow_forward_ios</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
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
    (function () {
        const filterButtons = document.querySelectorAll('.filter-pill[data-filter]');
        const searchInput = document.getElementById('auditSearchInput');
        const rows = document.querySelectorAll('.custom-table tbody tr[data-filter-type]');
        let currentFilter = 'all';

        const applyFilters = () => {
            const searchText = (searchInput?.value || '').trim().toLowerCase();

            rows.forEach((row) => {
                const rowType = row.getAttribute('data-filter-type') || 'all';
                const rowSearch = row.getAttribute('data-search') || '';
                const typeMatches = currentFilter === 'all' || rowType === currentFilter;
                const searchMatches = searchText === '' || rowSearch.includes(searchText);
                row.style.display = (typeMatches && searchMatches) ? '' : 'none';
            });
        };

        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                currentFilter = button.getAttribute('data-filter') || 'all';
                filterButtons.forEach((btn) => btn.classList.remove('active'));
                button.classList.add('active');
                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }
    })();
</script>
<?=

    renderadminFooter();
?>
