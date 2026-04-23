<?php
renderadminHeader();
$summary = $summary ?? (object) [
    'total_users' => 0,
    'survivor_accounts' => 0,
    'case_workers' => 0,
    'pending_approval' => 0,
];
$accounts = $accounts ?? [];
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
                        <li aria-current="page" class="breadcrumb-item active text-primary">User Management</li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black mb-2" style="font-weight: 900;">System Guardians &amp; Members</h1>
                <p class="text-muted mb-0" style="max-width: 600px;">Oversee administrative access, manage survivor
                    accounts with sensitivity, and maintain the integrity of the sanctuary's secure environment.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex gap-2 justify-content-lg-end">
                    <button class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary border-0"
                        style="background-color: #e7e8e9;">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">download</span> Export
                        List
                    </button>
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-lg border-0"
                        style="background: linear-gradient(to right, #005dac, #1976d2);">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">add</span> New Guard
                        Account
                    </button>
                </div>
            </div>
        </div>
        <!-- Stats Grid -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card primary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Total Active Users</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format(count($accounts)) ?></h3>
                    <div class="d-flex align-items-center text-success small fw-bold">
                        <span class="material-symbols-outlined me-1" style="font-size: 16px;">trending_up</span>
                        Live directory snapshot
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card secondary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Survivor Accounts</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format((int) ($summary->survivor_accounts ?? 0)) ?></h3>
                    <div class="text-muted small">Secured &amp; Encrypted</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card tertiary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Case Workers</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format((int) ($summary->case_workers ?? 0)) ?></h3>
                    <div class="text-muted small fw-bold">98% Active</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card error">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Pending Approval</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format((int) ($summary->pending_approval ?? 0)) ?></h3>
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
                        <button class="filter-pill active">All Users</button>
                        <button class="filter-pill">Survivor Accounts</button>
                        <button class="filter-pill">Staff Only</button>
                    </div>
                    <div class="position-relative w-100" style="max-width: 320px;">
                        <span class="material-symbols-outlined search-icon">filter_list</span>
                        <input class="form-control border-0 rounded-3 py-2 ps-5" placeholder="Filter by name or ID..."
                            style="background-color: #f1f3f5; font-size: 14px;" type="text" />
                    </div>
                </div>
                <!-- Bootstrap Table -->
                <div class="table-responsive">
                    <table class="table custom-table mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Guardian Name</th>
                                <th>Account Type</th>
                                <th>Status</th>
                                <th>Date Joined</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($accounts)): ?>
                                <?php foreach ($accounts as $account): ?>
                                    <?php
                                    $initials = '';
                                    foreach (preg_split('/\s+/', trim((string) $account->display_name)) as $part) {
                                        if ($part !== '') {
                                            $initials .= strtoupper(substr($part, 0, 1));
                                        }
                                    }
                                    $initials = substr($initials, 0, 2) ?: 'NA';
                                    $badgeClass = $account->account_type === 'Case Worker' ? 'badge-case-worker' : ($account->account_type === 'Survivor Account' ? 'badge-survivor' : 'badge-partner');
                                    $isActive = strtolower((string) $account->account_status) === 'active';
                                    ?>
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle" style="background-color: #d4e3ff; color: #005dac;"><?= esc($initials) ?>
                                                </div>
                                                <div>
                                                    <div class="fw-bold mb-0"><?= esc($account->display_name) ?></div>
                                                    <div class="text-muted small"><?= esc($account->email) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge badge-type <?= $badgeClass ?>"><?= esc($account->account_type) ?></span></td>
                                        <td>
                                            <div class="<?= $isActive ? 'status-active' : 'status-suspended text-danger' ?> small fw-bold">
                                                <span class="status-dot"></span> <?= ucfirst((string) $account->account_status) ?>
                                            </div>
                                        </td>
                                        <td class="text-muted small fw-medium"><?= date('M d, Y', strtotime((string) $account->created_at)) ?></td>
                                        <td class="text-end pe-3">
                                            <div class="d-flex justify-content-end gap-1">
                                                <button class="action-btn" title="History"><span
                                                        class="material-symbols-outlined">history</span></button>
                                                <button class="action-btn" title="Edit"><span
                                                        class="material-symbols-outlined">edit</span></button>
                                                <button class="action-btn <?= $isActive ? 'delete' : '' ?>" title="Change Status"><span
                                                        class="material-symbols-outlined"><?= $isActive ? 'block' : 'settings_backup_restore' ?></span></button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td class="ps-3 py-4 text-muted" colspan="5">No user records are available yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div
                    class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-4 border-top border-light">
                    <p class="text-muted small fw-medium mb-0">Showing <?= count($accounts) ?> account<?= count($accounts) === 1 ? '' : 's' ?> in the current snapshot</p>
                    <nav aria-label="Page navigation" class="mt-3 mt-md-0">
                        <ul class="pagination pagination-sm mb-0 gap-1 border-0">
                            <li class="page-item">
                                <a class="page-link border-0 rounded-3 text-muted" href="#"
                                    style="background-color: #f1f3f5;">
                                    <span class="material-symbols-outlined"
                                        style="font-size: 14px;">arrow_back_ios</span>
                                </a>
                            </li>
                            <li class="page-item"><a class="page-link border-0 rounded-3 active fw-bold" href="#"
                                    style="background-color: var(--bs-primary); width: 32px; height: 32px; text-align: center;">1</a>
                            </li>
                            <li class="page-item"><a class="page-link border-0 rounded-3 text-dark fw-bold" href="#"
                                    style="width: 32px; height: 32px; text-align: center; background: transparent;">2</a>
                            </li>
                            <li class="page-item"><a class="page-link border-0 rounded-3 text-dark fw-bold" href="#"
                                    style="width: 32px; height: 32px; text-align: center; background: transparent;">3</a>
                            </li>
                            <li class="page-item px-2 d-flex align-items-center text-muted">...</li>
                            <li class="page-item">
                                <a class="page-link border-0 rounded-3 text-muted" href="#"
                                    style="background-color: #f1f3f5;">
                                    <span class="material-symbols-outlined"
                                        style="font-size: 14px;">arrow_forward_ios</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer -->
    <footer
        class="mt-auto py-4 px-5 border-top border-light d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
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
<?=

    renderadminFooter();
?>
