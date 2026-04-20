<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>

<body>
    <?php
    /**
     * nav  inclusion.
     */
    renderpublicNav();
    ?>
    <!-- Main Content -->
    <main class="container py-5" style="max-width: 960px;">
        <!-- Header -->
        <header class="text-center mb-5">
            <h1 class="display-5 fw-bolder mb-3"><?= __('track_your_case', 'Track Your Case') ?></h1>
            <p class="text-muted fs-5 mx-auto" style="max-width: 600px;">
                <?= __('enter_case_number_desc', 'Enter your secure case number below to view the current status and historical updates of your report.') ?>
            </p>
            <div class="mt-5">
                <form method="POST" action="">
                    <div class="search-bar-container">
                        <div class="ps-3 d-flex align-items-center text-muted">
                            <span class="material-symbols-outlined">search</span>
                        </div>
                        <input class="form-control shadow-none border-0" name="case_number"
                            value="<?= isset($_POST['case_number']) ? htmlspecialchars($_POST['case_number']) : '' ?>"
                            placeholder="<?= __('enter_case_number_placeholder', 'Enter your Case Number (e.g. GBV-2026-00123)') ?>"
                            type="text" required />
                        <button type="submit" class="track-btn border-0">
                            <?= __('track', 'Track') ?> <span
                                class="material-symbols-outlined fs-6 ms-1">arrow_forward</span>
                        </button>
                    </div>
                </form>
            </div>
        </header>

        <?php if (isset($error) && !empty($error)): ?>
            <div class="alert alert-danger text-center fw-bold fs-5 mb-5 shadow-sm border-0" role="alert">
                <span class="material-symbols-outlined align-middle me-2">error</span>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php elseif (isset($case) && !empty($case)): ?>
            <!-- Case Dashboard -->
            <div class="row g-4 mb-4">
                <!-- Left Side: Status -->
                <div class="col-lg-8">
                    <div class="card-custom h-100">
                        <div
                            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
                            <div>
                                <div class="text-uppercase fw-bold text-primary small tracking-widest mb-1"
                                    style="letter-spacing: 0.1em;"><?= __('active_investigation', 'Active Investigation') ?>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <h2 class="h4 fw-bold mb-0" id="caseNumberHeading">
                                        <?= htmlspecialchars($case->case_number) ?>
                                    </h2>
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1 no-print-btns"
                                        onclick="window.print()">
                                        <span class="material-symbols-outlined" style="font-size: 18px;">download</span>
                                        <?= __('print_record', 'Print Record') ?>
                                    </button>
                                </div>
                                <style>
                                    /* Print Styles for Case Record */
                                    @media print {
                                        body * {
                                            visibility: hidden;
                                        }

                                        main,
                                        main * {
                                            visibility: visible;
                                        }

                                        main {
                                            position: absolute;
                                            left: 0;
                                            top: 0;
                                            width: 100%;
                                            margin: 0;
                                            padding: 0;
                                        }

                                        .no-print-btns,
                                        header,
                                        .help-card,
                                        .search-bar-container,
                                        footer,
                                        nav {
                                            display: none !important;
                                        }

                                        .card-custom {
                                            box-shadow: none !important;
                                            border: 1px solid #dee2e6 !important;
                                            margin-bottom: 20px !important;
                                        }
                                    }
                                </style>
                            </div>
                            <div class="badge-progress">
                                <span class="dot-pulse"></span>
                                <?= !empty($updates) ? htmlspecialchars(__($updates[0]->status, $updates[0]->status)) : __('processing', 'Processing') ?>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between small fw-bold text-muted mb-2">
                                <span><?= isset($progress_percentage) ? $progress_percentage : 25 ?>%
                                    <?= __('complete', 'Complete') ?></span>
                                <span><?= isset($progress_text) ? htmlspecialchars(__($progress_text, $progress_text)) : __('reviewing_updates', 'Reviewing Updates') ?></span>
                            </div>
                            <div class="progress progress-bar-custom">
                                <div aria-valuemax="100" aria-valuemin="0"
                                    aria-valuenow="<?= isset($progress_percentage) ? $progress_percentage : 25 ?>"
                                    class="progress-bar progress-fill" role="progressbar"
                                    style="width: <?= isset($progress_percentage) ? $progress_percentage : 25 ?>%"></div>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="info-box border-0 bg-light p-3 rounded-3">
                                    <div class="small text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.75rem;">
                                        <?= __('date_reported', 'Date Reported') ?>
                                    </div>
                                    <div class="fw-bold text-dark fs-6"><?= date("M j, Y", strtotime($case->created_at)) ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="info-box border-0 bg-light p-3 rounded-3">
                                    <div class="small text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.75rem;">
                                        <?= __('location', 'Location') ?>
                                    </div>
                                    <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($case->county) ?>,
                                        <?= htmlspecialchars($case->ward) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Side: Help & Security -->
                <div class="col-lg-4">
                    <div class="d-flex flex-column gap-4 h-100">
                        <div class="help-card">
                            <div class="position-relative z-1">
                                <h3 class="h6 fw-bold mb-2"><?= __('need_immediate_help', 'Need Immediate Help?') ?></h3>
                                <p class="small opacity-75 mb-4">
                                    <?= __('helpline_24_7_desc', 'Our national helpline is available 24/7 for emergency support.') ?>
                                </p>
                                <a href="tel:1195" class="btn btn-call"><?= __('call_1195_now', 'Call 1195 Now') ?></a>
                            </div>
                            <span class="material-symbols-outlined bg-icon">support_agent</span>
                        </div>
                        <div class="info-box border border-light-subtle bg-white p-4">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="material-symbols-outlined text-success"
                                    style="font-variation-settings: 'FILL' 1;">verified_user</span>
                                <h4 class="h6 fw-bold mb-0"><?= __('secure_private', 'Secure & Private') ?></h4>
                            </div>
                            <p class="small text-muted mb-0">
                                <?= __('tracking_data_encrypted', 'Your tracking data is encrypted. Only authorized personnel and you can view these updates.') ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Timeline Section -->
            <div class="card-custom mt-2">
                <h3 class="h5 fw-bold mb-5 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">history</span>
                    <?= __('case_updates', 'Case Updates') ?>
                </h3>
                <div class="timeline-container">

                    <?php if (!empty($updates) && is_array($updates)): ?>
                        <?php foreach ($updates as $update): ?>
                            <!-- Timeline Item -->
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <span class="material-symbols-outlined text-white"
                                        style="font-size: 12px; font-weight: 700;">check</span>
                                </div>
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-2">
                                    <div>
                                        <h4 class="h6 fw-bold mb-1"><?= htmlspecialchars(__($update->status, $update->status)) ?>
                                        </h4>
                                        <p class="small text-muted mb-0">
                                            <?= htmlspecialchars(__($update->update_description, $update->update_description)) ?>
                                        </p>
                                    </div>
                                    <div class="time-badge"><?= date("M j, g:i A", strtotime($update->created_at)) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-muted text-center py-4"><?= __('no_updates_yet', 'No updates recorded yet.') ?></div>
                    <?php endif; ?>

                </div>
            </div>

        <?php endif; ?>
    </main>
    <!-- Footer -->
    <?php
    /**
     *footer inclusion.
     */
    renderpublicFooter();
    ?>