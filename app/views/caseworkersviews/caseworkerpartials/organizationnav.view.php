<?php

use app\models\Session;
use app\models\Caseworkersorganizationsignup;

$ses = new Session();
$currentUrl = basename($_GET['url'] ?? '');
$isDashboard = $currentUrl === 'Organizationdashboard' || (!isset($_GET['url']) || $_GET['url'] === 'caseworkerhome');

// Get org name for display
$orgModel = new Caseworkersorganizationsignup();
$orgid = $ses->user('orgid');
$org = $orgModel->first(['orgid' => $orgid]);
$orgName = $org ? $org->org_name : __('the_sanctuary', 'GBV System');
?>

<!-- Mobile Offcanvas Sidebar -->
<div aria-labelledby="mobileSidebarLabel" class="offcanvas offcanvas-start offcanvas-sidebar" id="mobileSidebar"
    tabindex="-1">
    <div class="offcanvas-header p-4 pb-0">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-primary rounded-3 d-flex align-items-center justify-content-center"
                style="width: 40px; height: 40px;">
                <span class="material-symbols-outlined text-white"
                    style="font-variation-settings: 'FILL' 1;">security</span>
            </div>
            <div>
                <h1 class="h5 fw-bold mb-0 text-primary"><?= esc($orgName) ?></h1>
                <small class="text-uppercase fw-bold text-muted"
                    style="font-size: 10px; letter-spacing: 1px;"><?= __('admin_console', 'Admin Console') ?></small>
            </div>
        </div>
        <button aria-label="Close" class="btn-close" data-bs-dismiss="offcanvas" type="button"></button>
    </div>
    <div class="offcanvas-body p-4 d-flex flex-column">
        <nav class="nav flex-column gap-1 mb-4">
            <a class="nav-link <?= $isDashboard ? 'active' : '' ?>" href="<?= ROOTCASEWORKERS ?>/Organizationdashboard">
                <span class="material-symbols-outlined">dashboard</span> <?= __('dashboard', 'Dashboard') ?>
            </a>
            <a class="nav-link <?= $currentUrl === 'Teammanagement' ? 'active' : '' ?>"
                href="<?= ROOTCASEWORKERS ?>/Teammanagement">
                <span class="material-symbols-outlined">groups</span> <?= __('team_management', 'Team Management') ?>
            </a>
            <a class="nav-link <?= $currentUrl === 'Casemetrics' ? 'active' : '' ?>"
                href="<?= ROOTCASEWORKERS ?>/Casemetrics">
                <span class="material-symbols-outlined">analytics</span> <?= __('case_metrics', 'Case Metrics') ?>
            </a>
            <a class="nav-link <?= $currentUrl === 'Workload' ? 'active' : '' ?>"
                href="<?= ROOTCASEWORKERS ?>/Workload">
                <span class="material-symbols-outlined">table_chart</span> <?= __('workload', 'Workload') ?>
            </a>
            <a class="nav-link <?= $currentUrl === 'Reports' ? 'active' : '' ?>" href="<?= ROOTCASEWORKERS ?>/Reports">
                <span class="material-symbols-outlined">campaign</span> <?= __('caseworker_reports', 'Reports') ?>
            </a>
        </nav>
        <div class="mt-auto">
            <a class="btn btn-quick-exit w-100 d-flex align-items-center justify-content-center gap-2"
                href="<?= ROOTCASEWORKERS ?>/caseworkerlogout">
                <span class="material-symbols-outlined">logout</span> <?= __('quick_exit', 'Quick Exit') ?>
            </a>
        </div>
    </div>
</div>

<!-- Desktop Sidebar (Hidden on Mobile) -->
<aside class="sidebar-wrapper d-none d-lg-flex p-4">
    <div class="d-flex align-items-center gap-3 mb-3 px-2">
        <div class="bg-primary rounded-3 d-flex align-items-center justify-content-center"
            style="width: 40px; height: 40px;">
            <span class="material-symbols-outlined text-white"
                style="font-variation-settings: 'FILL' 1;">security</span>
        </div>
        <div>
            <h1 class="h5 fw-bold mb-0 text-primary"><?= esc($orgName) ?></h1>
            <p class="small text-muted mb-0 fw-semibold text-uppercase" style="letter-spacing: 1px; font-size: 0.7rem;">
                <?= __('admin_console', 'Admin Console') ?>
            </p>
        </div>
    </div>
    <div class="px-2 mb-4">
        <div class="dropdown w-100">
            <button class="btn btn-outline-primary btn-sm border-0 w-100 d-flex align-items-center justify-content-between"
                type="button" data-bs-toggle="dropdown">
                <span><span class="material-symbols-outlined align-middle">language</span>
                    <?= strtoupper($ses->get('LANGUAGE', 'en')) ?></span>
                <span class="material-symbols-outlined">expand_more</span>
            </button>
            <ul class="dropdown-menu w-100">
                <li><a class="dropdown-item" href="<?= ROOTCASEWORKERS ?>/language/set/en">English</a></li>
                <li><a class="dropdown-item" href="<?= ROOTCASEWORKERS ?>/language/set/sw">Swahili</a></li>
            </ul>
        </div>
    </div>
    <nav class="nav flex-column gap-1">
        <a class="nav-link <?= $isDashboard ? 'active' : '' ?>" href="<?= ROOTCASEWORKERS ?>/Organizationdashboard">
            <span class="material-symbols-outlined">dashboard</span>
            <?= __('dashboard', 'Dashboard') ?>
        </a>
        <a class="nav-link <?= $currentUrl === 'Teammanagement' ? 'active' : '' ?>"
            href="<?= ROOTCASEWORKERS ?>/Teammanagement">
            <span class="material-symbols-outlined">groups</span>
            <?= __('team_management', 'Team Management') ?>
        </a>
        <a class="nav-link <?= $currentUrl === 'Casemetrics' ? 'active' : '' ?>"
            href="<?= ROOTCASEWORKERS ?>/Casemetrics">
            <span class="material-symbols-outlined">analytics</span>
            <?= __('case_metrics', 'Case Metrics') ?>
        </a>
        <a class="nav-link <?= $currentUrl === 'Workload' ? 'active' : '' ?>" href="<?= ROOTCASEWORKERS ?>/Workload">
            <span class="material-symbols-outlined">table_chart</span>
            <?= __('workload', 'Workload') ?>
        </a>
        <a class="nav-link <?= $currentUrl === 'Reports' ? 'active' : '' ?>" href="<?= ROOTCASEWORKERS ?>/Reports">
            <span class="material-symbols-outlined">campaign</span>
            <?= __('caseworker_reports', 'Reports') ?>
        </a>
    </nav>
    <div class="mt-auto p-2">
        <a href="<?= ROOTCASEWORKERS ?>/caseworkerlogout"
            class="btn btn-quick-exit w-100 d-flex align-items-center justify-content-center gap-2">
            <span class="material-symbols-outlined">logout</span> <?= __('quick_exit', 'Quick Exit') ?>
        </a>
    </div>
</aside>
