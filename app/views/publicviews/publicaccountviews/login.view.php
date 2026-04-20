<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>
<?php renderpublicNav(); ?>
<main class="container-fluid flex-grow-1 d-flex align-items-center justify-content-center py-5 mt-5">
    <div style="width: 100%; max-width: 440px;">
        <div class="position-relative">
            <!-- Background blurs -->
            <div class="decorative-blur"
                style="top: -50px; left: -50px; width: 100px; height: 100px; background: rgba(var(--bs-primary-rgb), 0.05);">
            </div>
            <div class="decorative-blur"
                style="bottom: -50px; right: -50px; width: 150px; height: 150px; background: rgba(0, 110, 28, 0.05);">
            </div>
            <div class="auth-card-outer">
                <div class="auth-card-inner">
                    <header class="mb-4">
                        <h1 class="h2 fw-bolder text-dark mb-2"><?= __('sign_in', 'Sign In') ?></h1>
                        <p class="text-muted small">
                            <?= __('login_subtitle', 'Access your secure dashboard to manage reports and find support.') ?>
                        </p>
                    </header>
                    <form method="post">
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label-custom mb-0"><?= __('phone_number', 'Phone Number') ?></label>
                                <button class="btn btn-link p-0 text-primary text-decoration-none"
                                    style="font-size: 10px; font-weight: 500;" type="button">
                                    <?= __('why_ask_this', 'Why we ask this') ?> <span class="material-symbols-outlined"
                                        style="font-size: 12px;">info</span>
                                </button>
                            </div>
                            <input value="<?= old_value('Phone Number') ?>" name="phone_number"
                                class="form-control form-control-custom" id="phonenumberinput"
                                placeholder="<?= __('phone_placeholder', '••••••••') ?>" type="tel" />
                            <div class="text-danger">
                                <?= $user->getError('phone_number') ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= __('enter_correct_phone', 'Please enter a correct phone number') ?>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label-custom mb-0"><?= __('password', 'Password') ?></label>
                                <a class="text-primary text-decoration-none" href="#"
                                    style="font-size: 10px; font-weight: 500;"><?= __('forgot_password', 'Forgot Password?') ?></a>
                            </div>
                            <input value="<?= old_value('password') ?>" name="password"
                                class="form-control form-control-custom" id="passwordinput"
                                placeholder="<?= __('password_placeholder', '••••••••') ?>" type="password" />
                            <div class="text-danger"> <?= $user->getError('password') ?></div>
                            <div class="invalid-feedback">
                                <?= __('enter_correct_password', 'Please enter a correct password') ?>
                            </div>
                        </div>
                        <div class="d-grid gap-3 pt-2">
                            <button
                                class="btn btn-primary btn-primary-custom d-flex align-items-center justify-content-center gap-2"
                                type="submit">
                                <?= __('sign_in', 'Sign In') ?>
                                <span class="material-symbols-outlined fs-5">arrow_forward</span>
                            </button>
                            <button onclick="location.href='<?= ROOT ?>/reportcase'" class="btn btn-secondary-custom"
                                type="button">
                                <?= __('continue_as_anonymous', 'Continue as Anonymous') ?>
                            </button>
                        </div>
                    </form>
                    <div class="mt-5 pt-4 border-top text-center">
                        <p class="small text-muted mb-4">
                            <?= __('dont_have_account', 'Don\'t have an account?') ?> <a
                                class="text-primary fw-bold text-decoration-none"
                                href="<?= ROOT ?>/Signup"><?= __('sign_up', 'Sign Up') ?></a>
                        </p>
                        <div class="secure-badge">
                            <span class="material-symbols-outlined text-success"
                                style="font-variation-settings: 'FILL' 1; font-size: 14px;">verified_user</span>
                            <?= __('login_secure_private', 'Your login is secure and private') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="emergency-notice px-2">
            <div class="emergency-icon">
                <span class="material-symbols-outlined"
                    style="font-variation-settings: 'FILL' 1;">shield_with_heart</span>
            </div>
            <div>
                <p class="small fw-bold mb-1 text-dark"><?= __('need_immediate_help', 'Need immediate help?') ?></p>
                <p class="text-muted" style="font-size: 11px; line-height: 1.5;">
                    <?= __('immediate_danger_notice', 'If you are in immediate danger, please use the Emergency Exit button or contact local authorities.') ?>
                </p>
            </div>
        </div>
    </div>
</main>

<?php
/**
 *footer inclusion.
 */
renderpublicFooter();
?>