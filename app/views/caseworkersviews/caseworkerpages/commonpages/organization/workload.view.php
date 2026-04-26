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
                    <?= esc($org_name ?? __('workload', 'Workload')) ?>
                    <span class="text-muted fw-medium">| <?= __('workload', 'Workload') ?></span>
                </h2>
                <h2 class="h6 fw-bold mb-0 text-primary d-sm-none">
                    <?= esc($org_name ?? __('workload_short', 'Workload')) ?>
                </h2>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-4">
            <div class="search-bar d-none d-md-flex align-items-center">
                <span class="material-symbols-outlined text-muted fs-5">search</span>
                <input class="form-control form-control-sm"
                    placeholder="<?= __('search_workload', 'Search workload...') ?>" type="text" />
            </div>
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <button class="btn p-0 text-muted border-0"><span
                        class="material-symbols-outlined">notifications</span></button>
                <button class="btn p-0 text-muted border-0 d-none d-sm-block"><span
                        class="material-symbols-outlined">help_outline</span></button>
                <div class="rounded-circle overflow-hidden bg-light" style="width: 32px; height: 32px;">
                    <img alt="Profile" class="w-100 h-100 object-fit-cover"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCj3T1--qwHklSTMCblRgXEPWSWL7w0Orek9F4qlM6h-J6p5Od4IlibTUSq89RWEYxtU8kIGuDOzazEMSWAl1HFf1_IymcKGq7wG6tNZrgIWhINPG9qIpxNIt0EWgcohcT3qUtZvAIGI9f1IcGDQuWkQI7Z0ldQm1H3E2aPFLNMZQ7aA1n5FCXzvV_5F_KeZuyX9LMUzy9P9R6fJ6tla7LubkDvtmMF1OrxD_6FEQs2ddf2cscH_KGptEoGGdxq99kfP6cNneZKgnKa" />
                </div>
            </div>
        </div>
    </header>

    <div class="container-fluid p-3 p-lg-4">
        <div class="mx-auto" style="max-width: 1400px;">

            <!-- Header Section -->
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 mb-lg-5">
                <div>
                    <h1 class="display-5 fw-bold text-dark mb-2">
                        <?= __('workload', 'Workload') ?>
                    </h1>
                    <p class="text-muted" style="max-width: 600px;">
                        <?= __('workload_desc', 'Monitor caseworker caseloads, track capacity utilization, and ensure balanced distribution of cases across your team.') ?>
                    </p>
                </div>
                <div class="d-flex gap-2 mt-3 mt-sm-0">
                    <button class="btn btn-outline-secondary rounded-pill d-flex align-items-center gap-2 px-4 py-2"
                        onclick="sortWorkload('active')">
                        <span class="material-symbols-outlined fs-6">sort</span>
                        <?= __('sort_by_caseload', 'Sort by Caseload') ?>
                    </button>
                </div>
            </div>

            <!-- Workload Stats -->
            <div class="row g-4 mb-5">
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-primary">group</span>
                            </div>
                            <span
                                class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 small fw-bold"><?= __('total', 'Total') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('total_caseworkers', 'Total Caseworkers') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= $total_caseworkers ?? 0 ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-success bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-success">assignment</span>
                            </div>
                            <span
                                class="badge bg-success-subtle text-success rounded-pill px-2 py-1 small fw-bold"><?= __('active', 'Active') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('total_active_cases', 'Total Active Cases') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= $total_active ?? 0 ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-warning bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-warning">trending_up</span>
                            </div>
                            <span
                                class="badge bg-warning-subtle text-warning rounded-pill px-2 py-1 small fw-bold"><?= __('avg', 'Avg') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('avg_cases_per_worker', 'Avg Cases/Worker') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= $avg_caseload ?? 0 ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-danger bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-danger">warning</span>
                            </div>
                            <span
                                class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1 small fw-bold"><?= __('overloaded', 'Overloaded') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('overloaded_workers', 'Overloaded Workers') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= $overloaded_count ?? 0 ?></h2>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 1rem;">
                <div class="card-body p-4">
                    <form method="GET" action="" class="row g-3 align-items-end" id="workloadFilterForm">
                        <!-- Date Range -->
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">
                                <span class="material-symbols-outlined fs-6 align-middle me-1">calendar_today</span>
                                <?= __('date_from', 'Date From') ?>
                            </label>
                            <input type="date" class="form-control form-control-sm" name="date_from" id="dateFrom"
                                value="<?= esc($date_from ?? '') ?>" />
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">
                                <span class="material-symbols-outlined fs-6 align-middle me-1">calendar_month</span>
                                <?= __('date_to', 'Date To') ?>
                            </label>
                            <input type="date" class="form-control form-control-sm" name="date_to" id="dateTo"
                                value="<?= esc($date_to ?? '') ?>" />
                        </div>

                        <!-- Caseworker Filter -->
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">
                                <span class="material-symbols-outlined fs-6 align-middle me-1">person</span>
                                <?= __('caseworker', 'Caseworker') ?>
                            </label>
                            <select class="form-select form-select-sm" name="caseworker" id="filterCaseworker">
                                <option value=""><?= __('all_caseworkers', 'All Caseworkers') ?></option>
                                <?php if (!empty($caseworkers)): ?>
                                    <?php foreach ($caseworkers as $cw): ?>
                                        <option value="<?= $cw->caseworkerid ?>" <?= ($filter_caseworker ?? '') == $cw->caseworkerid ? 'selected' : '' ?>>
                                            <?= esc($cw->full_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        <div class="col-12 col-md-3 d-flex gap-2">
                            <button type="submit"
                                class="btn btn-primary btn-sm rounded-pill flex-fill d-flex align-items-center justify-content-center gap-1">
                                <span class="material-symbols-outlined fs-6">search</span>
                                <?= __('filter', 'Filter') ?>
                            </button>
                            <a href="<?= ROOTCASEWORKERS ?>/Workload"
                                class="btn btn-outline-secondary btn-sm rounded-pill flex-fill d-flex align-items-center justify-content-center gap-1">
                                <span class="material-symbols-outlined fs-6">clear</span>
                                <?= __('clear', 'Clear') ?>
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Workload Distribution Table -->
            <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                <div
                    class="card-header bg-white border-0 pt-4 pb-3 px-4 d-flex flex-wrap justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><?= __('caseworker_workload', 'Caseworker Workload') ?></h5>
                    <div class="d-flex gap-2 mt-2 mt-sm-0">
                        <div class="dropdown">
                            <button
                                class="btn btn-light border rounded-pill d-flex align-items-center gap-2 px-3 py-1 small fw-semibold"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="material-symbols-outlined fs-6">sort</span>
                                <?= __('sort_by', 'Sort By') ?>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"
                                        onclick="sortWorkload('name'); return false;"><?= __('name', 'Name') ?></a></li>
                                <li><a class="dropdown-item" href="#"
                                        onclick="sortWorkload('active'); return false;"><?= __('active_cases', 'Active Cases') ?></a>
                                </li>
                                <li><a class="dropdown-item" href="#"
                                        onclick="sortWorkload('total'); return false;"><?= __('total_cases', 'Total Cases') ?></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="workloadTable">
                        <thead class="bg-light">
                            <tr class="small text-uppercase text-muted" style="letter-spacing: 0.5px;">
                                <th class="ps-4 py-3 border-0 fw-semibold"><?= __('caseworker', 'Caseworker') ?></th>
                                <th class="px-3 py-3 border-0 fw-semibold"><?= __('role', 'Role') ?></th>
                                <th class="px-3 py-3 border-0 fw-semibold text-center">
                                    <?= __('active_cases', 'Active') ?>
                                </th>
                                <th class="px-3 py-3 border-0 fw-semibold text-center"><?= __('pending', 'Pending') ?>
                                </th>
                                <th class="px-3 py-3 border-0 fw-semibold text-center"><?= __('total', 'Total') ?></th>
                                <th class="px-3 py-3 border-0 fw-semibold"><?= __('capacity', 'Capacity') ?></th>
                                <th class="pe-4 py-3 border-0 fw-semibold text-end"><?= __('status', 'Status') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($workload_data)): ?>
                                <?php foreach ($workload_data as $worker): ?>
                                    <?php
                                    $capacity = $worker->max_capacity > 0 ? round(($worker->total_cases / $worker->max_capacity) * 100) : 0;
                                    $capacityColor = $capacity > 80 ? 'bg-danger' : ($capacity > 50 ? 'bg-warning' : 'bg-success');
                                    $statusLabel = $capacity > 80 ? __('overloaded', 'Overloaded') : ($capacity > 50 ? __('moderate', 'Moderate') : __('healthy', 'Healthy'));
                                    $statusBadge = $capacity > 80 ? 'bg-danger-subtle text-danger' : ($capacity > 50 ? 'bg-warning-subtle text-warning' : 'bg-success-subtle text-success');
                                    ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle" style="background-color: #d4e3ff; color: #004583;">
                                                    <?= strtoupper(substr($worker->caseworker->full_name, 0, 2)) ?>
                                                </div>
                                                <span class="fw-medium"><?= esc($worker->caseworker->full_name) ?></span>
                                            </div>
                                        </td>
                                        <td class="px-3 py-3">
                                            <span
                                                class="badge bg-light text-secondary rounded-pill px-3 py-1 small fw-semibold">
                                                <?= esc($worker->caseworker->professional_role ?? 'Unassigned') ?>
                                            </span>
                                        </td>
                                        <td class="px-3 py-3 text-center fw-semibold"><?= $worker->active_cases ?? 0 ?></td>
                                        <td class="px-3 py-3 text-center"><?= $worker->pending_cases ?? 0 ?></td>
                                        <td class="px-3 py-3 text-center fw-bold"><?= $worker->total_cases ?? 0 ?></td>
                                        <td class="px-3 py-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 8px; max-width: 120px;">
                                                    <div class="progress-bar <?= $capacityColor ?>" role="progressbar"
                                                        style="width: <?= $capacity ?>%;">
                                                    </div>
                                                </div>
                                                <span class="small fw-semibold"><?= $capacity ?>%</span>
                                            </div>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <span class="badge <?= $statusBadge ?> rounded-pill px-3 py-1 fw-semibold">
                                                <?= $statusLabel ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted small">
                                        <?= __('no_workload_data', 'No workload data available yet.') ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 pt-3 pb-4 px-4">
                    <span class="small text-muted">
                        <?= sprintf(__('showing_workers', 'Showing %d caseworkers'), count($workload_data ?? [])) ?>
                    </span>
                </div>
            </div>

        </div>
    </div>
</main>

<script>
    function sortWorkload(criteria) {
        const tbody = document.querySelector('#workloadTable tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        rows.sort((a, b) => {
            if (criteria === 'name') {
                const nameA = a.querySelector('td:first-child .fw-medium')?.textContent.trim() || '';
                const nameB = b.querySelector('td:first-child .fw-medium')?.textContent.trim() || '';
                return nameA.localeCompare(nameB);
            } else if (criteria === 'active') {
                const valA = parseInt(a.querySelectorAll('td')[2]?.textContent.trim()) || 0;
                const valB = parseInt(b.querySelectorAll('td')[2]?.textContent.trim()) || 0;
                return valB - valA;
            } else {
                const valA = parseInt(a.querySelectorAll('td')[4]?.textContent.trim()) || 0;
                const valB = parseInt(b.querySelectorAll('td')[4]?.textContent.trim()) || 0;
                return valB - valA;
            }
        });

        rows.forEach(row => tbody.appendChild(row));
    }
</script>

<?php
rendercaseworkerFooter();
?>
