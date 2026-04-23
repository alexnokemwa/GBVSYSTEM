<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Guardian Network Registration | Admin Sanctuary</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <!-- Material Symbols -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <style>
        :root {
            --bs-primary: #005dac;
            --bs-primary-rgb: 0, 93, 172;
            --bs-secondary: #006e1c;
            --bs-secondary-rgb: 0, 110, 28;
            --sidebar-bg: #004583;
            --surface-bg: #f8f9fa;
            --surface-container: #edeeef;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--surface-bg);
            color: #191c1d;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .glass-header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .sidebar-gradient {
            background: linear-gradient(180deg, #004583 0%, #005dac 100%);
            color: white;
        }

        .main-card {
            border: none;
            box-shadow: 0 12px 32px -4px rgba(0, 93, 172, 0.1);
            overflow: hidden;
            border-radius: 1rem;
            /* rounded-3 equivalent for large feel */
        }

        .form-control,
        .form-select {
            background-color: #f3f4f5;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #f3f4f5;
            border-bottom-color: var(--bs-primary);
            box-shadow: none;
        }

        .input-group-text {
            background-color: #f3f4f5;
            border: none;
            color: #727783;
        }

        .role-card {
            cursor: pointer;
            transition: transform 0.2s, background-color 0.2s;
            border: 1px solid rgba(0, 0, 0, 0.05);
            background-color: #f3f4f5;
            text-align: center;
            height: 100%;
        }

        .role-card:hover {
            transform: translateY(-2px);
        }

        .role-check:checked+.role-card {
            background-color: #d4e3ff;
            border-color: var(--bs-primary);
        }

        .btn-primary {
            background-color: var(--bs-primary);
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
        }

        .btn-secondary-custom {
            background-color: var(--bs-secondary);
            color: white;
            border: none;
            padding: 1rem;
            font-weight: 700;
            border-radius: 0.75rem;
            width: 100%;
            transition: transform 0.2s;
        }

        .btn-secondary-custom:hover {
            background-color: #005a17;
            transform: scale(1.01);
            color: white;
        }

        .label-caps {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05rem;
            color: #414751;
            margin-bottom: 0.5rem;
            display: block;
        }

        footer {
            border-top: 1px solid #dee2e6;
            background-color: #f8f9fa;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="navbar navbar-expand-md glass-header sticky-top py-3">
        <div class="container-fluid px-lg-5">
            <a class="navbar-brand fw-bold text-primary fs-4" href="#">Admin Sanctuary</a>
            <button class="navbar-toggler" data-bs-target="#navbarNav" data-bs-toggle="collapse" type="button">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-lg-4">
                    <li class="nav-item"><a class="nav-link text-secondary-emphasis fw-medium" href="#">Sign In</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary-emphasis fw-medium" href="#">Support</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary-emphasis fw-medium"
                            href="#">Documentation</a></li>
                    <li class="nav-item ms-lg-2">
                        <button class="btn btn-primary rounded-pill px-4">Contact Sales</button>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    <main class="container py-5 my-lg-4">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
                <div class="card main-card">
                    <div class="row g-0">
                        <!-- Left Sidebar -->
                        <div
                            class="col-md-4 sidebar-gradient p-4 p-lg-5 d-flex flex-column justify-content-between position-relative overflow-hidden">
                            <div class="position-relative z-1">
                                <div class="mb-5">
                                    <span class="material-symbols-outlined display-3 text-info"
                                        style="font-variation-settings: 'FILL' 1;">shield_with_heart</span>
                                </div>
                                <h1 class="h2 fw-bold mb-4">Guardian Network Registration</h1>
                                <p class="opacity-75 lh-lg">
                                    Join the elite administrative tier governing the Sanctuary's core infrastructure.
                                    Access regional oversight tools, audit logs, and secure protocol management.
                                </p>
                            </div>
                            <div class="position-relative z-1 pt-4 mt-5 border-top border-white border-opacity-10">
                                <div class="d-flex align-items-center gap-2 small">
                                    <span class="material-symbols-outlined opacity-50">verified_user</span>
                                    <span class="opacity-75">Secured with 256-bit encryption</span>
                                </div>
                            </div>
                            <!-- Decorative background circle -->
                            <div class="position-absolute bottom-0 end-0 translate-middle-x mb-n5 me-n5 bg-white opacity-10 rounded-circle"
                                style="width: 200px; height: 200px; filter: blur(40px);"></div>
                        </div>
                        <!-- Registration Form -->
                        <div class="col-md-8 bg-white p-4 p-lg-5">
                            <div class="mb-5">
                                <h2 class="fw-bold h3">Create Professional Account</h2>
                                <p class="text-secondary">Initialize your administrative credentials for identity
                                    verification.</p>
                            </div>
                            <form>
                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label class="label-caps">Full Name</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><span
                                                    class="material-symbols-outlined">person</span></span>
                                            <input class="form-control" placeholder="Alex Sterling" type="text" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="label-caps">Official Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><span
                                                    class="material-symbols-outlined">mail</span></span>
                                            <input class="form-control" placeholder="a.sterling@sanctuary.org"
                                                type="email" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="label-caps">Staff ID</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><span
                                                    class="material-symbols-outlined">badge</span></span>
                                            <input class="form-control" placeholder="STAFF-9920-X" type="text" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="label-caps">Department</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><span
                                                    class="material-symbols-outlined">account_tree</span></span>
                                            <select class="form-select">
                                                <option selected="">Infrastructure Operations</option>
                                                <option>Security Governance</option>
                                                <option>Regional Logistics</option>
                                                <option>Data Integrity</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="label-caps mb-3">Administrative Role Tier</label>
                                    <div class="row g-3">
                                        <div class="col-sm-4">
                                            <input autocomplete="off" checked="" class="btn-check role-check"
                                                id="role-admin" name="role" type="radio" />
                                            <label class="card role-card p-3 h-100 rounded-3" for="role-admin">
                                                <span
                                                    class="material-symbols-outlined text-primary mb-2">admin_panel_settings</span>
                                                <span class="d-block fw-bold small">Super Admin</span>
                                                <span class="text-muted d-block mt-1" style="font-size: 0.65rem;">Full
                                                    system control and root access</span>
                                            </label>
                                        </div>
                                        <div class="col-sm-4">
                                            <input autocomplete="off" class="btn-check role-check" id="role-coord"
                                                name="role" type="radio" />
                                            <label class="card role-card p-3 h-100 rounded-3" for="role-coord">
                                                <span class="material-symbols-outlined text-primary mb-2">lan</span>
                                                <span class="d-block fw-bold small">Regional Coordinator</span>
                                                <span class="text-muted d-block mt-1" style="font-size: 0.65rem;">Local
                                                    node oversight and reporting</span>
                                            </label>
                                        </div>
                                        <div class="col-sm-4">
                                            <input autocomplete="off" class="btn-check role-check" id="role-audit"
                                                name="role" type="radio" />
                                            <label class="card role-card p-3 h-100 rounded-3" for="role-audit">
                                                <span
                                                    class="material-symbols-outlined text-primary mb-2">assignment_turned_in</span>
                                                <span class="d-block fw-bold small">Auditor</span>
                                                <span class="text-muted d-block mt-1"
                                                    style="font-size: 0.65rem;">View-only logs and compliance
                                                    check</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label class="label-caps">Access Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><span
                                                    class="material-symbols-outlined">lock</span></span>
                                            <input class="form-control" placeholder="••••••••••••" type="password" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="label-caps">Confirm Protocol</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><span
                                                    class="material-symbols-outlined">sync_lock</span></span>
                                            <input class="form-control" placeholder="••••••••••••" type="password" />
                                        </div>
                                    </div>
                                </div>
                                <div class="p-4 rounded-3 border bg-light mb-4">
                                    <div class="form-check d-flex align-items-start gap-3">
                                        <input class="form-check-input mt-1 shadow-none" id="protocol-check"
                                            type="checkbox" />
                                        <label class="form-check-label" for="protocol-check">
                                            <span class="d-block fw-bold small text-dark mb-1">Compliance &amp; Security
                                                Acknowledgment</span>
                                            <p class="mb-0 text-muted" style="font-size: 0.75rem;">
                                                I hereby confirm that I have read and will adhere to the Mandatory
                                                Security Protocols and Professional Integrity guidelines. I understand
                                                that all administrative actions are logged and subject to periodic
                                                audit.
                                            </p>
                                        </label>
                                    </div>
                                </div>
                                <button
                                    class="btn btn-secondary-custom d-flex align-items-center justify-content-center gap-2"
                                    type="submit">
                                    Submit Request
                                    <span class="material-symbols-outlined">arrow_forward</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Footer -->
    <footer class="py-4 mt-auto">
        <div class="container-fluid px-lg-5">
            <div class="row align-items-center g-3">
                <div class="col-md-3 text-center text-md-start">
                    <span class="fw-bold text-secondary-emphasis">Admin Sanctuary</span>
                </div>
                <div class="col-md-6 text-center">
                    <div class="d-flex flex-wrap justify-content-center gap-4">
                        <a class="text-decoration-none text-muted small fw-medium" href="#">Privacy Policy</a>
                        <a class="text-decoration-none text-muted small fw-medium" href="#">Terms of Service</a>
                        <a class="text-decoration-none text-muted small fw-medium" href="#">Security Architecture</a>
                        <a class="text-decoration-none text-muted small fw-medium" href="#">Compliance</a>
                    </div>
                </div>
                <div class="col-md-3 text-center text-md-end text-muted small">
                    © 2024 Admin Sanctuary.
                </div>
            </div>
        </div>
    </footer>
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>