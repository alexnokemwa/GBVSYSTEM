<?php
// reader caseworker header
rendercaseworkerHeader();
?>
<!-- Navbar -->
<?php
rendercaseworkerTopNavnotsignedin();
?>
<main class="container py-5 mt-5">
    <div class="row g-5 align-items-start">
        <!-- Left Column: Branding -->
        <div class="col-lg-5 py-lg-4">
            <div class="mb-5">
                <span class="label-accent d-block mb-2"><?= __('join_our_network', 'Join our network') ?></span>
                <h1 class="display-5 fw-bold mb-3"><?= __('organization_registration', 'Organization Registration') ?>
                </h1>
                <p class="lead text-muted">
                    <?= __('organization_registration_desc', 'Become a verified partner in our mission to provide safety through GBV System. Register your organization to access our secure resource distribution network.') ?>
                </p>
            </div>
            <div class="mb-5">
                <!-- Feature 1 -->
                <div class="feature-card">
                    <div class="icon-box-secondary">
                        <span class="material-symbols-outlined">verified_user</span>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1"><?= __('trusted_network', 'Trusted Network') ?></h5>
                        <p class="small text-muted mb-0">
                            <?= __('trusted_network_desc', 'Each member is manually vetted to ensure the highest standards of integrity.') ?>
                        </p>
                    </div>
                </div>
                <h5 class="fw-bold mb-1"><?= __('end_to_end_encryption', 'End-to-End Encryption') ?></h5>
                <p class="small text-muted mb-0">
                    <?= __('end_to_end_encryption_desc', 'Your sensitive data and communications are shielded by military-grade security.') ?>
                </p>
            </div>
            <!-- Notice Card -->
            <div class="notice-card mt-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-primary">info</span>
                    <h6 class="fw-bold mb-0" style="color: #004786;">
                        <?= __('manual_verification_notice', 'Manual Verification Notice') ?>
                    </h6>
                </div>
                <p class="small text-muted mb-0">
                    <?= __('manual_verification_desc', 'To maintain the security of GBV System, all registrations undergo a 48-hour manual review process by our vetting committee.') ?>
                </p>
            </div>
        </div>

        <!-- Right Column: Registration Form -->
        <div class="col-lg-7">
        <div class="card registration-card">
            <form method="post">
                <!-- Section 1 -->
                <div class="mb-5">
                    <div class="section-header">
                        <span class="material-symbols-outlined">corporate_fare</span>
                        <h2><?= __('organization_details', 'Organization Details') ?></h2>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label"><?= __('organization_name', 'Organization Name') ?></label>
                            <input value="<?= old_value('org_name') ?>" id="organizationnameinput" name="org_name"
                                class="form-control"
                                placeholder="<?= __('organization_name_placeholder', 'e.g. Hope Haven Center') ?>"
                                type="text" />
                            <div class="text-danger" id="org_nameError">
                                <?= $organizationsignup->getError('org_name') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('select_organization_name_error', 'Please select organization name') ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?= __('license_number', 'License Number') ?></label>
                            <input value="<?= old_value('org_idno') ?>" name="org_idno" id="licensenumberinput"
                                class="form-control"
                                placeholder="<?= __('license_number_placeholder', 'REG-12345678') ?>" type="text" />
                            <div class="text-danger" id="org_idnoError">
                                <?= $organizationsignup->getError('org_idno') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('valid_license_number_error', 'Please enter a valid license number') ?>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label"><?= __('organization_type', 'Organization Type') ?></label>
                            <select class="form-select" id="org_typeinput" name="org_type" required>
                                <option value="" disabled <?= old_value('org_type') == '' ? 'selected' : '' ?>>
                                    <?= __('select_option', 'Select an option') ?>
                                </option>
                                <option value="Non-Profit NGO" <?= old_value('org_type') == 'Non-Profit NGO' ? 'selected' : '' ?>>
                                    <?= __('non_profit_ngo', 'Non-Profit NGO') ?>
                                </option>
                                <option value="Government Agency" <?= old_value('org_type') == 'Government Agency' ? 'selected' : '' ?>>
                                    <?= __('government_agency', 'Government Agency') ?>
                                </option>
                                <option value="Community Resource Center" <?= old_value('org_type') == 'Community Resource Center' ? 'selected' : '' ?>>
                                    <?= __('community_resource_center', 'Community Resource Center') ?>
                                </option>
                                <option value="Healthcare Provider" <?= old_value('org_type') == 'Healthcare Provider' ? 'selected' : '' ?>>
                                    <?= __('healthcare_provider', 'Healthcare Provider') ?>
                                </option>
                            </select>
                            <div class="text-danger" id="org_typeError">
                                <?= $organizationsignup->getError('org_type') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('select_org_type_error', 'Please select an organization type') ?>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Section 2 -->
                <div class="mb-5">
                    <div class="section-header">
                        <span class="material-symbols-outlined">contact_mail</span>
                        <h2><?= __('contact_information', 'Contact Information') ?></h2>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label"><?= __('official_email', 'Official Email') ?></label>
                            <input value="<?= old_value("org_email") ?>" id="org_emailinput" name="org_email"
                                class="form-control"
                                placeholder="<?= __('official_email_placeholder', 'eg: admin@organization.org') ?>"
                                type="email" />
                            <div class="text-danger" id="org_emailError">
                                <?= $organizationsignup->getError('org_email') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('enter_valid_email', 'Please enter a valid email address') ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label"><?= __('official_phone_number', 'Official Phone Number') ?></label>
                            <input value="<?= old_value('org_phone_number') ?>" name="org_phone_number"
                                class="form-control" placeholder="<?= __('phone_placeholder', '+1 (555) 000-0000') ?>"
                                type="tel" />
                            <div class="text-danger" id="org_phone_numberError">
                                <?= $organizationsignup->getError('org_phone_number') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('enter_phone_number_error', 'Please enter a phone number') ?>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box">
                                <span class="material-symbols-outlined">location_on</span>
                            </div>
                            <h2 class="h5 fw-bold mb-0"><?= __('organization_location', 'Organization Location') ?></h2>
                        </div>
                        <div class="row ">
                            <div class="col-md-4">
                                <label class="form-label-custom"><?= __('county', 'County') ?></label>
                                <select class="form-select" id="countyinput" name="county" required>
                                    <option value="" disabled <?= old_value('county') == '' ? 'selected' : '' ?>>
                                        <?= __('select_county', 'Select County') ?>
                                    </option>
                                    <option value="Nairobi" <?= old_value('county') == 'Nairobi' ? 'selected' : '' ?>>
                                        <?= __('nairobi', 'Nairobi') ?>
                                    </option>
                                    <option value="Mombasa" <?= old_value('county') == 'Mombasa' ? 'selected' : '' ?>>
                                        <?= __('mombasa', 'Mombasa') ?>
                                    </option>
                                    <option value="Kisumu" <?= old_value('county') == 'Kisumu' ? 'selected' : '' ?>>
                                        <?= __('kisumu', 'Kisumu') ?>
                                    </option>
                                </select>
                                <div class="text-danger" id="countyError">
                                    <?= $organizationsignup->getError('county') ?>
                                </div>
                                <div class="invalid-feedback">
                                    <?= __('select_county_error', 'Please select a county') ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label-custom"><?= __('ward', 'Ward') ?></label>
                                <select class="form-select" id="wardinput" name="ward" required>
                                    <option value="" disabled <?= old_value('ward') == '' ? 'selected' : '' ?>>
                                        <?= __('select_ward', 'Select Ward') ?>
                                    </option>
                                    <option value="Nairobi" <?= old_value('ward') == 'Nairobi' ? 'selected' : '' ?>>
                                        <?= __('nairobi', 'Nairobi') ?>
                                    </option>
                                    <option value="Mombasa" <?= old_value('ward') == 'Mombasa' ? 'selected' : '' ?>>
                                        <?= __('mombasa', 'Mombasa') ?>
                                    </option>
                                    <option value="Kisumu" <?= old_value('ward') == 'Kisumu' ? 'selected' : '' ?>>
                                        <?= __('kisumu', 'Kisumu') ?>
                                    </option>
                                </select>
                                <div class="text-danger" id="wardError">
                                    <?= $organizationsignup->getError('ward') ?>
                                </div>
                                <div class="invalid-feedback"><?= __('select_ward_error', 'Please select a ward') ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label"><?= __('village_street', 'Village/Street') ?></label>
                                <input value="<?= old_value('village') ?>" name="village" id="villageinput"
                                    class="form-control form-control-custom shadow-none"
                                    placeholder="<?= __('enter_village', 'Enter Village') ?>" type="text" />
                                <div class="text-danger" id="villageError">
                                    <?= $organizationsignup->getError('village') ?>
                                </div>
                                <div class="invalid-feedback">
                                    <?= __('enter_village_error', 'Please enter the village or street') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Section 3 -->
                <div class="mb-5">
                    <div class="section-header">
                        <span class="material-symbols-outlined">admin_panel_settings</span>
                        <h2><?= __('administrative_account', 'Administrative Account') ?></h2>
                    </div>
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label"><?= __('admin_name', 'Admin Name') ?></label>
                            <input value="<?= old_value('admin_name') ?>" name="admin_name" class="form-control"
                                placeholder="<?= __('admin_name_placeholder', 'Full legal name') ?>" type="text" />
                            <div class="text-danger" id="admin_nameError">
                                <?= $organizationsignup->getError('admin_name') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('enter_admin_name_error', 'Please enter the admin\'s full name') ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?= __('password', 'Password') ?></label>
                            <input value="<?= old_value('password') ?>" name="password" class="form-control"
                                placeholder="<?= __('password_placeholder', '••••••••') ?>" type="password" />
                            <div class="text-danger" id="passwordError">
                                <?= $organizationsignup->getError('password') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('enter_valid_password', 'Please enter a valid password') ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?= __('confirm_password', 'Confirm Password') ?></label>
                            <input value="<?= old_value('confirm_password') ?>" name="confirm_password"
                                class="form-control" placeholder="<?= __('password_placeholder', '••••••••') ?>"
                                type="password" />
                            <div class="text-danger" id="confirm_passwordError">
                                <?= $organizationsignup->getError('confirm_password') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('passwords_do_not_match', 'Passwords do not match') ?>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Submission -->
                <div class="mt-4">
                    <div class="form-check mb-4">
                        <input <?= old_checked('terms', 1) ?> value="1" name="terms" class="form-check-input"
                            id="termsCheck" type="checkbox" />
                        <label class="form-check-label small text-muted ms-2" for="termsCheck">
                            <?= __('certify_authorized_representative', 'I certify that I am authorized to represent this organization and agree to the') ?>
                            <a class="text-primary fw-bold text-decoration-none"
                                href="#"><?= __('terms_of_service', 'Terms of Service') ?></a>
                            <?= __('and_text', 'and') ?> <a class="text-primary fw-bold text-decoration-none"
                                href="#"><?= __('privacy_policy', 'Privacy Policy') ?></a>.
                        </label>
                    </div>
                    <button class="col-12 btn btn-submit" type="submit">
                        <?= __('request_verification_sign_up', 'Request Verification & Sign Up') ?>
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                    <p class="text-white-50 mb-0 d-none d-md-block">
                        <?= __('identity_shielded_default', 'Identity shielded by default') ?>
                    </p>
                    <p class="mt-3">
                        <?= __('already_registered', 'Already registered?') ?> <a
                            class="text-primary fw-bold text-decoration-none"
                            href="#"><?= __('sign_in', 'Sign In') ?></a>
                    </p>
                </div>
            </form>
        </div>
    </div>
    </div>
</main>
<!-- Footer -->

<?php

rendercaseworkerFooter();
?>
