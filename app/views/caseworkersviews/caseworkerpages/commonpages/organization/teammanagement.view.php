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
                    <?= esc($org_name ?? __('team_management', 'Team Management')) ?>
                    <span class="text-muted fw-medium">| <?= __('team_management', 'Team Management') ?></span>
                </h2>
                <h2 class="h6 fw-bold mb-0 text-primary d-sm-none">
                    <?= esc($org_name ?? __('team_short', 'Team')) ?>
                </h2>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-4">
            <div class="search-bar d-none d-md-flex align-items-center">
                <span class="material-symbols-outlined text-muted fs-5">search</span>
                <input class="form-control form-control-sm" id="teamSearchInput"
                    placeholder="<?= __('search_team_member', 'Search team member...') ?>" type="text"
                    onkeyup="searchTeamMembers()" />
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

            <!-- Flash Messages -->
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm rounded-4 py-3 px-4 mb-4"
                    role="alert">
                    <span class="material-symbols-outlined fs-5">check_circle</span>
                    <span><?= esc($success_message) ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm rounded-4 py-3 px-4 mb-4"
                    role="alert">
                    <span class="material-symbols-outlined fs-5">error</span>
                    <span><?= esc($error_message) ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Header Section -->
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 mb-lg-5">
                <div>
                    <h1 class="display-5 fw-bold text-dark mb-2">
                        <?= __('team_management', 'Team Management') ?>
                    </h1>
                    <p class="text-muted" style="max-width: 600px;">
                        <?= __('team_management_desc', 'Manage your organization\'s caseworkers, monitor team composition, and oversee staffing across roles and locations.') ?>
                    </p>
                </div>
                <div class="d-flex gap-2 mt-3 mt-sm-0">
                    <button class="btn btn-primary rounded-pill d-flex align-items-center gap-2 px-4 py-2 shadow-sm"
                        data-bs-toggle="modal" data-bs-target="#inviteMemberModal">
                        <span class="material-symbols-outlined fs-6">person_add</span>
                        <?= __('invite_member', 'Invite Member') ?>
                    </button>
                </div>
            </div>

            <!-- Team Stats Bento Grid -->
            <div class="row g-4 mb-5">
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 h-100 p-3 p-lg-4"
                        style="border-radius: 0.75rem; background-color: #f8f9fa;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-primary">groups</span>
                            </div>
                            <span
                                class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 small fw-bold"><?= __('total', 'Total') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('total_members', 'Total Members') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= $total_members ?? 0 ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 h-100 p-3 p-lg-4"
                        style="border-radius: 0.75rem; background-color: #f8f9fa;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-success bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-success">verified</span>
                            </div>
                            <span
                                class="badge bg-success-subtle text-success rounded-pill px-2 py-1 small fw-bold"><?= __('active', 'Active') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('active_members', 'Active Members') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= $active_count ?? 0 ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 h-100 p-3 p-lg-4"
                        style="border-radius: 0.75rem; background-color: #f8f9fa;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-warning bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-warning">pending</span>
                            </div>
                            <span
                                class="badge bg-warning-subtle text-warning rounded-pill px-2 py-1 small fw-bold"><?= __('pending', 'Pending') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('pending_approvals', 'Pending Approvals') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= $pending_count ?? 0 ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 h-100 p-3 p-lg-4"
                        style="border-radius: 0.75rem; background-color: #f8f9fa;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-danger bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-danger">block</span>
                            </div>
                            <span
                                class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1 small fw-bold"><?= __('suspended', 'Suspended') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('suspended_members', 'Suspended') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= $suspended_count ?? 0 ?></h2>
                    </div>
                </div>
            </div>

            <!-- Role Distribution & Team Roster -->
            <div class="row g-4">
                <!-- Left: Role Distribution -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 1rem;">
                        <h5 class="fw-bold mb-4"><?= __('role_distribution', 'Role Distribution') ?></h5>
                        <?php if (!empty($roles)): ?>
                            <?php
                            $roleColors = [
                                'Doctor' => ['bg' => '#d4e3ff', 'text' => '#004583', 'icon' => 'local_hospital'],
                                'Police Officer' => ['bg' => '#ffdad5', 'text' => '#900009', 'icon' => 'local_police'],
                                'Community Worker' => ['bg' => '#d4f5d4', 'text' => '#006e1c', 'icon' => 'psychology'],
                                'Legal Assistance' => ['bg' => '#fff3cd', 'text' => '#856404', 'icon' => 'gavel'],
                            ];
                            $maxRole = max($roles);
                            ?>
                            <?php foreach ($roles as $role => $count): ?>
                                <?php
                                $colors = $roleColors[$role] ?? ['bg' => '#e9ecef', 'text' => '#495057', 'icon' => 'badge'];
                                $percent = $maxRole > 0 ? round(($count / $maxRole) * 100) : 0;
                                ?>
                                <div class="mb-4">
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 36px; height: 36px; background-color: <?= $colors['bg'] ?>;">
                                            <span class="material-symbols-outlined fs-6"
                                                style="color: <?= $colors['text'] ?>;"><?= $colors['icon'] ?></span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between">
                                                <span
                                                    class="fw-semibold small"><?= __(strtolower(str_replace(' ', '_', $role)), $role) ?></span>
                                                <span class="fw-bold small"><?= $count ?></span>
                                            </div>
                                            <div class="progress mt-1" style="height: 6px;">
                                                <div class="progress-bar" role="progressbar"
                                                    style="width: <?= $percent ?>%; background-color: <?= $colors['text'] ?>;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted small text-center py-4">
                                <?= __('no_roles_data', 'No role data available.') ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Right: Team Roster Table -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                        <div
                            class="card-header bg-white border-0 pt-4 pb-3 px-4 d-flex flex-wrap justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0"><?= __('team_roster', 'Team Roster') ?></h5>
                            <div class="d-flex gap-2 mt-2 mt-sm-0">
                                <div class="dropdown">
                                    <button
                                        class="btn btn-light border rounded-pill d-flex align-items-center gap-2 px-3 py-1 small fw-semibold"
                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="material-symbols-outlined fs-6">filter_list</span>
                                        <?= __('filter_role', 'Filter Role') ?>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#"
                                                onclick="filterTeam('all'); return false;"><?= __('all_roles', 'All Roles') ?></a>
                                        </li>
                                        <li><a class="dropdown-item" href="#"
                                                onclick="filterTeam('Doctor'); return false;"><?= __('doctor', 'Doctor') ?></a>
                                        </li>
                                        <li><a class="dropdown-item" href="#"
                                                onclick="filterTeam('Police Officer'); return false;"><?= __('police_officer', 'Police Officer') ?></a>
                                        </li>
                                        <li><a class="dropdown-item" href="#"
                                                onclick="filterTeam('Community Worker'); return false;"><?= __('community_worker', 'Community Worker') ?></a>
                                        </li>
                                        <li><a class="dropdown-item" href="#"
                                                onclick="filterTeam('Legal Assistance'); return false;"><?= __('legal_assistance', 'Legal Assistance') ?></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="teamRosterTable">
                                <thead class="bg-light">
                                    <tr class="small text-uppercase text-muted" style="letter-spacing: 0.5px;">
                                        <th class="ps-4 py-3 border-0 fw-semibold"><?= __('name', 'Name') ?></th>
                                        <th class="px-3 py-3 border-0 fw-semibold"><?= __('staff_id', 'Staff ID') ?>
                                        </th>
                                        <th class="px-3 py-3 border-0 fw-semibold"><?= __('role', 'Role') ?>
                                        </th>
                                        <th class="px-3 py-3 border-0 fw-semibold">
                                            <?= __('department', 'Department') ?>
                                        </th>
                                        <th class="px-3 py-3 border-0 fw-semibold"><?= __('status', 'Status') ?>
                                        </th>
                                        <th class="pe-4 py-3 border-0 fw-semibold text-end">
                                            <?= __('actions', 'Actions') ?>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($caseworkers)): ?>
                                        <?php foreach ($caseworkers as $cw): ?>
                                            <tr data-role="<?= esc($cw->professional_role ?? '') ?>"
                                                data-name="<?= strtolower(esc($cw->full_name ?? '')) ?>">
                                                <td class="ps-4 py-3">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="avatar-circle"
                                                            style="background-color: #d4e3ff; color: #004583;">
                                                            <?= strtoupper(substr($cw->full_name, 0, 2)) ?>
                                                        </div>
                                                        <span class="fw-medium"><?= esc($cw->full_name) ?></span>
                                                    </div>
                                                </td>
                                                <td class="px-3 py-3 small text-muted font-monospace">
                                                    <?= esc($cw->staff_id ?? 'N/A') ?>
                                                </td>
                                                <td class="px-3 py-3">
                                                    <span
                                                        class="badge bg-light text-secondary rounded-pill px-3 py-1 small fw-semibold">
                                                        <?= esc($cw->professional_role ?? 'Unassigned') ?>
                                                    </span>
                                                </td>
                                                <td class="px-3 py-3 small text-muted"><?= esc($cw->department ?? 'N/A') ?>
                                                </td>
                                                <td class="px-3 py-3">
                                                    <?php
                                                    $status = strtolower(trim($cw->status ?? 'pending'));
                                                    $statusBadge = match ($status) {
                                                        'active' => 'bg-success-subtle text-success',
                                                        'suspended' => 'bg-danger-subtle text-danger',
                                                        default => 'bg-warning-subtle text-warning'
                                                    };
                                                    ?>
                                                    <span class="badge <?= $statusBadge ?> rounded-pill px-3 py-1 fw-semibold">
                                                        <?= esc(ucfirst($cw->status ?? 'Pending')) ?>
                                                    </span>
                                                </td>
                                                <td class="pe-4 py-3 text-end">
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-link text-secondary p-1 border-0"
                                                            type="button" data-bs-toggle="dropdown" aria-expanded="false"
                                                            title="<?= __('actions', 'Actions') ?>">
                                                            <span class="material-symbols-outlined fs-6">more_vert</span>
                                                        </button>
                                                        <ul
                                                            class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                                            <li>
                                                                <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                                                                    href="<?= ROOTCASEWORKERS ?>/Teammanagement/viewprofile?id=<?= $cw->caseworkerid ?>">
                                                                    <span
                                                                        class="material-symbols-outlined fs-6 text-primary">visibility</span>
                                                                    <?= __('view_profile', 'View Profile') ?>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                                                                    href="<?= ROOTCASEWORKERS ?>/Teammanagement/edit?id=<?= $cw->caseworkerid ?>">
                                                                    <span
                                                                        class="material-symbols-outlined fs-6 text-warning">edit</span>
                                                                    <?= __('edit', 'Edit') ?>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <hr class="dropdown-divider">
                                                            </li>
                                                            <li>
                                                                <?php
                                                                $cwStatus = strtolower(trim($cw->status ?? 'pending'));
                                                                if ($cwStatus === 'active'): ?>
                                                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger"
                                                                        href="<?= ROOTCASEWORKERS ?>/Teammanagement/togglestatus?id=<?= $cw->caseworkerid ?>"
                                                                        onclick="return confirm('<?= __('confirm_suspend', 'Are you sure you want to suspend this team member?') ?>')">
                                                                        <span class="material-symbols-outlined fs-6">block</span>
                                                                        <?= __('suspend', 'Suspend') ?>
                                                                    </a>
                                                                <?php elseif ($cwStatus === 'pending'): ?>
                                                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-success"
                                                                        href="<?= ROOTCASEWORKERS ?>/Teammanagement/togglestatus?id=<?= $cw->caseworkerid ?>"
                                                                        onclick="return confirm('<?= __('confirm_approve', 'Approve this team member? They will be able to log in once approved.') ?>')">
                                                                        <span
                                                                            class="material-symbols-outlined fs-6">how_to_reg</span>
                                                                        <?= __('approve', 'Approve') ?>
                                                                    </a>
                                                                <?php else: ?>
                                                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-success"
                                                                        href="<?= ROOTCASEWORKERS ?>/Teammanagement/togglestatus?id=<?= $cw->caseworkerid ?>"
                                                                        onclick="return confirm('<?= __('confirm_activate', 'Are you sure you want to activate this team member?') ?>')">
                                                                        <span
                                                                            class="material-symbols-outlined fs-6">check_circle</span>
                                                                        <?= __('activate', 'Activate') ?>
                                                                    </a>
                                                                <?php endif; ?>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger"
                                                                    href="<?= ROOTCASEWORKERS ?>/Teammanagement/remove?id=<?= $cw->caseworkerid ?>"
                                                                    onclick="return confirm('<?= __('confirm_remove', 'Are you sure you want to remove this team member from your organization? This action cannot be undone.') ?>')">
                                                                    <span
                                                                        class="material-symbols-outlined fs-6">person_remove</span>
                                                                    <?= __('remove', 'Remove') ?>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted small">
                                                <?= __('no_team_members', 'No team members registered yet. Invite caseworkers to your organization.') ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white border-0 pt-3 pb-4 px-4">
                            <span class="small text-muted">
                                <?= sprintf(__('showing_members', 'Showing %d team members'), $total_members ?? 0) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Partner Organizations -->
                    <div class="card border-0 shadow-sm mt-4" style="border-radius: 1rem;">
                        <div
                            class="card-header bg-white border-0 pt-4 pb-3 px-4 d-flex flex-wrap justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold mb-1"><?= __('partner_organizations', 'Partner Organizations') ?>
                                </h5>
                                <p class="small text-muted mb-0">
                                    <?= sprintf(__('partner_location_info', 'Your organization: %s, %s, %s'), esc($org_village ?? ''), esc($org_ward ?? ''), esc($org_county ?? '')) ?>
                                </p>
                            </div>
                            <div class="d-flex gap-2 mt-2 mt-sm-0">
                                <form method="GET" action="" class="d-flex align-items-center gap-2">
                                    <label class="small fw-semibold text-muted d-none d-sm-inline">
                                        <?= __('show', 'Show') ?>:
                                    </label>
                                    <select class="form-select form-select-sm" name="location_filter"
                                        onchange="this.form.submit()" style="width: auto; min-width: 140px;">
                                        <option value="village" <?= ($location_filter ?? 'village') === 'village' ? 'selected' : '' ?>>
                                            <?= sprintf(__('same_village_count', 'Same Village (%d)'), $same_village_count ?? 0) ?>
                                        </option>
                                        <option value="ward" <?= ($location_filter ?? '') === 'ward' ? 'selected' : '' ?>>
                                            <?= sprintf(__('same_ward_count', 'Same Ward (%d)'), ($same_village_count + $same_ward_count) ?? 0) ?>
                                        </option>
                                        <option value="county" <?= ($location_filter ?? '') === 'county' ? 'selected' : '' ?>>
                                            <?= sprintf(__('same_county_count', 'Same County (%d)'), ($same_village_count + $same_ward_count + $same_county_count) ?? 0) ?>
                                        </option>
                                    </select>
                                </form>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="bg-light">
                                    <tr class="small text-uppercase text-muted" style="letter-spacing: 0.5px;">
                                        <th class="ps-4 py-3 border-0 fw-semibold">
                                            <?= __('organization', 'Organization') ?>
                                        </th>
                                        <th class="px-3 py-3 border-0 fw-semibold"><?= __('type', 'Type') ?></th>
                                        <th class="px-3 py-3 border-0 fw-semibold"><?= __('contact', 'Contact') ?>
                                        </th>
                                        <th class="px-3 py-3 border-0 fw-semibold"><?= __('location', 'Location') ?>
                                        </th>
                                        <th class="pe-4 py-3 border-0 fw-semibold"><?= __('proximity', 'Proximity') ?>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($partner_orgs)): ?>
                                        <?php foreach ($partner_orgs as $org): ?>
                                            <?php
                                            $orgVillage = trim($org->village ?? '');
                                            $orgWard = trim($org->ward ?? '');
                                            $isSameVillage = !empty($village) && !empty($orgVillage) && strtolower($orgVillage) === strtolower($village);
                                            $isSameWard = !$isSameVillage && !empty($ward) && !empty($orgWard) && strtolower($orgWard) === strtolower($ward);
                                            ?>
                                            <tr>
                                                <td class="ps-4 py-3 fw-medium"><?= esc($org->org_name) ?></td>
                                                <td class="px-3 py-3">
                                                    <span
                                                        class="badge bg-light text-secondary rounded-pill px-3 py-1 small fw-semibold">
                                                        <?= esc($org->org_type ?? 'Partner') ?>
                                                    </span>
                                                </td>
                                                <td class="px-3 py-3 small text-muted"><?= esc($org->org_email ?? 'N/A') ?>
                                                </td>
                                                <td class="px-3 py-3 small text-muted">
                                                    <?= esc(implode(', ', array_filter([$org->village ?? '', $org->ward ?? '', $org->county ?? '']))) ?>
                                                </td>
                                                <td class="px-3 py-3">
                                                    <?php if ($isSameVillage): ?>
                                                        <span
                                                            class="badge bg-success-subtle text-success rounded-pill px-3 py-1 small fw-semibold">
                                                            <span
                                                                class="material-symbols-outlined fs-7 align-middle me-1">location_on</span>
                                                            <?= __('same_village', 'Same Village') ?>
                                                        </span>
                                                    <?php elseif ($isSameWard): ?>
                                                        <span
                                                            class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 small fw-semibold">
                                                            <?= __('same_ward', 'Same Ward') ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span
                                                            class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-1 small fw-semibold">
                                                            <?= __('same_county', 'Same County') ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted small">
                                                <?php if ($location_filter === 'village'): ?>
                                                    <?= __('no_partner_orgs_village', 'No partner organizations found in your village. Try expanding to ward or county.') ?>
                                                <?php elseif ($location_filter === 'ward'): ?>
                                                    <?= __('no_partner_orgs_ward', 'No partner organizations found in your ward. Try expanding to county.') ?>
                                                <?php else: ?>
                                                    <?= __('no_partner_orgs_county', 'No partner organizations found in your county.') ?>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white border-0 pt-3 pb-4 px-4">
                            <span class="small text-muted">
                                <?= sprintf(__('showing_partner_orgs', 'Showing %d partner organizations (%s)'), count($partner_orgs ?? []), esc($partner_location_label ?? __('same_village', 'Same Village'))) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<!-- Invite Member Modal -->
