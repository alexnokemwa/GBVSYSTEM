<?php
// reader caseworker header
rendercaseworkerHeader();
?>
<!-- Navbar -->
<?php rendercaseworkerTopNavnotsignedin(); ?>
<div class="flex-grow-1">
    <section class="login-section">
        <div class="sanctuary-box">
            <header class="text-center mb-5">
                <h2 class="fw-bold fs-3 mb-2"><?= __('caseworker_portal_access', 'Caseworker Portal Access') ?></h2>
                <p class="text-muted small">
                    <?= __('caseworker_portal_auth_prompt', 'Please authenticate to continue to your dashboard') ?>
                </p>
            </header>
            <form method="post">
                <!-- Pending/suspended status message -->
                <?php $statusError = $caseworkerindividualsignin->getError('status') ?: $organizationsignin->getError('status'); ?>
                <?php if (!empty($statusError)): ?>
                    <?php $isWarning = strpos($statusError, 'pending') !== false; ?>
                    <div class="alert <?= $isWarning ? 'alert-warning' : 'alert-danger' ?> d-flex align-items-center gap-2 mb-4 py-2 small"
                        role="alert">
                        <span class="material-symbols-outlined fs-5"><?= $isWarning ? 'hourglass_top' : 'block' ?></span>
                        <span><?= $statusError ?></span>
                    </div>
                <?php endif; ?>

                <div class="mb-4 position-relative">
                    <label
                        class="form-label small fw-bold text-muted"><?= __('email_address', 'Email Address') ?></label>
                    <div class="position-relative">

                        <input value="<?= old_value("login") ?>" name="login"
                            class="form-control form-control-underlined"
                            placeholder="<?= __('enter_credentials', 'Enter your credentials') ?>" type="text" />
                        <div class="text-danger" id="loginError">
                            <?= $organizationsignin->getError('org_email') ?: $caseworkerindividualsignin->getError('email') ?>
                        </div>
                        <div class="invalid-feedback">
                            <?= __('enter_valid_email', 'Please enter a valid email address') ?>
                        </div>
                    </div>
                </div>
                <div class="mb-4 position-relative">
                    <label
                        class="text-uppercase small fw-bold tracking-widest text-muted mb-2 d-block"><?= __('password', 'Password') ?></label>
                    <div class="position-relative">

                        <input value="<?= old_value("password") ?>" name="password"
                            class="form-control form-control-underlined"
                            placeholder="<?= __('password_placeholder', '••••••••') ?>" type="password" />
                        <button
                            class="btn btn-link position-absolute end-0 bottom-0 p-0 mb-2 text-muted text-decoration-none"
                            type="button">
                            <div class="text-danger" id="passwordError">
                                <?= $organizationsignin->getError('password') ?: $caseworkerindividualsignin->getError('password') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('enter_valid_password', 'Please enter a valid password') ?>
                            </div>
                        </button>
                    </div>
                </div>
                <button
                    class="btn btn-primary-sanctuary w-100 text-white mt-3 d-flex align-items-center justify-content-center gap-2"
                    type="submit">
                    <span class="material-symbols-outlined">lock_open</span>
                    <?= __('secure_sign_in', 'Secure Sign In') ?>
                </button>
            </form>
            <div class="mt-4 text-center">
                <p class="text-white-50 mb-0 d-none d-md-block">
                    <?= __('military_grade_protection', 'Military-grade protection') ?>
                </p>
                <a class="text-decoration-none small fw-bold" href="#"
                    style="color: var(--primary);"><?= __('forgot_password', 'Forgot Password?') ?></a>
                <div class="d-flex align-items-center justify-content-center my-3 opacity-25">
                    <h1 class="h3 fw-bold text-dark mb-1"><?= __('professional_registry', 'Professional Registry') ?>
                    </h1>
                    <p class="text-muted small mb-0">
                        <?= __('secure_caseworker_access', 'Secure access for verified responders.') ?>
                    </p>
                    <hr class="w-25 mx-2" />
                    <span class="small"><?= __('or_text', 'or') ?></span>
                    <hr class="w-25 mx-2" />
                </div>
                <a class="text-decoration-none fw-bold" href="<?= ROOTCASEWORKERS ?>/caseworkerhome"
                    style="color: var(--secondary);"><?= __('request_access', 'Request Access') ?></a>
            </div>
            <div class="policy-box mt-5">
                <?= __('authorized_personnel_only', '"Authorized Personnel Only. Your session is encrypted and monitored for security. Accessing this system without authorization is strictly prohibited."') ?>
            </div>
            <div class="mt-4 text-center text-muted small opacity-50">
                <?= __('protected_by_security_protocol', 'Protected by GBV System Security Protocol v4.2.0') ?>
            </div>
        </div>
    </section>
</div>

<?php

rendercaseworkerFooter();
?>