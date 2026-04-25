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
                    <span class="text-muted fw-medium">| <?= __('edit_member', 'Edit Member') ?></span>
                </h2>
                <h2 class="h6 fw-bold mb-0 text-primary d-sm-none">
                    <?= __('edit', 'Edit') ?>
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
        <div class="mx-auto" style="max-width: 800px;">

            <!-- Back Button -->
            <a href="<?= ROOTCASEWORKERS ?>/Teammanagement"
                class="btn btn-light border rounded-pill d-inline-flex align-items-center gap-2 px-4 py-2 mb-4 fw-semibold small">
                <span class="material-symbols-outlined fs-6">arrow_back</span>
                <?= __('back_to_team', 'Back to Team') ?>
            </a>

            <!-- Edit Member Form -->
            <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold mb-0"><?= __('edit_team_member', 'Edit Team Member') ?></h5>
                    <p class="text-muted small mb-0 mt-1">
                        <?= __('edit_member_desc', 'Update the details for this team member.') ?>
                    </p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="<?= ROOTCASEWORKERS ?>/Teammanagement/update">
                        <input type="hidden" name="caseworkerid" value="<?= $caseworker->caseworkerid ?>">

                        <div class="row g-4">
                            <!-- Full Name -->
                            <div class="col-md-6">
                                <label for="full_name" class="form-label fw-semibold small">
                                    <?= __('full_name', 'Full Name') ?>
                                </label>
                                <input type="text" class="form-control" id="full_name" name="full_name"
                                    value="<?= esc($caseworker->full_name) ?>" required>
                            </div>

                            <!-- Staff ID -->
                            <div class="col-md-6">
                                <label for="staff_id" class="form-label fw-semibold small">
                                    <?= __('staff_id', 'Staff ID') ?>
                                </label>
                                <input type="text" class="form-control" id="staff_id" name="staff_id"
                                    value="<?= esc($caseworker->staff_id ?? '') ?>">
                            </div>

                            <!-- Professional Role -->
                            <div class="col-md-6">
                                <label for="professional_role" class="form-label fw-semibold small">
                                    <?= __('professional_role', 'Professional Role') ?>
                                </label>
                                <select class="form-select" id="professional_role" name="professional_role" required>
                                    <option value="Doctor" <?= $caseworker->professional_role === 'Doctor' ? 'selected' : '' ?>>
                                        <?= __('doctor', 'Doctor') ?>
                                    </option>
                                    <option value="Police Officer" <?= $caseworker->professional_role === 'Police Officer' ? 'selected' : '' ?>>
                                        <?= __('police_officer', 'Police Officer') ?>
                                    </option>
                                    <option value="Community Worker" <?= $caseworker->professional_role === 'Community Worker' ? 'selected' : '' ?>>
                                        <?= __('community_worker', 'Community Worker') ?>
                                    </option>
                                    <option value="Legal Assistance" <?= $caseworker->professional_role === 'Legal Assistance' ? 'selected' : '' ?>>
                                        <?= __('legal_assistance', 'Legal Assistance') ?>
                                    </option>
                                </select>
                            </div>

                            <!-- Department -->
                            <div class="col-md-6">
                                <label for="department" class="form-label fw-semibold small">
                                    <?= __('department', 'Department') ?>
                                </label>
                                <select class="form-select" id="department" name="department">
                                    <option value="Crisis Intervention" <?= $caseworker->department === 'Crisis Intervention' ? 'selected' : '' ?>>
                                        <?= __('crisis_intervention', 'Crisis Intervention') ?>
                                    </option>
                                    <option value="Long-term Advocacy" <?= $caseworker->department === 'Long-term Advocacy' ? 'selected' : '' ?>>
                                        <?= __('long_term_advocacy', 'Long-term Advocacy') ?>
                                    </option>
                                    <option value="Medical Support" <?= $caseworker->department === 'Medical Support' ? 'selected' : '' ?>>
                                        <?= __('medical_support', 'Medical Support') ?>
                                    </option>
                                    <option value="Legal Assistance" <?= $caseworker->department === 'Legal Assistance' ? 'selected' : '' ?>>
                                        <?= __('legal_assistance_dept', 'Legal Assistance') ?>
                                    </option>
                                </select>
                            </div>

                            <!-- Phone Number -->
                            <div class="col-md-6">
                                <label for="phone_number" class="form-label fw-semibold small">
                                    <?= __('phone_number', 'Phone Number') ?>
                                </label>
                                <input type="text" class="form-control" id="phone_number" name="phone_number"
                                    value="<?= esc($caseworker->phone_number ?? '') ?>">
                            </div>

                            <!-- Email (Read-only) -->
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold small">
                                    <?= __('email', 'Email') ?>
                                </label>
                                <input type="email" class="form-control" id="email"
                                    value="<?= esc($caseworker->email ?? '') ?>" readonly disabled>
                                <small
                                    class="text-muted"><?= __('email_readonly', 'Email cannot be changed.') ?></small>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-3 justify-content-end">
                            <a href="<?= ROOTCASEWORKERS ?>/Teammanagement"
                                class="btn btn-light border rounded-pill px-4 py-2 fw-semibold">
                                <?= __('cancel', 'Cancel') ?>
                            </a>
                            <button type="submit"
                                class="btn btn-primary rounded-pill px-4 py-2 fw-semibold d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined fs-6">save</span>
                                <?= __('save_changes', 'Save Changes') ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</main>

<?php
rendercaseworkerFooter();
?>