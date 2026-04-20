<?php

use app\models\Session;

$ses = new Session();
$professional_role = $ses->user('professional_role');
$org_type = $ses->user('org_type');

$dashboard_link = ROOTCASEWORKERS . '/caseworkerhome'; // Default

if (!empty($professional_role)) {
  $dashboard_link = ROOTCASEWORKERS . '/' . match (strtolower(trim($professional_role))) {
    'doctor' => 'Hospital',
    'police officer' => 'Police',
    'community worker' => 'Counseling',
    'legal assistance' => 'Ngos',
    default => 'Caseworkerhome',
  };
} elseif (!empty($org_type)) {
  $dashboard_link = ROOTCASEWORKERS . '/Organizationdashboard';
}

?>

<div aria-labelledby="mobileSidebarLabel" class="offcanvas offcanvas-start offcanvas-sidebar" id="mobileSidebar"
  tabindex="-1">
  <div class="offcanvas-header p-4 pb-0">
    <div class="d-flex align-items-center gap-3">
      <div class="bg-primary rounded-3 d-flex align-items-center justify-content-center"
        style="width: 40px; height: 40px;">
        <span class="material-symbols-outlined text-white"
          style="font-variation-settings: 'FILL' 1;">health_and_safety</span>
      </div>
      <div>
        <h1 class="h5 fw-bold mb-0 text-primary"><?= __('the_sanctuary', 'GBV System') ?></h1>
      </div>
    </div>
    <button aria-label="Close" class="btn-close" data-bs-dismiss="offcanvas" type="button"></button>
  </div>
  <div class="px-4 pb-3">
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
  <div class="offcanvas-body p-4 d-flex flex-column">
    <nav class="nav flex-column gap-1 mb-4">
      <a class="nav-link" href="<?= $dashboard_link ?>"><span
          class="material-symbols-outlined me-2">dashboard</span>
        Dashboard</a>
      <a class="nav-link" href="<?= ROOTCASEWORKERS ?>/caserecords"><span class="material-symbols-outlined me-2">description</span>
        <?= __('case_records', 'Case Records') ?></a>
      <a class="nav-link" href="<?= ROOTCASEWORKERS ?>/medicallogs"><span class="material-symbols-outlined me-2">medical_information</span>
        <?= __('medical_logs', 'Medical Logs') ?></a>
      <a class="nav-link" href="<?= ROOTCASEWORKERS ?>/incidentreports"><span class="material-symbols-outlined me-2">report</span>
        <?= __('incident_reports', 'Incident Reports') ?></a>
      <a class="nav-link" href="<?= ROOTCASEWORKERS ?>/directory"><span class="material-symbols-outlined me-2">contacts</span>
        <?= __('directory', 'Directory') ?></a>
      <a class="nav-link mt-4" href="<?= ROOTCASEWORKERS ?>/settings"><span class="material-symbols-outlined me-2">settings</span>
        <?= __('settings', 'Settings') ?></a>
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
        style="font-variation-settings: 'FILL' 1;">health_and_safety</span>
    </div>
    <div>
      <h1 class="h5 fw-bold mb-0 text-primary"><?= __('the_gbv_system', 'The GBV SYSTEM') ?></h1>
      <p class="small text-muted mb-0 fw-semibold text-uppercase" style="letter-spacing: 1px; font-size: 0.7rem;">
        <?= __('ethereal_guardian', 'Ethereal Guardian') ?>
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

    <a class="nav-link" href="<?= $dashboard_link ?>"><span class="material-symbols-outlined me-2">description</span>
      <?= __('dashboard', 'Dashboard') ?></a>
    <a class="nav-link" href="<?= ROOTCASEWORKERS ?>/caserecords"><span
        class="material-symbols-outlined me-2">description</span> <?= __('case_records', 'Case Records') ?></a>
    <a class="nav-link" href="<?= ROOTCASEWORKERS ?>/medicallogs"><span
        class="material-symbols-outlined me-2">medical_information</span> <?= __('medical_logs', 'Medical Logs') ?></a>
    <a class="nav-link" href="<?= ROOTCASEWORKERS ?>/incidentreports"><span
        class="material-symbols-outlined me-2">report</span> <?= __('incident_reports', 'Incident Reports') ?></a>
    <!-- <a class="nav-link" href=""><span
        class="material-symbols-outlined me-2">forum</span> Community Chat</a> -->
    <a class="nav-link" href="<?= ROOTCASEWORKERS ?>/directory"><span
        class="material-symbols-outlined me-2">contacts</span> <?= __('directory', 'Directory') ?></a>
    <a class="nav-link mt-4" href="<?= ROOTCASEWORKERS ?>/settings"><span
        class="material-symbols-outlined me-2">settings</span> <?= __('settings', 'Settings') ?></a>
  </nav>
  <div class="mt-auto p-2">
    <a href="<?= ROOTCASEWORKERS ?>/caseworkerlogout"
      class="btn btn-quick-exit w-100 d-flex align-items-center justify-content-center gap-2">
      <span class="material-symbols-outlined">logout</span> <?= __('quick_exit', 'Quick Exit') ?>
    </a>
  </div>
</aside>