<div class="modal fade" id="inviteMemberModal" tabindex="-1" aria-labelledby="inviteMemberModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem;">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="inviteMemberModalLabel">
                    <?= __('invite_member', 'Invite Member') ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-4">
                <p class="text-muted small mb-4">
                    <?= __('invite_member_desc', 'Enter the email address of the caseworker you want to invite to your organization. They will receive an invitation email.') ?>
                </p>
                <form method="POST" action="<?= ROOTCASEWORKERS ?>/Teammanagement/invite">
                    <div class="mb-3">
                        <label for="inviteEmail" class="form-label fw-semibold small">
                            <?= __('email_address', 'Email Address') ?>
                        </label>
                        <input type="email" class="form-control" id="inviteEmail" name="email"
                            placeholder="caseworker@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="inviteRole" class="form-label fw-semibold small">
                            <?= __('professional_role', 'Professional Role') ?>
                        </label>
                        <select class="form-select" id="inviteRole" name="professional_role" required>
                            <option value=""><?= __('select_role', 'Select a role...') ?></option>
                            <option value="Doctor"><?= __('doctor', 'Doctor') ?></option>
                            <option value="Police Officer"><?= __('police_officer', 'Police Officer') ?></option>
                            <option value="Community Worker"><?= __('community_worker', 'Community Worker') ?></option>
                            <option value="Legal Assistance"><?= __('legal_assistance', 'Legal Assistance') ?></option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                        <span class="material-symbols-outlined fs-6 align-middle me-1">send</span>
                        <?= __('send_invitation', 'Send Invitation') ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function filterTeam(role) {
        const rows = document.querySelectorAll('#teamRosterTable tbody tr[data-role]');
        rows.forEach((row) => {
            if (role === 'all' || row.dataset.role === role) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function searchTeamMembers() {
        const input = document.getElementById('teamSearchInput');
        const filter = input.value.toLowerCase();
        const rows = document.querySelectorAll('#teamRosterTable tbody tr[data-name]');

        rows.forEach((row) => {
            const name = row.dataset.name;
            if (name.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>

<?php
rendercaseworkerFooter();
?>