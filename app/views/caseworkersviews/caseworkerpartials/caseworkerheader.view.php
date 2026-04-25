<!DOCTYPE html>

<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title><?= __('agency_portal', 'Agency Portal') ?> | <?= __('the_sanctuary', 'GBV System') ?></title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&amp;display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
    rel="stylesheet" />
  <!-- Custom CSS -->
  <link href="<?= ROOTCASEWORKERS ?>/assets/css/caseworkers.css" rel="stylesheet" />


</head>

<body>
  <!-- Broadcast Notification Banner (visible to all logged-in caseworkers) -->
  <div id="broadcast-banner" class="broadcast-banner d-none">
    <div class="container-fluid px-4 py-2 d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-2">
        <span class="material-symbols-outlined broadcast-banner-icon">campaign</span>
        <span id="broadcast-banner-text" class="small fw-medium"></span>
      </div>
      <button type="button" class="btn-close btn-close-white" onclick="dismissBroadcastBanner()"
        aria-label="Close"></button>
    </div>
  </div>