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
            <h1 class="hero-title mb-3">Caseworker Registration</h1>
            <p class="text-secondary mx-auto" style="max-width: 500px; color: var(--on-surface-variant) !important;">
                Join our network of dedicated professionals providing a digital sanctuary for those in need.
            </p>
        </div>
        <!-- Registration Form Card -->
        <div class="card registration-card mb-5">
            <form method="post">
                <!-- 1. Professional Identity -->
                <div class="mb-5">
                    <div class="section-header">
                        <span class="material-symbols-outlined text-primary-icon">badge</span>
                        <h2>Professional Identity</h2>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label-custom">Full Name</label>
                            <input value="<?= old_value('full_name') ?>" name="full_name" class="form-control"
                                placeholder="Dr. Jane Smith" type="text" />
                            <div class="text-danger" id="full_nameError">
                                <?= $individualsignup->getError('full_name') ?>
                            </div>
                            <div class="invalid-feedback">Please enter a valid full name</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Staff ID</label>
                            <input value="<?= old_value('staff_id') ?>" name="staff_id" class="form-control"
                                placeholder="SAN-8829-X" type="text" />
                            <div class="text-danger" id="staff_idError">
                                <?= $individualsignup->getError('staff_id') ?>
                                <div class="invalid-feedback">Please enter a valid staff ID</div>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Department</label>
                            <select class="form-select" id="departmentInput" name="department" required>
                                <option value="" disabled <?= old_value('department') == '' ? 'selected' : '' ?>>
                                    Select department
                                </option>
                                <option value="Crisis Intervention" <?= old_value('department') == 'Crisis Intervention' ? 'selected' : '' ?>>
                                    Crisis Intervention
                                </option>
                                <option value="Long-term Advocacy" <?= old_value('department') == 'Long-term Advocacy' ? 'selected' : '' ?>>
                                    Long-term Advocacy
                                </option>
                                <option value="Medical Support" <?= old_value('department') == 'Medical Support' ? 'selected' : '' ?>>
                                    Medical Support
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Organization</label>
                            <select class="form-select" id="organizationInput" name="organization" required>
                                <option value="" disabled <?= old_value('organization') == '' ? 'selected' : '' ?>>
                                    Select organization
                                </option>
                                <?php if (!empty($row)): ?>
                                    <?php foreach ($row as $org): ?>
                                        <option value="<?= $org->org_name ?>" <?= old_value('organization') == $org->org_name ? 'selected' : '' ?>>
                                            <?= $org->org_name ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="The Sanctuary" <?= old_value('organization') == 'The Sanctuary' ? 'selected' : '' ?>>
                                        The Sanctuary
                                    </option>
                                    <option value="Safe Haven" <?= old_value('organization') == 'Safe Haven' ? 'selected' : '' ?>>
                                        Safe Haven
                                    </option>
                                    <option value="Hope Center" <?= old_value('organization') == 'Hope Center' ? 'selected' : '' ?>>
                                        Hope Center
                                    </option>
                                    <option value="Hope" <?= old_value('organization') == 'Hope' ? 'selected' : '' ?>>
                                        Hope
                                    </option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label-custom">Professional Role</label>
                            <select class="form-select" id="professionalRoleInput" name="professional_role" required>
                                <option value="" disabled <?= old_value('professional_role') == '' ? 'selected' : '' ?>>
                                    Select professional role
                                </option>
                                <option value="Doctor" <?= old_value('professional_role') == 'Doctor' ? 'selected' : '' ?>>
                                    Doctor
                                </option>
                                <option value="Police Officer" <?= old_value('professional_role') == 'Police Officer' ? 'selected' : '' ?>>
                                    Police Officer
                                </option>
                                <option value="Community Worker" <?= old_value('professional_role') == 'Community Worker' ? 'selected' : '' ?>>
                                    Community Worker
                                </option>
                                <option value="Legal Assistance" <?= old_value('professional_role') == 'Legal Assistance' ? 'selected' : '' ?>>
                                    Legal Assistance
                                </option>
                            </select>
                        </div>

                    </div>
                </div>
                <!-- 2. Secure Access Credentials -->
                <div class="mb-5">
                    <div class="section-header">
                        <span class="material-symbols-outlined text-primary-icon">lock</span>
                        <h2>Secure Access Credentials</h2>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label-custom">Official Email</label>
                            <input value="<?= old_value('email') ?>" name="email" class="form-control"
                                placeholder="j.smith@sanctuary.org" type="email" />
                            <div class="text-danger" id="emailError">
                                <?= $individualsignup->getError('email') ?>
                            </div>
                            <div class="invalid-feedback">Please enter a valid email address</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Phone Number</label>
                            <input value="<?= old_value('phone_number') ?>" name="phone_number" class="form-control"
                                placeholder="+1 (555) 000-0000" type="tel" />
                            <div class="text-danger" id="phone_numberError">
                                <?= $individualsignup->getError('phone_number') ?>
                                <div class="invalid-feedback">Please enter a valid phone number</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Password</label>
                            <input value="<?= old_value('password') ?>" name="password" class="form-control"
                                placeholder="••••••••" type="password" />
                            <div class="text-danger" id="passwordError">
                                <?= $individualsignup->getError('password') ?>
                                <div class="invalid-feedback">Password must be at least 8 characters long</div>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Confirm Password</label>
                            <input value="<?= old_value('confirm_password') ?>" name="confirm_password"
                                class="form-control" placeholder="••••••••" type="password" />
                            <div class="text-danger" id="confirm_passwordError">
                                <?= $individualsignup->getError('confirm_password') ?>
                            </div>
                            <div class="invalid-feedback">Passwords do not match</div>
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
                            <div class="invalid-feedback">You must agree to the terms and conditions</div>
                        <label class="form-check-label small" for="terms"
                            style="color: var(--on-surface-variant); line-height: 1.6;">
                            I hereby certify that the information provided is accurate and I agree to abide by The
                            Sanctuary's <a class="text-link" href="#">Confidentiality Protocol</a> and <a
                                class="text-link" href="#">Ethics Guidelines</a>.
                        </label>
                    </div>
                </div>
                <!-- 4. Actions -->
                <div class="text-center">
                    <button class="btn btn-submit mb-4" type="submit">Request Registration</button>
                    <p class="mb-0" style="color: var(--on-surface-variant);">
                        Already have an account? <a class="text-link" href="#">Sign In</a>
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
                    <h3 class="h6 fw-bold mb-2">Encrypted</h3>
                    <p class="small mb-0" style="color: var(--on-surface-variant);">End-to-end encryption for all
                        caseworker-survivor communications.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="trust-badge">
                    <div class="icon-circle bg-secondary-fixed">
                        <span class="material-symbols-outlined">verified_user</span>
                    </div>
                    <h3 class="h6 fw-bold mb-2">Verified</h3>
                    <p class="small mb-0" style="color: var(--on-surface-variant);">Multi-stage verification process
                        to ensure professional integrity.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="trust-badge">
                    <div class="icon-circle bg-tertiary-fixed">
                        <span class="material-symbols-outlined">security</span>
                    </div>
                    <h3 class="h6 fw-bold mb-2">Secure</h3>
                    <p class="small mb-0" style="color: var(--on-surface-variant);">HIPAA-compliant data storage and
                        rigorous access controls.</p>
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
                <div class="footer-ethos">The Sanctuary Ethos</div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="d-flex flex-wrap justify-content-center gap-4">
                    <a class="small text-decoration-none text-secondary" href="#">Privacy Protocol</a>
                    <a class="small text-decoration-none text-secondary" href="#">Terms of Service</a>
                    <a class="small text-decoration-none text-secondary" href="#">Emergency Contact</a>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="small text-secondary">© 2024 The Sanctuary Ethos</div>
            </div>
        </div>
    </div>
</footer>


<?php

rendercaseworkerFooter();
?>