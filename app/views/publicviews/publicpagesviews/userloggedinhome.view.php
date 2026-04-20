<?php
// Instantiate the Session object
use app\models\Session;
$ses = new Session();

// Check if the user is logged in
if (!$ses->isLoggedIn()) {
  // If not logged in, redirect to the home page
  redirect('home');
}

?>
<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>

<!-- Top Navigation -->
<?php
/**
 * nav  inclusion.
 */
renderpublicNav();
?>
<main class="container py-4">
  <!-- Header Section -->
  <div class="row align-items-center mb-5 gy-4">
    <div class="col-md-8">
      <h1 class="display-5 fw-bold mb-3">
        <?= sprintf(__('welcome_back', 'Welcome back, %s.'), htmlspecialchars($ses->user("name"))) ?></h1>
      <p class="lead text-secondary">
        <?= __('user_dashboard_desc', 'Your safety and privacy are our highest priorities. This dashboard provides a secure space to manage your reports and access resources.') ?>
      </p>
    </div>
    <div class="col-md-4 text-md-end">
      <button onclick="window.location.href='<?= ROOT ?>/reportcase'"
        class="btn btn-success btn-lg shadow-sm d-inline-flex align-items-center gap-2 user-home-btn-success">
        <span class="material-symbols-outlined">add_moderator</span>
        <?= __('make_new_report', 'Make New Report') ?>
      </button>
    </div>
  </div>
  <div class="row g-4">
    <!-- Main Content: My Reported Cases -->
    <div class="col-lg-8">
      <div class="card h-100 p-4 user-home-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2 class="h4 fw-bold mb-0"><?= __('my_reported_cases', 'My Reported Cases') ?></h2>
          <a class="text-decoration-none fw-bold small" href="#"><?= __('view_all', 'View All') ?> →</a>
        </div>
        <div class="table-responsive">
          <table class="table table-hover border-light">
            <thead class="text-uppercase text-secondary small fw-bold">
              <tr>
                <th class="border-0"><?= __('case_number', 'Case Number') ?></th>
                <th class="border-0"><?= __('date_reported', 'Date Reported') ?></th>
                <th class="border-0"><?= __('case_type', 'Case Type') ?></th>
                <th class="border-0"><?= __('status', 'Status') ?></th>
                <th class="border-0 text-end"><?= __('action', 'Action') ?></th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($my_cases)): ?>
                <?php foreach ($my_cases as $usercase): ?>
                  <tr>
                    <td class="py-3 font-monospace small"><?= htmlspecialchars($usercase->case_number) ?></td>
                    <td class="py-3 small"><?= date("M d, Y", strtotime($usercase->created_at)) ?></td>
                    <td class="py-3 fw-medium"><?= htmlspecialchars($usercase->incident_type) ?></td>
                    <td class="py-3">
                      <?php
                      $badgeClass = 'bg-info bg-opacity-10 text-info border border-info-subtle';
                      $latestStatusStr = strtolower($usercase->latest_status ?? 'Pending');
                      if (strpos($latestStatusStr, 'closed') !== false || strpos($latestStatusStr, 'resolved') !== false) {
                        $badgeClass = 'bg-success bg-opacity-10 text-success border border-success-subtle';
                      } elseif (strpos($latestStatusStr, 'assigned') !== false || strpos($latestStatusStr, 'processing') !== false) {
                        $badgeClass = 'bg-warning bg-opacity-10 text-warning border border-warning-subtle';
                      }
                      ?>
                      <span
                        class="badge <?= $badgeClass ?>"><?= htmlspecialchars(__($usercase->latest_status ?? 'Pending', $usercase->latest_status ?? 'Pending')) ?></span>
                    </td>
                    <td class="py-3 text-end">
                      <form method="POST" action="<?= ROOT ?>/trackcase" style="display: inline;">
                        <input type="hidden" name="case_number" value="<?= htmlspecialchars($usercase->case_number) ?>">
                        <button type="submit"
                          class="btn btn-outline-primary btn-sm rounded-pill px-3"><?= __('track_case', 'Track Case') ?></button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted border-0">
                    <span class="material-symbols-outlined d-block fs-1 mb-2 opacity-50">description</span>
                    <span class="fw-medium"><?= __('no_reports_filed', 'No reports filed yet') ?></span>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <!-- Sidebar -->
    <div class="col-lg-4">
      <div class="d-flex flex-column gap-4">
        <!-- Help Card -->
        <div class="card bg-white p-4 user-home-card">
          <h3 class="h5 fw-bold mb-3"><?= __('need_help', 'Need Help?') ?></h3>
          <p class="small text-secondary mb-3">
            <?= __('dashboard_help_desc', 'Immediate assistance is available 24/7. Call our national hotline or chat with an advocate.') ?>
          </p>
          <div class="alert alert-primary border-0 d-flex align-items-center mb-3">
            <span class="material-symbols-outlined me-2 user-home-material-symbols-outlined">call</span>
            <span class="fw-bold">1195 (<?= __('toll_free', 'Toll Free') ?>)</span>
          </div>
          <button class="btn btn-link text-decoration-none fw-bold p-0 text-start d-flex align-items-center gap-2">
            <?= __('chat_with_advocate', 'Chat with an Advocate') ?>
            <span class="material-symbols-outlined">forum</span>
          </button>
        </div>
        <!-- Secure Access Card -->
        <div class="card bg-white p-3 user-home-card">
          <div class="d-flex align-items-center gap-3">
            <div class="sidebar-icon-box bg-light text-success">
              <span class="material-symbols-outlined">verified_user</span>
            </div>
            <div>
              <div class="fw-bold small"><?= __('secure_access', 'Secure Access') ?></div>
              <div class="text-secondary" style="font-size: 0.75rem;">
                <?= sprintf(__('last_login_at', 'Last login: %s'), '2 hours ago from Nairobi') ?></div>
            </div>
          </div>
        </div>
        <!-- Privacy Section Card -->
        <div class="card bg-primary text-white p-4 user-home-card">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <span class="material-symbols-outlined fs-2">lock</span>
            <span class="badge bg-white text-primary small"><?= __('encrypted', 'ENCRYPTED') ?></span>
          </div>
          <h4 class="h6 fw-bold mb-2"><?= __('data_private_title', 'Your Data is Private') ?></h4>
          <p class="small mb-0 opacity-75">
            <?= __('data_private_desc', 'All reports are end-to-end encrypted. No unauthorized third party can access your sensitive information.') ?>
          </p>
        </div>
      </div>
    </div>
  </div>
  <!-- Resource Links -->
  <div class="row g-4 mt-4">
    <div class="col-md-4">
      <div class="card p-3 h-100 bg-white user-home-card">
        <img alt="Hands held together" class="card-img-top rounded mb-3"
          src="https://lh3.googleusercontent.com/aida-public/AB6AXuCSiodj-ODv19G81lBvhFxF9aEahLmJJHmd6PENymJa6joiH8UZ3wD_aSxaNLLavVc8tU6PZnl2yOILoVtZ22I_EHGlShZHjF3ZuWrOCrmI8IDdpjb_Ol_MIZ-8CTjsqoS2IZ70dLNS5d7BWFP46ekx_02d-MJ2xnj_jcNHNLt6uOXbEHVy6ev2lsXpF99Q4IZYIGKyAPb7xQqsQfDg2luAT_Sjm-kmhF0i8xREwveVQs0J_h1hQTJ5dVKn9oF2HABNlQsMebUuiCC0" />
        <h5 class="fw-bold"><?= __('legal_rights', 'Legal Rights') ?></h5>
        <p class="small text-secondary mb-3">
          <?= __('legal_rights_desc', 'Understand the Protection Against Domestic Violence Act (2015) and your rights.') ?>
        </p>
        <a class="text-decoration-none small fw-bold" href="#"><?= __('read_guide', 'Read Guide') ?> →</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 h-100 bg-white user-home-card">
        <img alt="Lake at dawn" class="card-img-top rounded mb-3"
          src="https://lh3.googleusercontent.com/aida-public/AB6AXuCk_SpopegGUeVWc1X_Gu2Bb-LEi42ZilmdGtaUA00L3BMxkY7LOdd93CrzoGeWpxdVZfOtlCsN_Teq4dL7L7SiN12s6kz7ZPwAwuSC6uSgfiEZiATikoXluZQhzy_DARU7jwDGIflOopEddhY4cBsr0OEX4npNL9c8Lt2m1ebp2H5PJG8GIl5U5aV_1athe_c82xYZ3IIw_E5MmzXwX2WzHOrHZ1dLYMMWKljroqHKdDpwfIk80kgmtfm2FxKePh5UQ8ualIqWMdhR" />
        <h5 class="fw-bold"><?= __('self_care', 'Self-Care') ?></h5>
        <p class="small text-secondary mb-3">
          <?= __('self_care_desc', 'Find mental health resources and grounding exercises to help you find peace.') ?>
        </p>
        <a class="text-decoration-none small fw-bold" href="#"><?= __('find_resources', 'Find Resources') ?> →</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 h-100 bg-white user-home-card">
        <img alt="Lighthouse" class="card-img-top rounded mb-3"
          src="https://lh3.googleusercontent.com/aida-public/AB6AXuBstpZ4RB2H8ovr7zpRpgS0A22auJwjSE63Q1ixPm20F7dpzJuvqhGySlnZYsJmhxnANgOY4nQZyQ0SQpbU-E8o6YPsAWt-6QODNPR11yJDUkZw9vSXYmR0viBb0fMJaPKQD2quv-9og9Pioh5lr4u2CsYC2Awlm8NZRIqPPbHTv6ej7n8zV5r0aeqNWdJl171Zau4NWZuwNluA3sIBvLrmGo2pdorcUtHUBRMZWo3-3M1mdztpyieq8Un4H6hUWq1yBR3KoJQ-UKNy" />
        <h5 class="fw-bold"><?= __('safety_planning', 'Safety Planning') ?></h5>
        <p class="small text-secondary mb-3">
          <?= __('safety_planning_desc', 'Practical, step-by-step guidance to increase safety for you and your family.') ?>
        </p>
        <a class="text-decoration-none small fw-bold" href="#"><?= __('view_plan', 'View Plan') ?> →</a>
      </div>
    </div>
  </div>
</main>
<!-- Footer -->
<?php
/**
 *footer inclusion.
 */
renderpublicFooter();
?>