<?php
rendercaseworkerHeader();
?>
<?php
renderorganizationNav();
?>
<!-- Main Content Area -->
<main class="main-content">
    <!-- Top Navbar -->
    <header class="top-navbar d-flex align-items-center justify-content-between px-3 px-lg-4">
        <div class="d-flex align-items-center gap-2">
            <button aria-controls="mobileSidebar" class="btn d-lg-none p-0 border-0 me-2"
                data-bs-target="#mobileSidebar" data-bs-toggle="offcanvas" type="button">
                <span class="material-symbols-outlined fs-2">menu</span>
            </button>
            <div>
                <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">
                    <?= esc($org_name ?? __('team_management', 'Team Management')) ?>
                    <span class="text-muted fw-medium">| <?= __('view_profile', 'View Profile') ?></span>
                </h2>
                <h2 class="h6 fw-bold mb-0 text-primary d-sm-none">
                    <?= __('profile', 'Profile') ?>
                </h2>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-4">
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
        <div class="mx-auto" style="max-width: 1000px;">

            <!-- Back Button -->
            <a href="<?= ROOTCASEWORKERS ?>/Teammanagement"
                class="btn btn-light border rounded-pill d-inline-flex align-items-center gap-2 px-4 py-2 mb-4 fw-semibold small">
                <span class="material-symbols-outlined fs-6">arrow_back</span>
                <?= __('back_to_team', 'Back to Team') ?>
            </a>

            <!-- Profile Header Card -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 1rem;">
                <div class="card-body p-4 p-lg-5">
                    <div class="d-flex flex-wrap align-items-center gap-4">
                        <div class="avatar-circle-large"
                            style="width: 80px; height: 80px; background-color: #d4e3ff; color: #004583; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; font-weight: 700;">
                            <?= strtoupper(substr($caseworker->full_name, 0, 2)) ?>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h3 class="fw-bold mb-0"><?= esc($caseworker->full_name) ?></h3>
                                <?php
                                $status = strtolower(trim($caseworker->status ?? 'pending'));
                                $statusBadge = match ($status) {
                                    'active' => 'bg-success-subtle text-success',
                                    'suspended' => 'bg-danger-subtle text-danger',
                                    default => 'bg-warning-subtle text-warning'
                                };
                                ?>
                                <span class="badge <?= $statusBadge ?> rounded-pill px-3 py-1 fw-semibold">
                                    <?= esc(ucfirst($caseworker->status ?? 'Pending')) ?>
                                </span>
                            </div>
                            <p class="text-muted mb-0">
                                <span
                                    class="badge bg-light text-secondary rounded-pill px-3 py-1 fw-semibold me-2"><?= esc($caseworker->professional_role ?? 'Unassigned') ?></span>
                                <span class="small"><?= esc($caseworker->staff_id ?? '') ?></span>
                            </p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="<?= ROOTCASEWORKERS ?>/Teammanagement/edit?id=<?= $caseworker->caseworkerid ?>"
                                class="btn btn-outline-primary rounded-pill d-flex align-items-center gap-2 px-4 py-2 fw-semibold">
                                <span class="material-symbols-outlined fs-6">edit</span>
                                <?= __('edit', 'Edit') ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Details & Case Stats -->
            <div class="row g-4">
                <!-- Left: Personal Details -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem;">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0"><?= __('personal_details', 'Personal Details') ?></h5>
                        </div>
                        <div class="card-body p-4 pt-2">
                            <div class="mb-3">
                                <label class="small text-muted fw-semibold text-uppercase"
                                    style="letter-spacing: 0.5px;">
                                    <?= __('full_name', 'Full Name') ?>
                                </label>
                                <p class="fw-medium mb-0"><?= esc($caseworker->full_name) ?></p>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted fw-semibold text-uppercase"
                                    style="letter-spacing: 0.5px;">
                                    <?= __('staff_id', 'Staff ID') ?>
                                </label>
                                <p class="fw-medium mb-0 font-monospace"><?= esc($caseworker->staff_id ?? 'N/A') ?></p>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted fw-semibold text-uppercase"
                                    style="letter-spacing: 0.5px;">
                                    <?= __('email', 'Email') ?>
                                </label>
                                <p class="fw-medium mb-0"><?= esc($caseworker->email ?? 'N/A') ?></p>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted fw-semibold text-uppercase"
                                    style="letter-spacing: 0.5px;">
                                    <?= __('phone_number', 'Phone Number') ?>
                                </label>
                                <p class="fw-medium mb-0"><?= esc($caseworker->phone_number ?? 'N/A') ?></p>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted fw-semibold text-uppercase"
                                    style="letter-spacing: 0.5px;">
                                    <?= __('professional_role', 'Professional Role') ?>
                                </label>
                                <p class="fw-medium mb-0"><?= esc($caseworker->professional_role ?? 'Unassigned') ?></p>
                            </div>
                            <div class="mb-0">
                                <label class="small text-muted fw-semibold text-uppercase"
                                    style="letter-spacing: 0.5px;">
                                    <?= __('department', 'Department') ?>
                                </label>
                                <p class="fw-medium mb-0"><?= esc($caseworker->department ?? 'N/A') ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Case Statistics -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem;">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0"><?= __('case_statistics', 'Case Statistics') ?></h5>
                        </div>
                        <div class="card-body p-4 pt-2">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="bg-primary bg-opacity-10 rounded-3 p-3 text-center">
                                        <span
                                            class="material-symbols-outlined text-primary d-block mb-1">assignment</span>
                                        <h4 class="fw-bold text-primary mb-0"><?= $total_cases ?? 0 ?></h4>
                                        <small class="text-muted"><?= __('total_cases', 'Total Cases') ?></small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-success bg-opacity-10 rounded-3 p-3 text-center">
                                        <span
                                            class="material-symbols-outlined text-success d-block mb-1">check_circle</span>
                                        <h4 class="fw-bold text-success mb-0"><?= $active_cases ?? 0 ?></h4>
                                        <small class="text-muted"><?= __('active_cases', 'Active') ?></small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-warning bg-opacity-10 rounded-3 p-3 text-center">
                                        <span class="material-symbols-outlined text-warning d-block mb-1">pending</span>
                                        <h4 class="fw-bold text-warning mb-0"><?= $pending_cases ?? 0 ?></h4>
                                        <small class="text-muted"><?= __('pending', 'Pending') ?></small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-info bg-opacity-10 rounded-3 p-3 text-center">
                                        <span class="material-symbols-outlined text-info d-block mb-1">done_all</span>
                                        <h4 class="fw-bold text-info mb-0"><?= $resolved_cases ?? 0 ?></h4>
                                        <small class="text-muted"><?= __('resolved', 'Resolved') ?></small>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Quick Actions -->
                            <h6 class="fw-bold mb-3"><?= __('quick_actions', 'Quick Actions') ?></h6>
                            <div class="d-flex flex-column gap-2">
                                <?php if ($status === 'active'): ?>
                                    <a href="<?= ROOTCASEWORKERS ?>/Teammanagement/togglestatus?id=<?= $caseworker->caseworkerid ?>"
                                        class="btn btn-outline-danger rounded-pill d-flex align-items-center gap-2 py-2 fw-semibold"
                                        onclick="return confirm('<?= __('confirm_suspend', 'Are you sure you want to suspend this team member?') ?>')">
                                        <span class="material-symbols-outlined fs-6">block</span>
                                        <?= __('suspend_member', 'Suspend Member') ?>
                                    </a>
                                <?php else: ?>
                                    <a href="<?= ROOTCASEWORKERS ?>/Teammanagement/togglestatus?id=<?= $caseworker->caseworkerid ?>"
                                        class="btn btn-outline-success rounded-pill d-flex align-items-center gap-2 py-2 fw-semibold"
                                        onclick="return confirm('<?= __('confirm_activate', 'Are you sure you want to activate this team member?') ?>')">
                                        <span class="material-symbols-outlined fs-6">check_circle</span>
                                        <?= __('activate_member', 'Activate Member') ?>
                                    </a>
                                <?php endif; ?>
                                <a href="<?= ROOTCASEWORKERS ?>/Teammanagement/remove?id=<?= $caseworker->caseworkerid ?>"
                                    class="btn btn-outline-danger rounded-pill d-flex align-items-center gap-2 py-2 fw-semibold"
                                    onclick="return confirm('<?= __('confirm_remove', 'Are you sure you want to remove this team member from your organization? This action cannot be undone.') ?>')">
                                    <span class="material-symbols-outlined fs-6">person_remove</span>
                                    <?= __('remove_member', 'Remove from Organization') ?>
                                </a>
                            </div>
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