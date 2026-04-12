<?php
use app\models\Session;
$session = new Session();
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>
<?php if ($session->isLoggedIn()): ?>
  <nav class="navbar navbar-expand-lg sticky-top mb-4 user-home-navbar">
    <div class="container">
      <a class="navbar-brand" href="<?= ROOT ?>/userloggedinhome">GBV Support Kenya</a>
      <button class="navbar-toggler" data-bs-target="#navbarNav" data-bs-toggle="collapse" type="button">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav gap-lg-3">
          <li class="nav-item">
            <a class="nav-link <?= strpos($currentPath, '/reportcase') !== false ? 'text-primary fw-bold border-bottom border-primary border-2' : 'text-secondary' ?>"
              href="<?= ROOT ?>/reportcase">Report New Case</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= strpos($currentPath, '/userloggedinhome') !== false ? 'text-primary fw-bold border-bottom border-primary border-2' : 'text-secondary' ?>"
              href="<?= ROOT ?>/userloggedinhome">Track My Cases</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= strpos($currentPath, '/profile') !== false ? 'text-primary fw-bold border-bottom border-primary border-2' : 'text-secondary' ?>"
              href="<?= ROOT ?>/profile">Profile</a>
          </li>
        </ul>
      </div>
      <div class="d-none d-md-block">
        <a href="<?= ROOT ?>/logout" class="btn btn-primary-custom">Logout</a>
      </div>
    </div>
  </nav>
<?php else: ?>
  <nav class="navbar navbar-expand-md sticky-top py-3">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary" href="<?= ROOT ?>/home">GBV Support Kenya</a>
      <button class="navbar-toggler border-0" data-bs-target="#navbarNav" data-bs-toggle="collapse" type="button">
        <span class="material-symbols-outlined">menu</span>
      </button>
      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav gap-lg-4">
          <li class="nav-item">
            <a class="nav-link <?= (strpos($currentPath, '/home') !== false || rtrim($currentPath, '/') == rtrim(parse_url(ROOT, PHP_URL_PATH), '/')) ? 'active fw-bold text-primary' : '' ?>"
              href="<?= ROOT ?>/home">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= strpos($currentPath, '/reportcase') !== false ? 'active fw-bold text-primary' : '' ?>"
              href="<?= ROOT ?>/reportcase">Report Now</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= strpos($currentPath, '/trackcase') !== false ? 'active fw-bold text-primary' : '' ?>"
              href="<?= ROOT ?>/trackcase">Track Case</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= strpos($currentPath, '/about') !== false ? 'active fw-bold text-primary' : '' ?>"
              href="<?= ROOT ?>/about">About</a>
          </li>
        </ul>
      </div>
      <div class="d-none d-md-block">
        <a href="<?= ROOT ?>/login" class="btn btn-primary-custom">Login</a>
      </div>
    </div>
  </nav>
<?php endif; ?>