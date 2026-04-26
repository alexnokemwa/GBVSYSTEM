<?php
rendercaseworkerHeader();
?>
<?php
renderorganizationNav();
?>
<!-- Main Content Area -->
<main class="main-content">
    <!-- Top Navbar -->
    <header class="top-navbar d-flex align-items-center justify-content-between px-3 px-lg-4">
        <div class="d-flex align-items-center gap-2">
            <button aria-controls="mobileSidebar" class="btn d-lg-none p-0 border-0 me-2"
                data-bs-target="#mobileSidebar" data-bs-toggle="offcanvas" type="button">
                <span class="material-symbols-outlined fs-2">menu</span>
            </button>
            <div>
                <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">
                    <?= esc($org_name ?? __('organization_admin', 'Organization Admin')) ?>
                    <span class="text-muted fw-medium">| <?= __('admin_console', 'Admin Console') ?></span>
                </h2>
                <h2 class="h6 fw-bold mb-0 text-primary d-sm-none">
                    <?= esc($org_name ?? __('org_overview_short', 'Org')) ?>
                </h2>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-4">
            <div class="search-bar d-none d-md-flex align-items-center">
                <span class="material-symbols-outlined text-muted fs-5">search</span>
                <input class="form-control form-control-sm"
                    placeholder="<?= __('search_org_data', 'Search organization data...') ?>" type="text" />
            </div>
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <button class="btn p-0 text-muted border-0"><span
                        class="material-symbols-outlined">notifications</span></button>
                <button class="btn p-0 text-muted border-0 d-none d-sm-block"><span
                        class="material-symbols-outlined">settings</span></button>
                <div class="rounded-circle overflow-hidden bg-light" style="width: 32px; height: 32px;">
                    <img alt="Profile" class="w-100 h-100 object-fit-cover"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCj3T1--qwHklSTMCblRgXEPWSWL7w0Orek9F4qlM6h-J6p5Od4IlibTUSq89RWEYxtU8kIGuDOzazEMSWAl1HFf1_IymcKGq7wG6tNZrgIWhINPG9qIpxNIt0EWgcohcT3qUtZvAIGI9f1IcGDQuWkQI7Z0ldQm1H3E2aPFLNMZQ7aA1n5FCXzvV_5F_KeZuyX9LMUzy9P9R6fJ6tla7LubkDvtmMF1OrxD_6FEQs2ddf2cscH_KGptEoGGdxq99kfP6cNneZKgnKa" />
                </div>
            </div>
        </div>
    </header>

    <div class="container-fluid p-3 p-lg-4">
        <div class="mb-5 pt-2">
            <h2 class="fw-black tracking-tight mb-1"><?= __('org_overview', 'Organization Overview') ?></h2>
            <p class="text-muted mb-0">
                <?= __('org_overview_desc', "System-wide performance monitoring and resource deployment metrics for GBV System's active care network.") ?>
            </p>
        </div>

        <!-- Stat Cards -->
        <div class="row g-4 mb-5">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100 p-4 border-0">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="stat-icon" style="background-color: #d4e3ff; color: #004583;">
                            <span class="material-symbols-outlined">badge</span>
                        </div>
                        <span
                            class="badge badge-sanctuary bg-success-subtle text-success"><?= __('verified', 'Verified') ?></span>
                    </div>
                    <div class="text-muted small fw-medium"><?= __('active_caseworkers', 'Active Caseworkers') ?>
                    </div>
                    <h3 class="fw-bold mt-1 mb-0"><?= $caseworker_count ?? 0 ?></h3>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100 p-4 border-0">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="stat-icon" style="background-color: #7edb7b44; color: #006e1c;">
                            <span class="material-symbols-outlined">assignment_ind</span>
                        </div>
                        <span
                            class="badge badge-sanctuary bg-primary-subtle text-primary"><?= __('stable', 'Stable') ?></span>
                    </div>
                    <div class="text-muted small fw-medium"><?= __('average_caseload', 'Average Caseload') ?></div>
                    <h3 class="fw-bold mt-1 mb-0">
                        <?= ($caseworker_count > 0) ? round($active_cases / $caseworker_count, 1) : 0 ?>
                    </h3>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100 p-4 border-0">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="stat-icon" style="background-color: #ffdad5; color: #900009;">
                            <span class="material-symbols-outlined">folder_shared</span>
                        </div>
                        <span
                            class="badge badge-sanctuary bg-danger-subtle text-danger"><?= __('area_data', 'Area Data') ?></span>
                    </div>
                    <div class="text-muted small fw-medium"><?= __('total_active_cases', 'Total Active Cases') ?>
                    </div>
                    <h3 class="fw-bold mt-1 mb-0"><?= $active_cases ?? 0 ?></h3>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100 p-4 border-0">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="stat-icon bg-light text-muted">
                            <span class="material-symbols-outlined">pending_actions</span>
                        </div>
                        <span
                            class="badge badge-sanctuary bg-light text-muted border"><?= __('referrals', 'Referrals') ?></span>
                    </div>
                    <div class="text-muted small fw-medium"><?= __('community_needs', 'Community Needs') ?></div>
                    <h3 class="fw-bold mt-1 mb-0"><?= count($recent_activity ?? []) ?></h3>
                </div>
            </div>
        </div>

        <!-- Layout Sections -->
        <div class="row g-4">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Workload Table -->
                <div class="card border-0 mb-4 overflow-hidden">
                    <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0"><?= __('caseworker_workload', 'Caseworker Workload') ?></h5>
                        <a class="text-primary text-decoration-none small fw-bold"
                            href="<?= ROOTCASEWORKERS ?>/Teammanagement"><?= __('view_all_staff', 'View All Staff') ?></a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 text-uppercase small text-muted fw-bold"
                                        style="font-size: 10px; letter-spacing: 0.05em;"><?= __('name', 'Name') ?>
                                    </th>
                                    <th class="py-3 text-uppercase small text-muted fw-bold"
                                        style="font-size: 10px; letter-spacing: 0.05em;"><?= __('role', 'Role') ?>
                                    </th>
                                    <th class="py-3 text-uppercase small text-muted fw-bold"
                                        style="font-size: 10px; letter-spacing: 0.05em;">
                                        <?= __('active_cases', 'Active Cases') ?>
                                    </th>
                                    <th class="py-3 text-uppercase small text-muted fw-bold"
                                        style="font-size: 10px; letter-spacing: 0.05em;">
                                        <?= __('status', 'Status') ?>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($caseworkers)): ?>
                                    <?php foreach ($caseworkers as $cw): ?>
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar-circle"
                                                        style="background-color: #d4e3ff; color: #004583;">
                                                        <?= strtoupper(substr($cw->full_name, 0, 2)) ?>
                                                    </div>
                                                    <span class="fw-medium"><?= esc($cw->full_name) ?></span>
                                                </div>
                                            </td>
                                            <td class="text-muted small"><?= esc($cw->professional_role) ?></td>
                                            <td class="fw-bold"><?= __('active', 'Active') ?></td>
                                            <td><span
                                                    class="badge badge-sanctuary bg-success-subtle text-success"><?= __('verified', 'Verified') ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <?= __('no_caseworkers_registered', 'No caseworkers registered yet.') ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Metrics -->
                <div class="card border-0 p-4">
                    <h5 class="fw-bold mb-4"><?= __('case_metrics_category', 'Case Metrics by Category') ?></h5>
                    <?php
                    $total = $active_cases ?: 1;
                    $types = [
                        'physical_incidents' => ['label' => __('physical_incidents', 'Physical Incidents'), 'val' => $metrics['physical'], 'color' => 'var(--sanctuary-primary)'],
                        'emotional_support' => ['label' => __('emotional_support', 'Emotional Support'), 'val' => $metrics['emotional'], 'color' => '#005dac'],
                        'financial_abuse' => ['label' => __('financial_abuse', 'Financial Abuse'), 'val' => $metrics['financial'], 'color' => '#006e1c'],
                        'sexual_assault' => ['label' => __('sexual_assault', 'Sexual Assault'), 'val' => $metrics['sexual'], 'color' => '#ba1a1a']
                    ];
                    foreach ($types as $key => $info):
                        $percent = round(($info['val'] / $total) * 100);
                        ?>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small fw-medium"><?= $info['label'] ?></span>
                                <span class="fw-bold small"><?= $percent ?>%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar"
                                    style="width: <?= $percent ?>%; background-color: <?= $info['color'] ?>;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Broadcast Card -->
                <div class="card hero-gradient-card border-0 p-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="material-symbols-outlined">campaign</span>
                        <h5 class="fw-bold mb-0"><?= __('quick_broadcast', 'Quick Broadcast') ?></h5>
                    </div>
                    <p class="small opacity-75 mb-3">
                        <?= __('quick_broadcast_desc', 'Send a secure update to all active caseworkers currently on duty.') ?>
                    </p>
                    <div id="broadcast-status" class="alert d-none mb-3 py-2 small"></div>
                    <textarea id="broadcast-message"
                        class="form-control bg-white bg-opacity-10 border-white border-opacity-25 text-white placeholder-white p-3 rounded-xl mb-3"
                        placeholder="<?= __('type_secure_msg', 'Type your secure message here...') ?>" rows="4"
                        style="resize: none;"></textarea>
                    <div class="d-flex gap-2 mb-3">
                        <select id="broadcast-priority"
                            class="form-select form-select-sm bg-white bg-opacity-10 border-white border-opacity-25 text-white"
                            style="font-size: 0.8rem;">
                            <option value="normal"><?= __('normal', 'Normal') ?></option>
                            <option value="important"><?= __('important', 'Important') ?></option>
                            <option value="urgent"><?= __('urgent', 'Urgent') ?></option>
                        </select>
                        <button id="broadcast-send-btn"
                            class="btn btn-light flex-grow-1 py-2 fw-bold rounded-xl text-primary-dark"
                            onclick="sendBroadcast()">
                            <?= __('send_secure_msg', 'Send Secure Message') ?>
                        </button>
                    </div>
                    <!-- Recent Broadcasts -->
                    <div id="recent-broadcasts">
                        <?php if (!empty($broadcasts)): ?>
                            <hr class="border-white border-opacity-25 my-3">
                            <h6 class="text-white-50 small fw-bold mb-2"><?= __('recent_broadcasts', 'Recent Broadcasts') ?>
                            </h6>
                            <?php $currentUserId = $user->orgid ?? $user->caseworkerid ?? null; ?>
                            <?php foreach ($broadcasts as $bc): ?>
                                <div class="broadcast-item d-flex align-items-start gap-2 mb-2 p-2 rounded"
                                    style="background: rgba(255,255,255,0.05);" data-broadcast-id="<?= $bc->broadcastid ?>">
                                    <span class="material-symbols-outlined text-white-50" style="font-size: 16px;">
                                        <?= $bc->priority === 'urgent' ? 'emergency' : ($bc->priority === 'important' ? 'priority_high' : 'campaign') ?>
                                    </span>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between">
                                            <strong class="text-white small"><?= esc($bc->sender_name) ?></strong>
                                            <div class="d-flex align-items-center gap-1">
                                                <?php if ($currentUserId && $bc->sender_id == $currentUserId): ?>
                                                    <button type="button"
                                                        class="btn p-0 border-0 text-white-50 delete-broadcast-btn"
                                                        style="font-size: 14px; line-height: 1;"
                                                        onclick="deleteBroadcast(<?= $bc->broadcastid ?>, this)"
                                                        title="Delete broadcast">
                                                        <span class="material-symbols-outlined"
                                                            style="font-size: 14px;">close</span>
                                                    </button>
                                                <?php endif; ?>
                                                <small class="text-white-50"
                                                    style="font-size: 10px;"><?= date('M d, H:i', strtotime($bc->created_at)) ?></small>
                                            </div>
                                        </div>
                                        <p class="text-white-50 small mb-0"><?= esc($bc->message) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card border-0 p-4">
                    <h5 class="fw-bold mb-4"><?= __('recent_activity', 'Recent Activity') ?></h5>
                    <div class="timeline">
                        <?php if (!empty($recent_activity)): ?>
                            <?php foreach ($recent_activity as $activity): ?>
                                <div class="timeline-item">
                                    <div class="timeline-icon text-primary">
                                        <span class="material-symbols-outlined fs-7" style="font-size: 14px;">history</span>
                                    </div>
                                    <div class="fw-bold small">Case <?= esc($activity->case_number) ?>:
                                        <?= esc($activity->status) ?>
                                    </div>
                                    <div class="text-muted small pe-2">
                                        <?= esc(substr($activity->update_description, 0, 60)) ?>...
                                    </div>
                                    <div class="text-muted" style="font-size: 11px;">
                                        <?= date('M d, H:i', strtotime($activity->created_at)) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted small"><?= __('no_recent_activity', 'No recent activity detected.') ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
rendercaseworkerFooter();
?>