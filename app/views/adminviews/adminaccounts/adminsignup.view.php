<?php
renderadminHeader();
?>
<!-- Header -->
<header class="navbar navbar-expand-md glass-header sticky-top py-3">
    <div class="container-fluid px-lg-5">
        <a class="navbar-brand fw-bold text-primary fs-4" href="#"><?= __('admin_sanctuary', 'Admin Sanctuary') ?></a>
        <button class="navbar-toggler" data-bs-target="#navbarNav" data-bs-toggle="collapse" type="button">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-lg-4">
                <li class="nav-item"><a class="nav-link text-secondary-emphasis fw-medium"
                        href="<?= ROOTADMIN ?>/adminsignin"><?= __('sign_in', 'Sign In') ?></a></li>
                <li class="nav-item"><a class="nav-link text-secondary-emphasis fw-medium"
                        href="#"><?= __('support', 'Support') ?></a></li>
                <li class="nav-item"><a class="nav-link text-secondary-emphasis fw-medium"
                        href="#"><?= __('documentation', 'Documentation') ?></a>
                </li>
            </ul>
        </div>
    </div>
</header>
<main class="container py-5 my-lg-4">
    <!-- Language Switcher -->
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1050;">
        <div class="dropdown">
            <button class="btn btn-outline-primary btn-sm dropdown-toggle border-0" type="button"
                data-bs-toggle="dropdown">
                <span class="material-symbols-outlined">language</span>
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="<?= ROOT ?>/language/set/en">English</a></li>
                <li><a class="dropdown-item" href="<?= ROOT ?>/language/set/sw">Swahili</a></li>
            </ul>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="card main-card">
                <div class="row g-0">
                    <!-- Left Sidebar -->
                    <div
                        class="col-md-4 sidebar-gradient p-4 p-lg-5 d-flex flex-column justify-content-between position-relative overflow-hidden">
                        <div class="position-relative z-1">
                            <div class="mb-5">
                                <span class="material-symbols-outlined display-3 text-info"
                                    style="font-variation-settings: 'FILL' 1;">shield_with_heart</span>
                            </div>
                            <h1 class="h2 fw-bold mb-4">
                                <?= __('guardian_network_reg', 'Guardian Network Registration') ?>
                            </h1>
                            <p class="opacity-75 lh-lg">
                                <?= __('guardian_network_reg_desc', 'Join the elite administrative tier governing the Sanctuary\'s core infrastructure. Access regional oversight tools, audit logs, and secure protocol management.') ?>
                            </p>
                        </div>
                        <div class="position-relative z-1 pt-4 mt-5 border-top border-white border-opacity-10">
                            <div class="d-flex align-items-center gap-2 small">
                                <span class="material-symbols-outlined opacity-50">verified_user</span>
                                <span
                                    class="opacity-75"><?= __('secured_256_encryption', 'Secured with 256-bit encryption') ?></span>
                            </div>
                        </div>
                        <!-- Decorative background circle -->
                        <div class="position-absolute bottom-0 end-0 translate-middle-x mb-n5 me-n5 bg-white opacity-10 rounded-circle"
                            style="width: 200px; height: 200px; filter: blur(40px);"></div>
                    </div>
                    <!-- Registration Form -->
                    <div class="col-md-8 bg-white p-4 p-lg-5">
                        <div class="mb-5">
                            <h2 class="fw-bold h3">
                                <?= __('create_professional_account', 'Create Professional Account') ?>
                            </h2>
                            <p class="text-secondary">
                                <?= __('create_professional_account_desc', 'Initialize your administrative credentials for identity verification.') ?>
                            </p>
                        </div>
                        <form method="post">
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="label-caps"><?= __('full_name', 'Full Name') ?></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><span
                                                class="material-symbols-outlined">person</span></span>
                                        <input value="<?= old_value('full_name') ?>" name="full_name"
                                            class="form-control" placeholder="e.g., Alex" type="text" />

                                    </div>
                                    <div class="text-danger"><?= $admin->getError('full_name') ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="label-caps"><?= __('official_email', 'Official Email') ?></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><span
                                                class="material-symbols-outlined">mail</span></span>
                                        <input value="<?= old_value('email') ?>" name="email" class="form-control"
                                            placeholder="a.sterling@sanctuary.org" type="email" />
                                    </div>
                                    <div class="text-danger"><?= $admin->getError('email') ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="label-caps"><?= __('staff_id', 'Staff ID') ?></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><span
                                                class="material-symbols-outlined">badge</span></span>
                                        <input value="<?= old_value('staff_id') ?>" name="staff_id" class="form-control"
                                            placeholder="STAFF-9920-X" type="text" />
                                    </div>
                                    <div class="text-danger"><?= $admin->getError('staff_id') ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="label-caps"><?= __('department', 'Department') ?></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><span
                                                class="material-symbols-outlined">account_tree</span></span>
                                        <select name="department" class="form-select">
                                            <option value="Infrastructure Operations" <?= old_select('department', 'Infrastructure Operations') ?>>Infrastructure Operations</option>
                                            <option value="Security Governance" <?= old_select('department', 'Security Governance') ?>>Security Governance</option>
                                            <option value="Regional Logistics" <?= old_select('department', 'Regional Logistics') ?>>Regional Logistics</option>
                                            <option value="Data Integrity" <?= old_select('department', 'Data Integrity') ?>>Data Integrity</option>
                                        </select>
                                        <div class="text-danger"><?= $admin->getError('department') ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="label-caps"><?= __('phone_number', 'Phone Number') ?></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><span
                                                class="material-symbols-outlined">phone</span></span>
                                        <input value="<?= old_value('phone_number') ?>" name="phone_number"
                                            class="form-control" placeholder="07XX XXX XXX" type="tel" />
                                        <div class="text-danger"><?= $admin->getError('phone_number') ?></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="label-caps"><?= __('signupid', 'Signup ID') ?></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><span
                                                class="material-symbols-outlined">id_card</span></span>
                                        <input value="<?= old_value('signupid') ?>" name="signupid" class="form-control"
                                            placeholder="Enter Signup ID" type="text" />
                                        <div class="text-danger"><?= $admin->getError('signupid') ?></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label
                                    class="label-caps mb-3"><?= __('admin_role_tier', 'Administrative Role Tier') ?></label>
                                <div class="text-danger"><?= $admin->getError('role') ?></div>
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <input autocomplete="off" <?= old_checked('role', 'super_admin') ?>
                                            class="btn-check role-check" id="role-admin" name="role" value="super_admin"
                                            type="radio" />
                                        <label class="card role-card p-3 h-100 rounded-3" for="role-admin">
                                            <span
                                                class="material-symbols-outlined text-primary mb-2">admin_panel_settings</span>
                                            <span
                                                class="d-block fw-bold small"><?= __('super_admin', 'Super Admin') ?></span>
                                            <span class="text-muted d-block mt-1"
                                                style="font-size: 0.65rem;"><?= __('super_admin_desc', 'Full system control and root access') ?></span>
                                        </label>
                                    </div>
                                    <div class="col-sm-6">
                                        <input autocomplete="off" <?= old_checked('role', 'regional_coordinator') ?>
                                            class="btn-check role-check" id="role-coord" name="role"
                                            value="regional_coordinator" type="radio" />
                                        <label class="card role-card p-3 h-100 rounded-3" for="role-coord">
                                            <span class="material-symbols-outlined text-primary mb-2">lan</span>
                                            <span
                                                class="d-block fw-bold small"><?= __('regional_coordinator', 'Regional Coordinator') ?></span>
                                            <span class="text-muted d-block mt-1"
                                                style="font-size: 0.65rem;"><?= __('regional_coord_desc', 'Local node oversight and reporting') ?></span>
                                        </label>
                                    </div>

                                </div>
                            </div>
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="label-caps"><?= __('access_password', 'Access Password') ?></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><span
                                                class="material-symbols-outlined">lock</span></span>
                                        <input value="<?= old_value('password') ?>" name="password" class="form-control"
                                            placeholder="••••••••••••" type="password" />
                                        <div class="text-danger"><?= $admin->getError('password') ?></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="label-caps"><?= __('confirm_protocol', 'Confirm Protocol') ?></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><span
                                                class="material-symbols-outlined">sync_lock</span></span>
                                        <input value="<?= old_value('confirm_password') ?>" name="confirm_password"
                                            class="form-control" placeholder="••••••••••••" type="password" />
                                        <div class="text-danger"><?= $admin->getError('confirm_password') ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4 rounded-3 border bg-light mb-4">
                                <div class="form-check d-flex align-items-start gap-3">
                                    <input <?= old_checked('terms', 1) ?> class="form-check-input mt-1 shadow-none"
                                        id="protocol-check" name="terms" value="1" type="checkbox" />
                                    <label class="form-check-label" for="protocol-check">
                                        <span
                                            class="d-block fw-bold small text-dark mb-1"><?= __('compliance_security_ack', 'Compliance & Security Acknowledgment') ?></span>
                                        <p class="mb-0 text-muted" style="font-size: 0.75rem;">
                                            <?= __('compliance_terms', 'I hereby confirm that I have read and will adhere to the Mandatory Security Protocols and Professional Integrity guidelines. I understand that all administrative actions are logged and subject to periodic audit.') ?>
                                        </p>
                                    </label>
                                </div>
                                <div class="text-danger"><?= $admin->getError('terms') ?></div>
                            </div>
                            <button
                                class="btn btn-secondary-custom d-flex align-items-center justify-content-center gap-2"
                                type="submit">
                                <?= __('submit_request', 'Submit Request') ?>
                                <span class="material-symbols-outlined">arrow_forward</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<!-- Footer -->
<footer class="py-4 mt-auto">
    <div class="container-fluid px-lg-5">
        <div class="row align-items-center g-3">
            <div class="col-md-3 text-center text-md-start">
                <span class="fw-bold text-secondary-emphasis"><?= __('admin_sanctuary', 'Admin Sanctuary') ?></span>
            </div>
            <div class="col-md-6 text-center">
                <div class="d-flex flex-wrap justify-content-center gap-4">
                    <a class="text-decoration-none text-muted small fw-medium"
                        href="#"><?= __('privacy_policy', 'Privacy Policy') ?></a>
                    <a class="text-decoration-none text-muted small fw-medium"
                        href="#"><?= __('terms_of_service', 'Terms of Service') ?></a>
                    <a class="text-decoration-none text-muted small fw-medium"
                        href="#"><?= __('security_architecture', 'Security Architecture') ?></a>
                    <a class="text-decoration-none text-muted small fw-medium"
                        href="#"><?= __('compliance', 'Compliance') ?></a>
                </div>
            </div>
            <div class="col-md-3 text-center text-md-end text-muted small">
                <?= __('admin_sanctuary_copyright', '© 2024 Admin Sanctuary.') ?>
            </div>
        </div>
    </div>
</footer>
<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
renderadminFooter();
?>