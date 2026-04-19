<?php
// reader caseworker header
rendercaseworkerHeader();
?>
<!-- Navbar -->
<div class="flex-grow-1">
    <section class="login-section">
        <div class="sanctuary-box">
            <header class="text-center mb-5">
                <h2 class="fw-bold fs-3 mb-2">Caseworker Portal Access</h2>
                <p class="text-muted small">Please authenticate to continue to your dashboard</p>
            </header>
            <form method="post">
                <div class="mb-4 position-relative">
                    <label class="text-uppercase small fw-bold tracking-widest text-muted mb-2 d-block">
                        Email or Username</label>
                    <div class="position-relative">

                        <input value="<?= old_value("login") ?>" name="login"
                            class="form-control form-control-underlined" placeholder="Enter your credentials"
                            type="text" />
                        <div class="text-danger" id="loginError">
                            <?= $organizationsignin->getError('org_email') ?: $caseworkerindividualsignin->getError('email') ?>
                        </div>
                        <div class="invalid-feedback">Please enter a valid email address</div>
                    </div>
                </div>
                <div class="mb-4 position-relative">
                    <label class="text-uppercase small fw-bold tracking-widest text-muted mb-2 d-block">Password</label>
                    <div class="position-relative">

                        <input value="<?= old_value("password") ?>" name="password"
                            class="form-control form-control-underlined" placeholder="••••••••" type="password" />
                        <button
                            class="btn btn-link position-absolute end-0 bottom-0 p-0 mb-2 text-muted text-decoration-none"
                            type="button">
                            <div class="text-danger" id="passwordError">
                                <?= $organizationsignin->getError('password') ?: $caseworkerindividualsignin->getError('password') ?>
                            </div>
                            <div class="invalid-feedback">Please enter a valid password</div>
                        </button>
                    </div>
                </div>
                <button
                    class="btn btn-primary-sanctuary w-100 text-white mt-3 d-flex align-items-center justify-content-center gap-2"
                    type="submit">
                    <span class="material-symbols-outlined">lock_open</span>
                    Secure Sign In
                </button>
            </form>
            <div class="mt-4 text-center">
                <a class="text-decoration-none small fw-bold" href="#" style="color: var(--primary);">Forgot
                    Password?</a>
                <div class="d-flex align-items-center justify-content-center my-3 opacity-25">
                    <hr class="w-25 mx-2" />
                    <span class="small">or</span>
                    <hr class="w-25 mx-2" />
                </div>
                <a class="text-decoration-none fw-bold" href="<?= ROOTCASEWORKERS ?>/caseworkerhome"
                    style="color: var(--secondary);">Request Access</a>
            </div>
            <div class="policy-box mt-5">
                "Authorized Personnel Only. Your session is encrypted and monitored for security. Accessing this
                system without authorization is strictly prohibited."
            </div>
            <div class="mt-4 text-center text-muted small opacity-50">
                Protected by Digital Sanctuary Security Protocol v4.2.0
            </div>
        </div>
    </section>
</div>

<?php

rendercaseworkerFooter();
?>