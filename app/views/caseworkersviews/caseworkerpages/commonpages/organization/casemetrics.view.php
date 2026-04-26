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
                    <?= esc($org_name ?? __('case_metrics', 'Case Metrics')) ?>
                    <span class="text-muted fw-medium">| <?= __('case_metrics', 'Case Metrics') ?></span>
                </h2>
                <h2 class="h6 fw-bold mb-0 text-primary d-sm-none">
                    <?= esc($org_name ?? __('metrics_short', 'Metrics')) ?>
                </h2>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-4">
            <div class="search-bar d-none d-md-flex align-items-center">
                <span class="material-symbols-outlined text-muted fs-5">search</span>
                <input class="form-control form-control-sm"
                    placeholder="<?= __('search_metrics', 'Search metrics...') ?>" type="text" />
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
                        <?= __('case_metrics', 'Case Metrics') ?>
                    </h1>
                    <p class="text-muted" style="max-width: 600px;">
                        <?= __('case_metrics_desc', 'Track and analyze case resolution patterns, response times, and service outcomes across your organization.') ?>
                    </p>
                </div>
                <div class="d-flex gap-2 mt-3 mt-sm-0">
                    <!-- Export report button removed per requirements -->
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="row g-4 mb-5">
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-primary">assignment</span>
                            </div>
                            <span
                                class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 small fw-bold"><?= __('ytd', 'YTD') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('total_cases', 'Total Cases') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= number_format($total_cases ?? 0) ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-success bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-success">check_circle</span>
                            </div>
                            <span
                                class="badge bg-success-subtle text-success rounded-pill px-2 py-1 small fw-bold"><?= __('resolved', 'Resolved') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('resolved_cases', 'Resolved Cases') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= number_format($resolved_cases ?? 0) ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-warning bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-warning">pending_actions</span>
                            </div>
                            <span
                                class="badge bg-warning-subtle text-warning rounded-pill px-2 py-1 small fw-bold"><?= __('active', 'Active') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('active_cases', 'Active Cases') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= number_format($active_cases ?? 0) ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-info bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-info">speed</span>
                            </div>
                            <span
                                class="badge bg-info-subtle text-info rounded-pill px-2 py-1 small fw-bold"><?= __('avg', 'Avg') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('avg_resolution_time', 'Avg Resolution Time') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= $avg_resolution_days ?? 0 ?><small
                                class="fs-6 text-muted fw-normal"> <?= __('days', 'days') ?></small></h2>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row g-4 mb-5">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                        <div
                            class="card-header bg-white border-0 pt-4 pb-3 px-4 d-flex flex-wrap justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0"><?= __('case_trends', 'Case Trends') ?></h5>
                            <div class="d-flex gap-2">
                                <span
                                    class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 small"><?= __('this_year', 'This Year') ?></span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div
                                style="height: 300px; background: linear-gradient(180deg, #e9ecef 0%, #f8f9fa 100%); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                                <div class="text-center text-muted">
                                    <span class="material-symbols-outlined d-block mb-2"
                                        style="font-size: 48px;">bar_chart</span>
                                    <p class="mb-0 small">
                                        <?= __('case_trends_chart_placeholder', 'Case trends chart will render here') ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                        <div class="card-header bg-white border-0 pt-4 pb-3 px-4">
                            <h5 class="fw-bold mb-0"><?= __('case_type_distribution', 'Case Type Distribution') ?></h5>
                        </div>
                        <div class="card-body p-4">
                            <?php if (!empty($case_type_distribution)): ?>
                                <?php
                                $typeColors = [
                                    'Physical Assault' => '#dc3545',
                                    'Sexual Assault' => '#d63384',
                                    'Psychological' => '#fd7e14',
                                    'Economic Abuse' => '#ffc107',
                                    'Neglect' => '#6f42c1',
                                    'Other' => '#6c757d',
                                ];
                                $totalTypeCount = array_sum($case_type_distribution);
                                ?>
                                <?php foreach ($case_type_distribution as $type => $count): ?>
                                    <?php
                                    $color = $typeColors[$type] ?? '#6c757d';
                                    $percent = $totalTypeCount > 0 ? round(($count / $totalTypeCount) * 100) : 0;
                                    ?>
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span class="fw-semibold"><?= esc($type) ?></span>
                                            <span class="text-muted"><?= $count ?> (<?= $percent ?>%)</span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar" role="progressbar"
                                                style="width: <?= $percent ?>%; background-color: <?= $color ?>;"
                                                aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted small text-center py-4">
                                    <?= __('no_case_type_data', 'No case type data available.') ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Resolution Table -->
            <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                <div
                    class="card-header bg-white border-0 pt-4 pb-3 px-4 d-flex flex-wrap justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><?= __('monthly_resolution_rates', 'Monthly Resolution Rates') ?></h5>
                    <div class="d-flex gap-2 mt-2 mt-sm-0">
                        <form method="GET" action="" class="row g-2 align-items-end" id="metricsDateFilterForm">
                            <div class="col-auto">
                                <input type="date" class="form-control form-control-sm" name="date_from"
                                    id="metricsDateFrom" value="<?= esc($date_from ?? '') ?>"
                                    style="max-width: 150px;" />
                            </div>
                            <div class="col-auto">
                                <input type="date" class="form-control form-control-sm" name="date_to"
                                    id="metricsDateTo" value="<?= esc($date_to ?? '') ?>" style="max-width: 150px;" />
                            </div>
                            <div class="col-auto d-flex gap-1">
                                <button type="submit"
                                    class="btn btn-primary btn-sm rounded-pill d-flex align-items-center gap-1 px-3">
                                    <span class="material-symbols-outlined fs-6">search</span>
                                    <?= __('filter', 'Filter') ?>
                                </button>
                                <a href="<?= ROOTCASEWORKERS ?>/Casemetrics"
                                    class="btn btn-outline-secondary btn-sm rounded-pill d-flex align-items-center gap-1 px-3">
                                    <span class="material-symbols-outlined fs-6">clear</span>
                                    <?= __('clear', 'Clear') ?>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="small text-uppercase text-muted" style="letter-spacing: 0.5px;">
                                <th class="ps-4 py-3 border-0 fw-semibold">
                                    <?= __('month', 'Month') ?>
                                </th>
                                <th class="px-3 py-3 border-0 fw-semibold">
                                    <?= __('new_cases', 'New Cases') ?>
                                </th>
                                <th class="px-3 py-3 border-0 fw-semibold">
                                    <?= __('resolved', 'Resolved') ?>
                                </th>
                                <th class="px-3 py-3 border-0 fw-semibold">
                                    <?= __('resolution_rate', 'Resolution Rate') ?>
                                </th>
                                <th class="pe-4 py-3 border-0 fw-semibold text-end">
                                    <?= __('trend', 'Trend') ?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($monthly_data)): ?>
                                <?php foreach ($monthly_data as $month): ?>
                                    <tr>
                                        <td class="ps-4 py-3 fw-medium"><?= esc($month->month_name ?? '') ?></td>
                                        <td class="px-3 py-3"><?= number_format($month->new_cases ?? 0) ?></td>
                                        <td class="px-3 py-3"><?= number_format($month->resolved ?? 0) ?></td>
                                        <td class="px-3 py-3">
                                            <?php $rate = ($month->new_cases ?? 0) > 0 ? round(($month->resolved ?? 0) / ($month->new_cases ?? 0) * 100) : 0; ?>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 6px; max-width: 100px;">
                                                    <div class="progress-bar bg-success" role="progressbar"
                                                        style="width: <?= $rate ?>%;">
                                                    </div>
                                                </div>
                                                <span class="small fw-semibold"><?= $rate ?>%</span>
                                            </div>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <?php if (($month->trend ?? 'up') === 'up'): ?>
                                                <span class="material-symbols-outlined text-success fs-6">trending_up</span>
                                            <?php else: ?>
                                                <span class="material-symbols-outlined text-danger fs-6">trending_down</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted small">
                                        <?= __('no_monthly_data', 'No monthly resolution data available yet.') ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 pt-3 pb-4 px-4">
                    <span class="small text-muted">
                        <?= sprintf(__('showing_months', 'Showing %d months of data'), count($monthly_data ?? [])) ?>
                    </span>
                </div>
            </div>

        </div>
    </div>
</main>

<?php
rendercaseworkerFooter();
?>