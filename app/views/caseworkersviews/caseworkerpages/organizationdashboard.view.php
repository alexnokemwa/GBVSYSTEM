<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>The Sanctuary | Organization Admin Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <style>
        :root {
            --sanctuary-primary: #004583;
            --sanctuary-primary-light: #005dac;
            --sanctuary-bg: #f8f9fa;
            --sanctuary-surface: #ffffff;
            --sanctuary-text: #191c1d;
            --sanctuary-text-muted: #414751;
            --sanctuary-secondary: #006e1c;
            --sanctuary-error: #ba1a1a;
            --sidebar-width: 280px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--sanctuary-bg);
            color: var(--sanctuary-text);
            overflow-x: hidden;
            margin: 0;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: #f0f4f8;
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            z-index: 1000;
            overflow-y: auto;
        }

        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            flex-grow: 1;
            padding-top: 80px;
            width: 100%;
        }

        .top-navbar {
            height: 64px;
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            z-index: 999;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .nav-link {
            border-radius: 12px;
            padding: 0.75rem 1rem;
            color: var(--sanctuary-text-muted);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 4px;
            transition: all 0.2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: #e2e8f0;
            color: var(--sanctuary-primary-light);
        }

        .nav-link.active {
            background-color: #dbeafe;
            color: var(--sanctuary-primary-light);
        }

        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 12px 32px -4px rgba(0, 93, 172, 0.04);
            transition: transform 0.2s;
        }

        .hero-gradient-card {
            background: linear-gradient(135deg, #004583 0%, #005dac 100%);
            color: white;
        }

        .rounded-xl {
            border-radius: 1rem !important;
        }

        .rounded-3xl {
            border-radius: 1.5rem !important;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        .badge-sanctuary {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 4px 8px;
            border-radius: 50px;
        }

        .btn-primary {
            background-color: var(--sanctuary-primary);
            border: none;
        }

        .btn-primary:hover {
            background-color: var(--sanctuary-primary-light);
        }

        .progress {
            height: 10px;
            border-radius: 10px;
            background-color: #edeeef;
        }

        .progress-bar {
            border-radius: 10px;
            background-color: var(--sanctuary-primary);
        }

        .avatar-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 12px;
        }

        .timeline {
            position: relative;
            padding-left: 40px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 5px;
            bottom: 5px;
            width: 2px;
            background: #edeeef;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .timeline-icon {
            position: absolute;
            left: -33px;
            top: 0;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: white;
            border: 2px solid #edeeef;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1;
        }

        .sos-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background-color: var(--sanctuary-error);
            color: white;
            border: none;
            box-shadow: 0 4px 15px rgba(186, 26, 26, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s;
            z-index: 1050;
        }

        .sos-btn:hover {
            transform: scale(1.1);
            color: white;
        }

        footer.footer-section {
            background-color: white;
            border-top: 1px solid #edeeef;
            padding: 2rem 0;
            width: 100%;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .top-navbar {
                left: 0;
            }

            .mobile-nav {
                position: fixed;
                bottom: 0;
                width: 100%;
                background: white;
                box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.05);
                display: flex !important;
                justify-content: space-around;
                padding: 10px 0 25px 0;
                z-index: 1040;
                border-top-left-radius: 24px;
                border-top-right-radius: 24px;
            }

            .main-content {
                padding-bottom: 100px;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar p-3 d-none d-lg-flex flex-column">
        <div class="d-flex align-items-center gap-3 mb-5 px-2">
            <div class="stat-icon bg-primary text-white">
                <span class="material-symbols-outlined">security</span>
            </div>
            <div>
                <h6 class="mb-0 fw-black text-primary">The Sanctuary</h6>
                <small class="text-uppercase fw-bold text-muted" style="font-size: 10px; letter-spacing: 1px;">Admin
                    Console</small>
            </div>
        </div>
        <nav class="nav flex-column mb-auto">
            <a class="nav-link active" href="#">
                <span class="material-symbols-outlined">dashboard</span> Dashboard
            </a>
            <a class="nav-link" href="#">
                <span class="material-symbols-outlined">groups</span> Team Management
            </a>
            <a class="nav-link" href="#">
                <span class="material-symbols-outlined">analytics</span> Case Metrics
            </a>
            <a class="nav-link" href="#">
                <span class="material-symbols-outlined">table_chart</span> Workload
            </a>
            <a class="nav-link" href="#">
                <span class="material-symbols-outlined">campaign</span> Reports
            </a>
        </nav>
        <div class="mt-4 p-3 bg-white rounded-xl">
            <button
                class="btn btn-primary w-100 py-2 fw-bold d-flex align-items-center justify-content-center gap-2 rounded-xl">
                <span class="material-symbols-outlined fs-6">add</span> New Report
            </button>
        </div>
    </aside>
    <div aria-labelledby="mobileSidebarLabel" class="offcanvas offcanvas-start d-lg-none" id="mobileSidebar"
        style="width: 280px; background-color: #f0f4f8;" tabindex="-1">
        <div class="offcanvas-header border-bottom">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary text-white">
                    <span class="material-symbols-outlined">security</span>
                </div>
                <div>
                    <h6 class="mb-0 fw-black text-primary">The Sanctuary</h6>
                    <small class="text-uppercase fw-bold text-muted" style="font-size: 10px; letter-spacing: 1px;">Admin
                        Console</small>
                </div>
            </div>
            <button aria-label="Close" class="btn-close" data-bs-dismiss="offcanvas" type="button"></button>
        </div>
        <div class="offcanvas-body">
            <nav class="nav flex-column">
                <a class="nav-link active" href="#">
                    <span class="material-symbols-outlined">dashboard</span> Dashboard
                </a>
                <a class="nav-link" href="#">
                    <span class="material-symbols-outlined">groups</span> Team Management
                </a>
                <a class="nav-link" href="#">
                    <span class="material-symbols-outlined">analytics</span> Case Metrics
                </a>
                <a class="nav-link" href="#">
                    <span class="material-symbols-outlined">table_chart</span> Workload
                </a>
                <a class="nav-link" href="#">
                    <span class="material-symbols-outlined">campaign</span> Reports
                </a>
            </nav>
            <div class="mt-4">
                <button
                    class="btn btn-primary w-100 py-2 fw-bold d-flex align-items-center justify-content-center gap-2 rounded-xl">
                    <span class="material-symbols-outlined fs-6">add</span> New Report
                </button>
            </div>
        </div>
    </div>
    <!-- Main Wrapper for Layout Control -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar d-flex align-items-center px-4"><button aria-controls="mobileSidebar"
                class="navbar-toggler d-lg-none border-0 p-2 me-2" data-bs-target="#mobileSidebar"
                data-bs-toggle="offcanvas" type="button">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <div class="d-flex align-items-center flex-grow-1">
                <div class="input-group d-none d-md-flex shadow-sm rounded-pill overflow-hidden bg-light border-0 ms-2"
                    style="max-width: 400px;">
                    <span class="input-group-text bg-transparent border-0 pe-0 text-muted">
                        <span class="material-symbols-outlined">search</span>
                    </span>
                    <input class="form-control bg-transparent border-0 py-2 fs-7"
                        placeholder="Search organization data..." type="text" />
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-link text-muted p-2 rounded-circle hover-bg-light">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <button class="btn btn-link text-muted p-2 rounded-circle hover-bg-light">
                    <span class="material-symbols-outlined">settings</span>
                </button>
                <div class="vr mx-2 bg-secondary opacity-25" style="height: 30px;"></div>
                <div class="d-flex align-items-center gap-2">
                    <div class="text-end d-none d-sm-block">
                        <div class="fw-bold lh-1 small">Admin Profile</div>
                        <small class="text-muted" style="font-size: 10px;">Super Admin</small>
                    </div>
                    <img class="rounded-xl border shadow-sm"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfu2A3HapAADNgugyFDGEo8i9uhIy9SL0O1ZrXkeENCG4iV54ECZvuphhhw6h5y5l0qGTKOCWMyl_OP3pZDot4dFNiYijLf8KU3d-fgmX0gFJWq2ieKk00T3pb9RbLxzCvtvUDNl4zw26YlcfFdcT-m5R6tWTZzt7Jbd3DgnpTNkKRSHq_RPavw8QOWcKPB0b7Hh6aGl1Pb_zefK2iJ61RQyE3nNVeeD58iuMWM6VAematHtlkLl3U3DkjGASRDOkmL37glUSX7Zm5"
                        style="width: 38px; height: 38px; object-fit: cover;" />
                </div>
            </div>
        </header>
        <!-- Main Content -->
        <main class="main-content container-fluid px-4 pb-5">
            <div class="mb-5 pt-4">
                <h2 class="fw-black tracking-tight mb-1">Organization Overview</h2>
                <p class="text-muted mb-0">System-wide performance monitoring and resource deployment metrics for The
                    Sanctuary's active care network.</p>
            </div>
            <!-- Stat Cards -->
            <div class="row g-4 mb-5">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card h-100 p-4 border-0">
                        <div class="d-flex justify-content-between mb-3">
                            <div class="stat-icon" style="background-color: #d4e3ff; color: #004583;">
                                <span class="material-symbols-outlined">badge</span>
                            </div>
                            <span class="badge badge-sanctuary bg-success-subtle text-success">+2 New</span>
                        </div>
                        <div class="text-muted small fw-medium">Active Caseworkers</div>
                        <h3 class="fw-bold mt-1 mb-0">24</h3>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card h-100 p-4 border-0">
                        <div class="d-flex justify-content-between mb-3">
                            <div class="stat-icon" style="background-color: #7edb7b44; color: #006e1c;">
                                <span class="material-symbols-outlined">assignment_ind</span>
                            </div>
                            <span class="badge badge-sanctuary bg-primary-subtle text-primary">Stable</span>
                        </div>
                        <div class="text-muted small fw-medium">Average Caseload</div>
                        <h3 class="fw-bold mt-1 mb-0">8.4</h3>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card h-100 p-4 border-0">
                        <div class="d-flex justify-content-between mb-3">
                            <div class="stat-icon" style="background-color: #ffdad5; color: #900009;">
                                <span class="material-symbols-outlined">folder_shared</span>
                            </div>
                            <span class="badge badge-sanctuary bg-danger-subtle text-danger">+12% MoM</span>
                        </div>
                        <div class="text-muted small fw-medium">Active Cases</div>
                        <h3 class="fw-bold mt-1 mb-0">202</h3>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card h-100 p-4 border-0">
                        <div class="d-flex justify-content-between mb-3">
                            <div class="stat-icon bg-light text-muted">
                                <span class="material-symbols-outlined">pending_actions</span>
                            </div>
                            <span class="badge badge-sanctuary bg-light text-muted border">Urgent</span>
                        </div>
                        <div class="text-muted small fw-medium">Pending Referrals</div>
                        <h3 class="fw-bold mt-1 mb-0">12</h3>
                    </div>
                </div>
            </div>
            <!-- Layout Sections -->
            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <!-- Workload Table -->
                    <div class="card border-0 mb-4 overflow-hidden">
                        <div
                            class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">Caseworker Workload</h5>
                            <a class="text-primary text-decoration-none small fw-bold" href="#">View All Staff</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4 py-3 text-uppercase small text-muted fw-bold"
                                            style="font-size: 10px; letter-spacing: 0.05em;">Name</th>
                                        <th class="py-3 text-uppercase small text-muted fw-bold"
                                            style="font-size: 10px; letter-spacing: 0.05em;">Role</th>
                                        <th class="py-3 text-uppercase small text-muted fw-bold"
                                            style="font-size: 10px; letter-spacing: 0.05em;">Active Cases</th>
                                        <th class="py-3 text-uppercase small text-muted fw-bold"
                                            style="font-size: 10px; letter-spacing: 0.05em;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle"
                                                    style="background-color: #d4e3ff; color: #004583;">ER</div>
                                                <span class="fw-medium">Elena Rodriguez</span>
                                            </div>
                                        </td>
                                        <td class="text-muted small">Lead Counselor</td>
                                        <td class="fw-bold">12</td>
                                        <td><span class="badge badge-sanctuary bg-danger-subtle text-danger">Busy</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle"
                                                    style="background-color: #99f894; color: #002204;">MK</div>
                                                <span class="fw-medium">Marcus Kim</span>
                                            </div>
                                        </td>
                                        <td class="text-muted small">Housing Specialist</td>
                                        <td class="fw-bold">6</td>
                                        <td><span
                                                class="badge badge-sanctuary bg-success-subtle text-success">Ready</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle"
                                                    style="background-color: #ffdad5; color: #410002;">ST</div>
                                                <span class="fw-medium">Sarah Thompson</span>
                                            </div>
                                        </td>
                                        <td class="text-muted small">Legal Liaison</td>
                                        <td class="fw-bold">0</td>
                                        <td><span class="badge badge-sanctuary bg-light text-muted">On Leave</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Metrics -->
                    <div class="card border-0 p-4">
                        <h5 class="fw-bold mb-4">Case Metrics by Category</h5>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small fw-medium">Domestic Incidents</span>
                                <span class="fw-bold small">42%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" style="width: 42%;"></div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small fw-medium">Harassment</span>
                                <span class="fw-bold small">28%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar"
                                    style="width: 28%; background-color: #005dac;"></div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small fw-medium">Financial Abuse</span>
                                <span class="fw-bold small">15%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar"
                                    style="width: 15%; background-color: #006e1c;"></div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small fw-medium">Emergency Housing</span>
                                <span class="fw-bold small">15%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar"
                                    style="width: 15%; background-color: #a6c8ff;"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Column -->
                <div class="col-lg-4">
                    <!-- Broadcast Card -->
                    <div class="card hero-gradient-card border-0 p-4 mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="material-symbols-outlined">campaign</span>
                            <h5 class="fw-bold mb-0">Quick Broadcast</h5>
                        </div>
                        <p class="small opacity-75 mb-3">Send a secure update to all active caseworkers currently on
                            duty.</p>
                        <textarea
                            class="form-control bg-white bg-opacity-10 border-white border-opacity-25 text-white placeholder-white p-3 rounded-xl mb-3"
                            placeholder="Type your secure message here..." rows="4" style="resize: none;"></textarea>
                        <button class="btn btn-light w-100 py-2 fw-bold rounded-xl text-primary-dark"
                            style="background-color: #96f592; border-color: #96f592; color: #002204;">
                            Send Secure Message
                        </button>
                    </div>
                    <!-- Recent Activity -->
                    <div class="card border-0 p-4">
                        <h5 class="fw-bold mb-4">Recent Activity</h5>
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-icon text-success">
                                    <span class="material-symbols-outlined fs-7" style="font-size: 14px;">check</span>
                                </div>
                                <div class="fw-bold small">Case #4820 Resolved</div>
                                <div class="text-muted" style="font-size: 11px;">Elena Rodriguez • 12 mins ago</div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-icon text-primary">
                                    <span class="material-symbols-outlined fs-7" style="font-size: 14px;">add</span>
                                </div>
                                <div class="fw-bold small">New Referral: Financial Abuse</div>
                                <div class="text-muted" style="font-size: 11px;">Automated System • 1 hour ago</div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-icon text-danger">
                                    <span class="material-symbols-outlined fs-7"
                                        style="font-size: 14px;">priority_high</span>
                                </div>
                                <div class="fw-bold small">Capacity Alert: Emergency Housing</div>
                                <div class="text-muted" style="font-size: 11px;">System Monitor • 3 hours ago</div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-icon text-muted">
                                    <span class="material-symbols-outlined fs-7" style="font-size: 14px;">person</span>
                                </div>
                                <div class="fw-bold small">New Staff Onboarded</div>
                                <div class="text-muted" style="font-size: 11px;">HR Dept • 5 hours ago</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?php

        rendercaseworkerFooter();
        ?>