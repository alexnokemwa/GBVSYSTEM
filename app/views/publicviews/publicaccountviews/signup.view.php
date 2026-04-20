<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>
<!-- Header -->
<?php renderpublicNav(); ?>
<!-- Main Content -->
<main class="flex-grow-1 d-flex align-items-center justify-content-center py-5 px-3">
    <div class="signup-card">
        <div class="row g-0">
            <!-- Left Side: Visual -->
            <div class="col-lg-5 d-none d-lg-block visual-anchor">
                <img alt="Safe Haven"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2uSb1MLGh4APiM7djdI_rFbRGBhe2ZWNGwO6rc2BaU-zCLQssz6ftsBB_Hhige65uYcPR0SzZok2ueWG7ioP5Dtx7mSceB9ysKw1rp0PVS-uTDTq2-1QMYBBOyJB3EsAfM56GljPl-PzS2jBUmwdJCRcRbH0DoznWj-cFZxMQzkKGTRJmZV4C0hEN81_TFsGhfPisw797EPm-t6yDx7v_QNwO4HxEhkE0L9Cdow0qHmY5TvtpZE8eQujIdklX52GHzdA3iuEei1NG" />
                <div class="visual-content">
                    <h2 class="display-6 fw-bolder mb-3">
                        <?= __('signup_visual_title', 'A Safe Space for Your Voice') ?>
                    </h2>
                    <p class="lead opacity-75 mb-4" style="color: var(--primary-fixed);">
                        <?= __('signup_visual_desc', 'Your information is protected by industry-standard encryption. We are here to support you every step of the way.') ?>
                    </p>
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined" style="color: #78dc77;">verified_user</span>
                        <span class="text-uppercase tracking-widest small fw-bold"
                            style="letter-spacing: 0.1em; color: var(--primary-fixed);">
                            <?= __('secure_confidential_title', 'Secure & Confidential') ?>
                        </span>
                    </div>
                </div>
            </div>
            <!-- Right Side: Form -->
            <div class="col-lg-7 form-container">
                <div class="mb-5">
                    <h1 class="display-5 fw-black text-on-surface mb-2" style="letter-spacing: -0.02em;">
                        <?= __('create_account', 'Create Account') ?>
                    </h1>
                    <p class="text-muted">
                        <?= __('signup_subtitle', 'Join our secure network to access support and track your reports safely.') ?>
                    </p>
                </div>
                <!-- Signup Form -->
                <form method="post">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <label class="form-label-custom"><?= __('full_name', 'Full Name') ?></label>
                            <input value="<?= old_value('name') ?>" name="name" class="form-control form-control-custom"
                                id="fullnameinput" placeholder="<?= __('name_placeholder', 'your name') ?>"
                                type="text" />
                            <div class="text-danger"> <?= $user->getError('name') ?></div>
                            <div class="invalid-feedback">
                                <?= __('enter_full_names', 'Please enter full names') ?>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-custom"><?= __('phone_number', 'Phone Number') ?></label>
                            <input value="<?= old_value('phone_number') ?>" name="phone_number"
                                class="form-control form-control-custom" id="phonenumberinput"
                                placeholder="<?= __('phone_placeholder', '07XX XXX XXX') ?>" type="tel" />
                            <div class="text-danger"> <?= $user->getError('phone_number') ?></div>
                            <div class="invalid-feedback">
                                <?= __('enter_valid_phone', 'Please enter a valid phone number') ?>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-custom"><?= __('id_number', 'ID Number') ?></label>
                            <input value="<?= old_value('idno') ?>" name="idno" class="form-control form-control-custom"
                                id="idnoinput" placeholder="<?= __('id_number_placeholder', '12345678') ?>"
                                type="text" />
                            <div class="text-danger"> <?= $user->getError('idno') ?></div>
                            <div class="invalid-feedback">
                                <?= __('enter_valid_id', 'Please enter a valid ID number') ?>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-custom"><?= __('email', 'Email') ?></label>
                            <input value="<?= old_value('email') ?>" name="email"
                                class="form-control form-control-custom" id="emailinput"
                                placeholder="<?= __('email_placeholder', 'example@email.com') ?>" type="email" />
                            <div class="text-danger"> <?= $user->getError('email') ?></div>
                            <div class="invalid-feedback">
                                <?= __('enter_valid_email', 'Please enter a valid email address') ?>
                            </div>
                        </div>
                        <div class="col-sm-6">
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
                                <?= $user->getError('county') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('select_county_error', 'Please select a county') ?>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label-custom"><?= __('ward', 'Ward') ?></label>
                            <select name="ward" class="form-select form-control-custom" id="wardinput">
                                <option disabled <?= old_value('ward') == '' ? 'selected' : '' ?>>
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
                                <?= $user->getError('ward') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('select_ward_error', 'Please select a ward') ?>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-custom"><?= __('village_street', 'Village') ?></label>
                            <input value="<?= old_value('village') ?>" name="village"
                                class="form-control form-control-custom" id="villageinput"
                                placeholder="<?= __('enter_village', 'Your Village') ?>" type="text" />
                            <div class="text-danger"> <?= $user->getError('village') ?></div>
                            <div class="invalid-feedback">
                                <?= __('enter_valid_village', 'Please enter a valid village') ?>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-custom"><?= __('password', 'Password') ?></label>
                            <input value="<?= old_value('password') ?>" name="password"
                                class="form-control form-control-custom" id="passwordinput"
                                placeholder="<?= __('password_placeholder', '••••••••') ?>" type="password" />
                            <div class="text-danger"> <?= $user->getError('password') ?></div>
                            <div class="invalid-feedback">
                                <?= __('enter_password_8_char', 'Please enter a password with at least 8 characters') ?>
                            </div>
                        </div>
                        <div class="col-sm-12 text-center">
                            <label class="form-label-custom"><?= __('confirm_password', 'Confirm Password') ?></label>
                            <input value="<?= old_value('confirm_password') ?>" name="confirm_password"
                                class="form-control form-control-custom" id="confirmpasswordinput"
                                placeholder="<?= __('password_placeholder', '••••••••') ?>" type="password" />
                            <div class="text-danger">
                                <?= $user->getError('confirm_password') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('passwords_dont_match', 'Passwords do not match') ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-check mt-4 mb-4">

                        <input <?= old_checked('terms', 1) ?> class="form-check-input" type="checkbox" id="privacyCheck"
                            name="terms" value="1" />
                        <label class="form-check-label small text-muted ms-2" for="privacyCheck">
                            <?= __('agree_privacy_policy', 'I agree to the') ?> <a
                                class="text-primary text-decoration-none fw-medium"
                                href="<?= ROOT ?>/privacypolicy"><?= __('privacy_policy', 'Privacy Policy') ?></a>.
                            <?= __('i_understand_my_data', 'I understand my data is stored securely and handled with strict confidentiality.') ?>
                        </label>
                        <div class="text-danger">
                            <?= $user->getError('terms') ?>
                        </div>
                        <div class="invalid-feedback">
                            <?= __('agree_privacy_policy_error', 'You must agree to the Privacy Policy') ?>
                        </div>
                    </div>
                    <button class="btn btn-submit mb-4"
                        type="submit"><?= __('create_account', 'Create Account') ?></button>
                    <div class="text-center">
                        <a class="text-primary fw-semibold small text-decoration-none d-block mb-3"
                            href="<?= ROOT ?>/login"><?= __('already_have_account', 'Already have an account?') ?>
                            <?= __('sign_in', 'Sign In') ?></a>
                        <div class="confidential-badge">
                            <span class="material-symbols-outlined"
                                style="font-size: 16px; font-variation-settings: 'FILL' 1;">lock</span>
                            <?= __('info_protected_confidential', 'Your information is protected and confidential') ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<!-- Footer -->
<?php
/**
 *footer inclusion.
 */
renderpublicFooter();
?>