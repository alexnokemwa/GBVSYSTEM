<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>
<!-- Header -->
<header class="navbar navbar-expand-md sticky-top">
    <div class="container-xl py-2">
        <a class="navbar-brand fw-bold text-primary" href="#" style="font-size: 1.25rem;">GBV Support Kenya</a>
        <button class="navbar-toggler border-0" data-bs-target="#navbarNav" data-bs-toggle="collapse" type="button">
            <span class="material-symbols-outlined text-primary">menu</span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center gap-md-4">
                <?php
                /**
                 * nav  inclusion.
                 */
                renderpublicNav();
                ?>
            </ul>
        </div>
    </div>
</header>
<!-- Main Content -->
<main class="flex-grow-1 d-flex align-items-center justify-content-center py-5 px-3">
    <div class="signup-card">
        <div class="row g-0">
            <!-- Left Side: Visual -->
            <div class="col-lg-5 d-none d-lg-block visual-anchor">
                <img alt="Safe Haven"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2uSb1MLGh4APiM7djdI_rFbRGBhe2ZWNGwO6rc2BaU-zCLQssz6ftsBB_Hhige65uYcPR0SzZok2ueWG7ioP5Dtx7mSceB9ysKw1rp0PVS-uTDTq2-1QMYBBOyJB3EsAfM56GljPl-PzS2jBUmwdJCRcRbH0DoznWj-cFZxMQzkKGTRJmZV4C0hEN81_TFsGhfPisw797EPm-t6yDx7v_QNwO4HxEhkE0L9Cdow0qHmY5TvtpZE8eQujIdklX52GHzdA3iuEei1NG" />
                <div class="visual-content">
                    <h2 class="display-6 fw-bolder mb-3">A Safe Space for Your Voice</h2>
                    <p class="lead opacity-75 mb-4" style="color: var(--primary-fixed);">Your information is protected
                        by industry-standard encryption. We are here to support you every step of the way.</p>
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined" style="color: #78dc77;">verified_user</span>
                        <span class="text-uppercase tracking-widest small fw-bold"
                            style="letter-spacing: 0.1em; color: var(--primary-fixed);">Secure &amp; Confidential</span>
                    </div>
                </div>
            </div>
            <!-- Right Side: Form -->
            <div class="col-lg-7 form-container">
                <div class="mb-5">
                    <h1 class="display-5 fw-black text-on-surface mb-2" style="letter-spacing: -0.02em;">Create Account
                    </h1>
                    <p class="text-muted">Join our secure network to access support and track your reports safely.</p>
                </div>
                <!-- Signup Form -->
                <form method="post">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <label class="form-label-custom">Full Name</label>
                            <input value="<?= old_value('name') ?>" name="name" class="form-control form-control-custom"
                                id="fullnameinput" placeholder="your name" type="text" />
                            <div class="text-danger"> <?= $user->getError('name') ?></div>
                            <div class="invalid-feedback">Please enter full names</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-custom">Phone Number</label>
                            <input value="<?= old_value('phone_number') ?>" name="phone_number"
                                class="form-control form-control-custom" id="phonenumberinput"
                                placeholder="07XX XXX XXX" type="tel" />
                            <div class="text-danger"> <?= $user->getError('phone_number') ?></div>
                            <div class="invalid-feedback">Please enter a valid phone number</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-custom">ID Number</label>
                            <input value="<?= old_value('idno') ?>" name="idno" class="form-control form-control-custom"
                                id="idnoinput" placeholder="12345678" type="text" />
                            <div class="text-danger"> <?= $user->getError('idno') ?></div>
                            <div class="invalid-feedback">Please enter a valid ID number</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-custom">email</label>
                            <input value="<?= old_value('email') ?>" name="email"
                                class="form-control form-control-custom" id="emailinput" placeholder="example@email.com"
                                type="email" />
                            <div class="text-danger"> <?= $user->getError('email') ?></div>
                            <div class="invalid-feedback">Please enter a valid email address</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-custom">County</label>
                            <select class="form-select" id="countyinput" name="county" required>
                                <option value="" disabled <?= old_value('county') == '' ? 'selected' : '' ?>>Select County
                                </option>
                                <option value="Nairobi" <?= old_value('county') == 'Nairobi' ? 'selected' : '' ?>>Nairobi
                                </option>
                                <option value="Mombasa" <?= old_value('county') == 'Mombasa' ? 'selected' : '' ?>>Mombasa
                                </option>
                                <option value="Kisumu" <?= old_value('county') == 'Kisumu' ? 'selected' : '' ?>>Kisumu
                                </option>
                            </select>
                            <div class="text-danger" id="countyError">
                                <?= $user->getError('county') ?>
                            </div>
                            <div class="invalid-feedback">Please select a county</div>
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label-custom">Ward</label>
                            <select name="ward" class="form-select form-control-custom" id="wardinput">
                                <option disabled <?= old_value('ward') == '' ? 'selected' : '' ?>>Select Ward</option>
                                <option value="Nairobi" <?= old_value('ward') == 'Nairobi' ? 'selected' : '' ?>>Nairobi
                                </option>
                                <option value="Mombasa" <?= old_value('ward') == 'Mombasa' ? 'selected' : '' ?>>Mombasa
                                </option>
                                <option value="Kisumu" <?= old_value('ward') == 'Kisumu' ? 'selected' : '' ?>>Kisumu
                                </option>
                            </select>
                            <div class="text-danger" id="wardError">
                                <?= $user->getError('ward') ?>
                            </div>
                            <div class="invalid-feedback">Please select a ward</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-custom">Village</label>
                            <input value="<?= old_value('village') ?>" name="village"
                                class="form-control form-control-custom" id="villageinput" placeholder="Your Village"
                                type="text" />
                            <div class="text-danger"> <?= $user->getError('village') ?></div>
                            <div class="invalid-feedback">Please enter a valid village</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-custom">Password</label>
                            <input value="<?= old_value('password') ?>" name="password"
                                class="form-control form-control-custom" id="passwordinput" placeholder="••••••••"
                                type="password" />
                            <div class="text-danger"> <?= $user->getError('password') ?></div>
                            <div class="invalid-feedback">Please enter a password with at least 8 characters</div>
                        </div>
                        <div class="col-sm-12 text-center">
                            <label class="form-label-custom">Confirm Password</label>
                            <input value="<?= old_value('confirm_password') ?>" name="confirm_password"
                                class="form-control form-control-custom" id="confirmpasswordinput"
                                placeholder="••••••••" type="password" />
                            <div class="text-danger">
                                <?= $user->getError('confirm_password') ?>
                            </div>
                            <div class="invalid-feedback">Passwords do not match</div>
                        </div>
                    </div>
                    <div class="form-check mt-4 mb-4">

                        <input <?= old_checked('terms', 1) ?> class="form-check-input" type="checkbox" id="privacyCheck"
                            name="terms" value="1" />
                        <label class="form-check-label small text-muted ms-2" for="privacyCheck">
                            I agree to the <a class="text-primary text-decoration-none fw-medium"
                                href="<?= ROOT ?>/privacypolicy">Privacy
                                Policy</a>. I understand my data is stored securely and handled with strict
                            confidentiality.
                        </label>
                        <div class="text-danger">
                            <?= $user->getError('terms') ?>
                        </div>
                        <div class="invalid-feedback">You must agree to the Privacy Policy</div>
                    </div>
                    <button class="btn btn-submit mb-4" type="submit">Create Account</button>
                    <div class="text-center">
                        <a class="text-primary fw-semibold small text-decoration-none d-block mb-3"
                            href="<?= ROOT ?>/login">Already
                            have an account? Sign In</a>
                        <div class="confidential-badge">
                            <span class="material-symbols-outlined"
                                style="font-size: 16px; font-variation-settings: 'FILL' 1;">lock</span>
                            Your information is protected and confidential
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