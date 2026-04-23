<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <style>
        :root {
            --bs-primary: #005dac;
            --bs-primary-rgb: 0, 93, 172;
            --sanctuary-bg: #f8f9fa;
            --sanctuary-text: #191c1d;
            --sanctuary-muted: #414751;
            --sanctuary-radius: 8px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--sanctuary-bg);
            background-image: radial-gradient(at 0% 0%, hsla(210, 100%, 98%, 1) 0, transparent 50%),
                radial-gradient(at 50% 0%, hsla(210, 80%, 95%, 1) 0, transparent 50%),
                radial-gradient(at 100% 0%, hsla(210, 100%, 98%, 1) 0, transparent 50%);
            color: var(--sanctuary-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .sanctuary-gradient {
            background: linear-gradient(135deg, #004583 0%, #005dac 100%);
        }

        .btn-primary {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
            padding: 0.8rem 1.5rem;
            font-weight: 700;
            border-radius: var(--sanctuary-radius);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            background-color: #004786;
            box-shadow: 0 8px 20px rgba(0, 93, 172, 0.2);
        }

        .card {
            border: none;
            border-radius: var(--sanctuary-radius);
            box-shadow: 0 24px 48px -12px rgba(0, 93, 172, 0.12);
        }

        .feature-card {
            background: #ffffff;
            padding: 1.5rem;
            border-radius: var(--sanctuary-radius);
            box-shadow: 0 12px 32px -4px rgba(0, 93, 172, 0.08);
            transition: transform 0.3s ease;
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1.25rem;
        }

        .feature-card:hover {
            transform: scale(1.02);
        }

        .feature-icon-wrapper {
            background-color: rgba(150, 245, 146, 0.2);
            width: 48px;
            height: 48px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .feature-icon-wrapper .material-symbols-outlined {
            color: #006e1c;
        }

        .badge-secure {
            background-color: #d4e3ff;
            color: #001c3a;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-size: 0.7rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .portal-title {
            font-weight: 800;
            color: var(--bs-primary);
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }

        .form-control {
            background-color: #e7e8e9;
            border: none;
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            border-radius: var(--sanctuary-radius);
        }

        .form-control:focus {
            background-color: #e7e8e9;
            box-shadow: 0 0 0 2px var(--bs-primary);
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom .material-symbols-outlined {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            color: #727783;
            font-size: 1.2rem;
        }

        .security-note {
            background-color: #edeeef;
            padding: 1rem;
            border-radius: var(--sanctuary-radius);
            font-size: 0.7rem;
            font-style: italic;
            color: var(--sanctuary-muted);
            display: flex;
            gap: 0.75rem;
        }

        .footer {
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding: 3rem 0;
            margin-top: auto;
        }

        .footer a {
            text-decoration: none;
            color: #94a3b8;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            transition: color 0.2s;
        }

        .footer a:hover {
            color: var(--bs-primary);
        }

        .footer-copyright {
            font-size: 0.65rem;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .fill-1 {
            font-variation-settings: 'FILL' 1;
        }
    </style>
</head>

<body>
    <main class="container flex-grow-1 d-flex align-items-center py-5">
        <div class="row w-100 align-items-center g-5">
            <!-- Left Side: Guardian Portal Info -->
            <div class="col-lg-5">
                <div class="badge-secure">
                    <span class="material-symbols-outlined fill-1" style="font-size: 14px;">verified_user</span>
                    Secure Gateway
                </div>
                <h1 class="display-3 portal-title">Guardian Portal</h1>
                <p class="lead text-muted mb-5" style="max-width: 450px;">
                    Centralized command for Sanctuary Core administrators. Access high-integrity security protocols and
                    environment management.
                </p>
                <!-- Feature Card 1 -->
                <div class="feature-card">
                    <div class="feature-icon-wrapper">
                        <span class="material-symbols-outlined">encrypted</span>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Advanced Encryption</h5>
                        <p class="small text-muted mb-0">End-to-end AES-256 bit protective tunneling for every admin
                            session.</p>
                    </div>
                </div>
                <!-- Feature Card 2 -->
                <div class="feature-card">
                    <div class="feature-icon-wrapper">
                        <span class="material-symbols-outlined">policy</span>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Audit Transparency</h5>
                        <p class="small text-muted mb-0">Immutable logging of all administrative actions for compliance
                            monitoring.</p>
                    </div>
                </div>
            </div>
            <!-- Right Side: Login Card -->
            <div class="col-lg-7 d-flex justify-content-center justify-content-lg-end">
                <div class="card w-100" style="max-width: 440px; overflow: hidden;">
                    <div class="sanctuary-gradient p-5 text-white position-relative">
                        <div class="position-relative z-1">
                            <h2 class="h4 fw-bold mb-1">Admin Access</h2>
                            <p class="small text-white-50 mb-0">Sanctuary Box Authentication Required</p>
                        </div>
                        <div class="position-absolute top-0 end-0 translate-middle-y mt-n5 me-n5 bg-white opacity-10 rounded-circle"
                            style="width: 150px; height: 150px; filter: blur(40px);"></div>
                    </div>
                    <div class="card-body p-5">
                        <form>
                            <div class="mb-4">
                                <label class="small fw-bold text-uppercase ls-wide text-muted mb-2 d-block"
                                    style="letter-spacing: 0.1em; font-size: 0.7rem;">Admin Email / ID</label>
                                <div class="input-group-custom">
                                    <span class="material-symbols-outlined">badge</span>
                                    <input class="form-control" placeholder="admin.username" type="text" />
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="small fw-bold text-uppercase ls-wide text-muted mb-2 d-block"
                                    style="letter-spacing: 0.1em; font-size: 0.7rem;">Secure Password</label>
                                <div class="input-group-custom">
                                    <span class="material-symbols-outlined">lock</span>
                                    <input class="form-control" placeholder="••••••••••••" type="password" />
                                </div>
                            </div>
                            <button
                                class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2 mb-4"
                                type="button">
                                Sign In
                                <span class="material-symbols-outlined" style="font-size: 20px;">login</span>
                            </button>
                            <div class="d-flex justify-content-between align-items-center mb-5">
                                <div class="form-check">
                                    <input class="form-check-input" id="rememberMe" type="checkbox" />
                                    <label class="form-check-label small text-muted" for="rememberMe">
                                        Remember device
                                    </label>
                                </div>
                                <a class="small fw-bold text-primary text-decoration-none" href="#">Forgot Password?</a>
                            </div>
                            <hr class="opacity-10 mb-4" />
                            <div class="security-note">
                                <span class="material-symbols-outlined text-success"
                                    style="font-size: 1.25rem;">security</span>
                                <p class="mb-0">
                                    Notice: This is a restricted environment. Unauthorized access attempts are logged
                                    and reported to Sanctuary Core security monitoring. By signing in, you agree to the
                                    Managed Secure Environment policy.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer class="footer bg-white">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
            <div class="footer-copyright">
                © 2024 Sanctuary Core. Managed Secure Environment.
            </div>
            <div class="d-flex flex-wrap justify-content-center gap-4">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Compliance</a>
                <a href="#">Legal Disclosure</a>
            </div>
        </div>
    </footer>
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>