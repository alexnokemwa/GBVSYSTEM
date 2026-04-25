<?php
renderadminHeader();
$summary = $summary ?? (object) [
    'total_workers' => 0,
    'active_workers' => 0,
    'active_orgs' => 0,
    'pending_workers' => 0,
];
$workers = $workers ?? [];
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
                        <li aria-current="page" class="breadcrumb-item active text-primary">Case Worker Management</li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black mb-2" style="font-weight: 900;">Case Worker Management</h1>
                <p class="text-muted mb-0" style="max-width: 600px;">Oversee and manage case workers, their assignments, and maintain the integrity of the support network.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex gap-2 justify-content-lg-end">
                    <a class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary border-0"
                        href="<?= ROOTADMIN ?>/managecaseworkers/exportcaseworkers" target="_blank"
                        style="background-color: #e7e8e9;">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">download</span> Export
                        List
                    </a>
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-lg border-0"
                        data-bs-target="#addWorkerModal" data-bs-toggle="modal" type="button"
                        style="background: linear-gradient(to right, #005dac, #1976d2);">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">add</span> Add Case Worker
                    </button>
                </div>
            </div>
        </div>
        <!-- Stats Grid -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card primary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Total Workers</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format(count($workers)) ?></h3>
                    <div class="d-flex align-items-center text-success small fw-bold">
                        <span class="material-symbols-outlined me-1" style="font-size: 16px;">trending_up</span>
                        Live directory snapshot
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card secondary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Active Workers</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->active_workers ?? 0)) ?></h3>
                    <div class="text-muted small">Currently active</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card tertiary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Active Orgs</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->active_orgs ?? 0)) ?></h3>
                    <div class="text-muted small fw-bold">Partner organizations</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card error">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Pending Approval</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->pending_workers ?? 0)) ?></h3>
                    <div class="text-danger small fw-bold">Action Required</div>
                </div>
            </div>
        </div>
        <!-- Table Container -->
        <div class="table-container shadow-sm">
            <div class="table-inner">
                <!-- Filters Row -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mb-4">
                    <div class="d-flex p-1 bg-light rounded-pill" style="background-color: #f1f3f5 !important;">
                        <button class="filter-pill active" type="button" data-filter="all">All Workers</button>
                        <button class="filter-pill" type="button" data-filter="active">Active</button>
                        <button class="filter-pill" type="button" data-filter="pending">Pending</button>
                    </div>
                    <div class="position-relative w-100" style="max-width: 320px;">
                        <span class="material-symbols-outlined search-icon">filter_list</span>
                        <input class="form-control border-0 rounded-3 py-2 ps-5" id="workerSearchInput"
                            placeholder="Filter by name or email..." style="background-color: #f1f3f5; font-size: 14px;"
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
                                <th class="ps-3">Case Worker</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Workload</th>
                                <th>Date Joined</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($workers)): ?>
                                <?php foreach ($workers as $worker): ?>
                                    <?php
                                    $initials = '';
                                    foreach (preg_split('/\s+/', trim((string) $worker->full_name)) as $part) {
                                        if ($part !== '') {
                                            $initials .= strtoupper(substr($part, 0, 1));
                                        }
                                    }
                                    $initials = substr($initials, 0, 2) ?: 'NA';
                                    $isActive = strtolower((string) $worker->status) === 'active';
                                    $isPending = strtolower((string) $worker->status) === 'pending';
                                    $loadPercent = min(100, ((int) ($worker->case_count ?? 0)) * 10);
                                    ?>
                                    <tr data-filter-type="<?= $isActive ? 'active' : ($isPending ? 'pending' : 'other') ?>"
                                        data-search="<?= esc(strtolower((string) $worker->full_name . ' ' . (string) $worker->email . ' ' . (string) $worker->professional_role)) ?>">
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle" style="background-color: #d4e3ff; color: #005dac;">
                                                    <?= esc($initials) ?>
                                                </div>
                                                <div>
                                                    <div class="fw-bold mb-0"><?= esc($worker->full_name) ?></div>
                                                    <div class="text-muted small"><?= esc($worker->email) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge badge-type badge-case-worker"><?= esc($worker->professional_role) ?></span></td>
                                        <td>
                                            <div class="<?= $isActive ? 'status-active' : ($isPending ? 'status-pending' : 'status-suspended text-danger') ?> small fw-bold">
                                                <span class="status-dot"></span>
                                                <?= ucfirst((string) $worker->status) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress" style="width: 60px; height: 6px;">
                                                    <div class="progress-bar <?= $loadPercent >= 70 ? 'bg-danger' : ($loadPercent >= 40 ? 'bg-primary' : 'bg-success') ?>" style="width: <?= $loadPercent ?>%"></div>
                                                </div>
                                                <span class="small text-muted"><?= (int) ($worker->case_count ?? 0) ?></span>
                                            </div>
                                        </td>
                                        <td class="text-muted small fw-medium">
                                            <?= date('M d, Y', strtotime((string) $worker->created_at)) ?></td>
                                        <td class="text-end pe-3">
                                            <div class="d-flex justify-content-end gap-1">
                                                <?php if ($isActive): ?>
                                                    <form action="<?= ROOTADMIN ?>/managecaseworkers/suspend/<?= (int) $worker->caseworkerid ?>"
                                                        method="post" onsubmit="return confirm('Suspend this case worker?');">
                                                        <button class="action-btn" title="Suspend Worker" type="submit">
                                                            <span class="material-symbols-outlined">block</span>
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <form action="<?= ROOTADMIN ?>/managecaseworkers/activate/<?= (int) $worker->caseworkerid ?>"
                                                        method="post" onsubmit="return confirm('Activate this case worker?');">
                                                        <button class="action-btn" title="Activate Worker" type="submit">
                                                            <span class="material-symbols-outlined">settings_backup_restore</span>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <form action="<?= ROOTADMIN ?>/managecaseworkers/delete/<?= (int) $worker->caseworkerid ?>"
                                                    method="post" onsubmit="return confirm('Delete this case worker permanently?');">
                                                    <button class="action-btn delete" title="Delete Worker" type="submit">
                                                        <span class="material-symbols-outlined">delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td class="ps-3 py-4 text-muted" colspan="6">No case workers have been registered yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-4 border-top border-light">
                    <p class="text-muted small fw-medium mb-0">Showing <?= count($workers) ?>
                        worker<?= count($workers) === 1 ? '' : 's' ?> in the current snapshot</p>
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
    <div class="modal fade" id="addWorkerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Add Case Worker</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= ROOTADMIN ?>/managecaseworkers/addcaseworker" method="post">
                    <div class="modal-body pt-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Full Name</label>
                                <input class="form-control" name="full_name" required type="text">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email</label>
                                <input class="form-control" name="email" required type="email">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Staff ID</label>
                                <input class="form-control" name="staff_id" required type="text">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Phone Number</label>
                                <input class="form-control" name="phone_number" required type="text">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Organization</label>
                                <input class="form-control" name="organization" required type="text">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Organization ID</label>
                                <input class="form-control" name="orgid" required type="number">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Professional Role</label>
                                <input class="form-control" name="professional_role" required type="text">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Department</label>
                                <input class="form-control" name="department" required type="text">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Password</label>
                                <input class="form-control" name="password" required type="password">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Confirm Password</label>
                                <input class="form-control" name="confirm_password" required type="password">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button class="btn btn-light" data-bs-dismiss="modal" type="button">Cancel</button>
                        <button class="btn btn-primary" type="submit">Create Worker</button>
                    </div>
                </form>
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
        const searchInput = document.getElementById('workerSearchInput');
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
