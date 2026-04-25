<?php
renderadminHeader();
$summary = $summary ?? (object) [
    'total_codes' => 0,
    'active_codes' => 0,
    'used_codes' => 0,
    'revoked_codes' => 0,
    'super_admin_codes' => 0,
    'coordinator_codes' => 0,
];
$signup_codes = $signup_codes ?? [];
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
                        <li aria-current="page" class="breadcrumb-item active text-primary">Signup Code
                            Management</li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black mb-2" style="font-weight: 900;">Admin Signup Codes</h1>
                <p class="text-muted mb-0" style="max-width: 600px;">Control and monitor administrative account
                    creation. Each code is single-use and role-specific to maintain sanctuary security.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex gap-2 justify-content-lg-end">
                    <a class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary border-0"
                        href="<?= ROOTADMIN ?>/managesignupcodes/exportcodes" target="_blank"
                        style="background-color: #e7e8e9;">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">download</span> Export List
                    </a>
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-lg border-0"
                        data-bs-target="#createCodeModal" data-bs-toggle="modal" type="button"
                        style="background: linear-gradient(to right, #005dac, #1976d2);">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">add</span> Generate Code
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card primary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Total Codes</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->total_codes ?? 0)) ?></h3>
                    <div class="d-flex align-items-center text-success small fw-bold">
                        <span class="material-symbols-outlined me-1" style="font-size: 16px;">inventory_2</span>
                        Generated to date
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card secondary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Active Codes</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->active_codes ?? 0)) ?>
                    </h3>
                    <div class="text-muted small">Available for use</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card tertiary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Used Codes</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->used_codes ?? 0)) ?>
                    </h3>
                    <div class="text-muted small fw-bold">Successfully activated</div>
                </div>
            </div>
        </div>

        <!-- Signup Codes Table -->
        <div class="table-container shadow-sm">
            <div class="table-inner">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0 d-flex align-items-center">
                        <span class="material-symbols-outlined text-primary me-2">vpn_key</span>
                        Signup Code Registry
                    </h5>
                </div>

                <?php if (!empty($signup_codes)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Code</th>
                                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Role</th>
                                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Status</th>
                                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Created</th>
                                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Expires</th>
                                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Used By</th>
                                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($signup_codes as $code): ?>
                                    <?php
                                    $statusClass = match ($code->status) {
                                        'active' => 'bg-success-subtle text-success',
                                        'used' => 'bg-secondary-subtle text-secondary',
                                        'revoked' => 'bg-danger-subtle text-danger',
                                        'expired' => 'bg-warning-subtle text-warning',
                                        default => 'bg-secondary-subtle text-secondary',
                                    };
                                    $roleClass = $code->role === 'super_admin' ? 'bg-primary-subtle text-primary' : 'bg-info-subtle text-info';
                                    ?>
                                    <tr>
                                        <td>
                                            <code class="fw-bold text-dark"><?= esc($code->signupid) ?></code>
                                        </td>
                                        <td>
                                            <span class="badge <?= $roleClass ?> px-3 py-2">
                                                <?= esc(ucwords(str_replace('_', ' ', $code->role))) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge <?= $statusClass ?> px-3 py-2">
                                                <?= esc(ucfirst($code->status)) ?>
                                            </span>
                                        </td>
                                        <td class="text-muted small">
                                            <?= date('M d, Y', strtotime((string) $code->created_at)) ?>
                                        </td>
                                        <td class="text-muted small">
                                            <?= $code->expires_at ? date('M d, Y', strtotime((string) $code->expires_at)) : 'Never' ?>
                                        </td>
                                        <td>
                                            <?php if ($code->used_by && $code->used_by_name): ?>
                                                <div class="fw-bold small text-dark"><?= esc($code->used_by_name) ?></div>
                                                <div class="text-muted" style="font-size: 11px;"><?= esc($code->used_by_email) ?></div>
                                                <div class="text-uppercase text-muted fw-bold mt-1" style="font-size: 9px;">
                                                    <?= date('M d, Y H:i', strtotime((string) $code->used_at)) ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <?php if ($code->status === 'active'): ?>
                                                    <form method="post"
                                                        action="<?= ROOTADMIN ?>/managesignupcodes/revoke/<?= $code->id ?>">
                                                        <button class="btn btn-sm btn-outline-warning"
                                                            onclick="return confirm('Revoke this code? It will no longer be usable.')"
                                                            type="submit" style="font-size: 11px;">
                                                            <span class="material-symbols-outlined"
                                                                style="font-size: 14px;">block</span>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="post"
                                                    action="<?= ROOTADMIN ?>/managesignupcodes/delete/<?= $code->id ?>">
                                                    <button class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Permanently delete this code?')"
                                                        type="submit" style="font-size: 11px;">
                                                        <span class="material-symbols-outlined"
                                                            style="font-size: 14px;">delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <span class="material-symbols-outlined display-4 text-muted mb-3">vpn_key_off</span>
                        <p class="text-muted">No signup codes generated yet. Create one above.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Create Code Modal -->
    <div class="modal fade" id="createCodeModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Generate Admin Signup Code</h5>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
                </div>
                <form method="post" action="<?= ROOTADMIN ?>/managesignupcodes/create">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase">Signup Code</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <span class="material-symbols-outlined">code</span>
                                </span>
                                <input class="form-control" name="signupid" placeholder="e.g., ADMIN-SANCTUARY-2024"
                                    type="text" required />
                            </div>
                            <small class="text-muted">Choose a unique, memorable code (e.g., STAFF-ID-2024)</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase">Role Assignment</label>
                            <select class="form-select" name="role" required>
                                <option value="super_admin">Super Admin</option>
                                <option value="regional_coordinator">Regional Coordinator</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase">Expiry Date (Optional)</label>
                            <input class="form-control" name="expires_at" type="date" />
                            <small class="text-muted">Leave empty for no expiry</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancel</button>
                        <button class="btn btn-primary" type="submit">
                            <span class="material-symbols-outlined me-1">add</span> Generate Code
                        </button>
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
<?php
renderadminFooter();
?>
