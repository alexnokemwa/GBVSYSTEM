<?php
// reader caseworker header
rendercaseworkerHeader();
?>
<!-- TopNavBar -->
<?php
rendercaseworkerTopNavnotsignedin();
?>
<main style="padding-top: 7rem; padding-bottom: 4rem;">
    <div class="container" style="max-width: 900px;">
        <!-- Header Section -->
        <div class="text-center mb-5">
            <h1 class="hero-title mb-3"><?= __('caseworker_registration', 'Caseworker Registration') ?></h1>
            <p class="text-secondary mx-auto" style="max-width: 500px; color: var(--on-surface-variant) !important;">
                <?= __('caseworker_registration_desc', 'Join our network of dedicated professionals providing GBV System support for those in need.') ?>
            </p>
        </div>
        <!-- Registration Form Card -->
        <div class="card registration-card mb-5">
            <form method="post">
                <!-- 1. Professional Identity -->
                <div class="mb-5">
                    <div class="section-header">
                        <span class="material-symbols-outlined text-primary-icon">badge</span>
                        <h2><?= __('professional_identity', 'Professional Identity') ?></h2>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label-custom"><?= __('full_name', 'Full Name') ?></label>
                            <input value="<?= old_value('full_name') ?>" name="full_name" class="form-control"
                                placeholder="<?= __('full_name_placeholder', 'Dr. Jane Smith') ?>" type="text" />
                            <div class="text-danger" id="full_nameError">
                                <?= $individualsignup->getError('full_name') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('valid_full_name_error', 'Please enter a valid full name') ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom"><?= __('staff_id', 'Staff ID') ?></label>
                            <input value="<?= old_value('staff_id') ?>" name="staff_id" class="form-control"
                                placeholder="<?= __('staff_id_placeholder', 'SAN-8829-X') ?>" type="text" />
                            <div class="text-danger" id="staff_idError">
                                <?= $individualsignup->getError('staff_id') ?>
                                <div class="invalid-feedback">
                                    <?= __('staff_id_error', 'Please enter a valid staff ID') ?>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom"><?= __('department', 'Department') ?></label>
                            <select class="form-select" id="departmentInput" name="department" required>
                                <option value="" disabled <?= old_value('department') == '' ? 'selected' : '' ?>>
                                    <?= __('select_department', 'Select department') ?>
                                </option>
                                <option value="Crisis Intervention" <?= old_value('department') == 'Crisis Intervention' ? 'selected' : '' ?>>
                                    <?= __('crisis_intervention', 'Crisis Intervention') ?>
                                </option>
                                <option value="Long-term Advocacy" <?= old_value('department') == 'Long-term Advocacy' ? 'selected' : '' ?>>
                                    <?= __('long_term_advocacy', 'Long-term Advocacy') ?>
                                </option>
                                <option value="Medical Support" <?= old_value('department') == 'Medical Support' ? 'selected' : '' ?>>
                                    <?= __('medical_support', 'Medical Support') ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom"><?= __('organization', 'Organization') ?></label>
                            <select class="form-select" id="organizationInput" name="organization" required>
                                <option value="" disabled <?= old_value('organization') == '' ? 'selected' : '' ?>>
                                    <?= __('select_organization', 'Select organization') ?>
                                </option>
                                <?php if (!empty($row)): ?>
                                    <?php foreach ($row as $org): ?>
                                        <?php
                                        $selected = false;
                                        if (old_value('organization') == $org->org_name) {
                                            $selected = true;
                                        } elseif (!empty($invited_org) && strtolower(trim($invited_org)) === strtolower(trim($org->org_name))) {
                                            $selected = true;
                                        }
                                        ?>
                                        <option value="<?= $org->org_name ?>" <?= $selected ? 'selected' : '' ?>>
                                            <?= $org->org_name ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <?php
                                    $defaultOrgs = ['The Sanctuary', 'Safe Haven', 'Hope Center'];
                                    ?>
                                    <?php foreach ($defaultOrgs as $orgName): ?>
                                        <?php
                                        $selected = false;
                                        if (old_value('organization') == $orgName) {
                                            $selected = true;
                                        } elseif (!empty($invited_org) && strtolower(trim($invited_org)) === strtolower(trim($orgName))) {
                                            $selected = true;
                                        }
                                        ?>
                                        <option value="<?= $orgName ?>" <?= $selected ? 'selected' : '' ?>>
                                            <?= __(strtolower(str_replace(' ', '_', $orgName)), $orgName) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label-custom"><?= __('professional_role', 'Professional Role') ?></label>
                            <select class="form-select" id="professionalRoleInput" name="professional_role" required>
                                <option value="" disabled <?= old_value('professional_role') == '' ? 'selected' : '' ?>>
                                    <?= __('select_professional_role', 'Select professional role') ?>
                                </option>
                                <option value="Doctor" <?= old_value('professional_role') == 'Doctor' ? 'selected' : '' ?>>
                                    <?= __('doctor', 'Doctor') ?>
                                </option>
                                <option value="Police Officer" <?= old_value('professional_role') == 'Police Officer' ? 'selected' : '' ?>>
                                    <?= __('police_officer', 'Police Officer') ?>
                                </option>
                                <option value="Community Worker" <?= old_value('professional_role') == 'Community Worker' ? 'selected' : '' ?>>
                                    <?= __('community_worker', 'Community Worker') ?>
                                </option>
                                <option value="Legal Assistance" <?= old_value('professional_role') == 'Legal Assistance' ? 'selected' : '' ?>>
                                    <?= __('legal_assistance', 'Legal Assistance') ?>
                                </option>
                            </select>
                        </div>

                    </div>
                </div>
                <!-- 2. Secure Access Credentials -->
                <div class="mb-5">
                    <div class="section-header">
                        <span class="material-symbols-outlined text-primary-icon">lock</span>
                        <h2><?= __('secure_access_credentials', 'Secure Access Credentials') ?></h2>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label-custom"><?= __('official_email', 'Official Email') ?></label>
                            <input value="<?= old_value('email') ?>" name="email" class="form-control"
                                placeholder="<?= __('official_email_placeholder', 'j.smith@gbvsystem.org') ?>"
                                type="email" />
                            <div class="text-danger" id="emailError">
                                <?= $individualsignup->getError('email') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('enter_valid_email', 'Please enter a valid email address') ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom"><?= __('phone_number', 'Phone Number') ?></label>
                            <input value="<?= old_value('phone_number') ?>" name="phone_number" class="form-control"
                                placeholder="<?= __('phone_placeholder', '+1 (555) 000-0000') ?>" type="tel" />
                            <div class="text-danger" id="phone_numberError">
                                <?= $individualsignup->getError('phone_number') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('enter_valid_phone', 'Please enter a valid phone number') ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom"><?= __('password', 'Password') ?></label>
                        <input value="<?= old_value('password') ?>" name="password" class="form-control"
                            placeholder="<?= __('password_placeholder', '••••••••') ?>" type="password" />
                        <div class="text-danger" id="passwordError">
                            <?= $individualsignup->getError('password') ?>
                            <div class="invalid-feedback">
                                <?= __('password_min_length', 'Password must be at least 8 characters long') ?>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom"><?= __('confirm_password', 'Confirm Password') ?></label>
                        <input value="<?= old_value('confirm_password') ?>" name="confirm_password" class="form-control"
                            placeholder="<?= __('password_placeholder', '••••••••') ?>" type="password" />
                        <div class="text-danger" id="confirm_passwordError">
                            <?= $individualsignup->getError('confirm_password') ?>
                        </div>
                        <div class="invalid-feedback"><?= __('passwords_do_not_match', 'Passwords do not match') ?>
                        </div>
                    </div>
                </div>
        </div>
        <!-- 3. Agreement -->
        <div class="agreement-box mb-5">
            <div class="d-flex gap-3">
                <input <?= old_checked('terms', 1) ?> value="1" class="form-check-input flex-shrink-0" id="terms"
                    type="checkbox" />
                <div class="text-danger" id="termsError">
                    <?= $individualsignup->getError('terms') ?>
                </div>
                <div class="invalid-feedback">
                    <?= __('agree_terms_error', 'You must agree to the terms and conditions') ?>
                </div>
                <label class="form-check-label small" for="terms"
                    style="color: var(--on-surface-variant); line-height: 1.6;">
                    <?= __('agreement_statement_start', 'I hereby certify that the information provided is accurate and I agree to abide by GBV System\'s') ?>
                    <a class="text-link" href="#"><?= __('confidentiality_protocol', 'Confidentiality Protocol') ?></a>
                    <?= __('and_text', 'and') ?> <a class="text-link"
                        href="#"><?= __('ethics_guidelines', 'Ethics Guidelines') ?></a>.
                </label>
            </div>
        </div>
        <!-- 4. Actions -->
        <div class="text-center">
            <button class="btn btn-submit mb-4"
                type="submit"><?= __('request_registration', 'Request Registration') ?></button>
            <p class="mb-0" style="color: var(--on-surface-variant);">
                <?= __('already_have_account', 'Already have an account?') ?> <a class="text-link"
                    href="#"><?= __('sign_in', 'Sign In') ?></a>
            </p>
        </div>
        </form>
    </div>
    <!-- 5. Trust Badge Bento -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="trust-badge">
                <div class="icon-circle bg-primary-fixed">
                    <span class="material-symbols-outlined">encrypted</span>
                </div>
                <h3 class="h6 fw-bold mb-2"><?= __('encrypted', 'Encrypted') ?></h3>
                <p class="small mb-0" style="color: var(--on-surface-variant);">
                    <?= __('encrypted_desc', 'End-to-end encryption for all caseworker-survivor communications.') ?>
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="trust-badge">
                <div class="icon-circle bg-secondary-fixed">
                    <span class="material-symbols-outlined">verified_user</span>
                </div>
                <h3 class="h6 fw-bold mb-2"><?= __('verified', 'Verified') ?></h3>
                <p class="small mb-0" style="color: var(--on-surface-variant);">
                    <?= __('verified_desc', 'Multi-stage verification process to ensure professional integrity.') ?>
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="trust-badge">
                <div class="icon-circle bg-tertiary-fixed">
                    <span class="material-symbols-outlined">security</span>
                </div>
                <h3 class="h6 fw-bold mb-2"><?= __('secure', 'Secure') ?></h3>
                <p class="small mb-0" style="color: var(--on-surface-variant);">
                    <?= __('secure_desc', 'HIPAA-compliant data storage and rigorous access controls.') ?>
                </p>
            </div>
        </div>
    </div>
    </div>
</main>
<!-- Footer -->
<footer>
    <div class="container-xl">
        <div class="row align-items-center text-center text-md-start">
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="footer-ethos"><?= __('the_sanctuary_ethos', 'GBV System Ethos') ?></div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="d-flex flex-wrap justify-content-center gap-4">
                    <a class="small text-decoration-none text-secondary"
                        href="#"><?= __('privacy_protocol', 'Privacy Protocol') ?></a>
                    <a class="small text-decoration-none text-secondary"
                        href="#"><?= __('terms_of_service', 'Terms of Service') ?></a>
                    <a class="small text-decoration-none text-secondary"
                        href="#"><?= __('emergency_contact', 'Emergency Contact') ?></a>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="small text-secondary">
                    <?= __('copyright_the_sanctuary_ethos', '© 2024 GBV System Ethos') ?>
                </div>
            </div>
        </div>
    </div>
</footer>


<?php

rendercaseworkerFooter();
?>