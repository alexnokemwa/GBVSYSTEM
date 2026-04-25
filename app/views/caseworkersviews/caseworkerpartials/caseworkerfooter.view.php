<?php

use app\models\Session;
$caseworkerses = new Session();
?>
<?php if (!$caseworkerses->isLoggedIn()): ?>
    <footer class="bg-light py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    © 2024
                    <?= __('digital_sanctuary_tagline', 'GBV System. Professional Care Coordination.') ?>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <nav class="d-flex justify-content-center justify-content-md-end gap-4">
                        <a class="text-muted text-decoration-none"
                            href="#"><?= __('privacy_policy', 'Privacy Policy') ?></a>
                        <a class="text-muted text-decoration-none"
                            href="#"><?= __('terms_of_service', 'Terms of Service') ?></a>
                        <a class="text-muted text-decoration-none"
                            href="#"><?= __('agency_support', 'Agency Support') ?></a>
                    </nav>
                </div>
            </div>
        </div>
    </footer>
<?php else: ?>
    <!-- Footer -->
    <footer class="footer-section mt-5">
        <div class="container-fluid px-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
                <div class="d-flex align-items-center gap-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-success rounded-circle" style="width: 8px; height: 8px;"></div>
                        <span class="text-uppercase fw-bold text-muted"
                            style="font-size: 10px;"><?= __('system_operational', 'System Operational') ?></span>
                    </div>
                    <span class="text-uppercase fw-bold opacity-50" style="font-size: 10px;">v4.2.0-secure</span>
                </div>
                <div class="text-uppercase fw-bold text-muted text-center" style="font-size: 10px;">
                    © 2026 THE GBV SYSTEM. ALL RIGHTS RESERVED.
                </div>
                <div class="d-flex gap-4">
                    <a class="text-decoration-none text-primary text-uppercase fw-bold" href="#"
                        style="font-size: 10px;"><?= __('privacy_policy', 'Privacy Policy') ?></a>
                    <a class="text-decoration-none text-primary text-uppercase fw-bold" href="#"
                        style="font-size: 10px;"><?= __('security_protocols', 'Security Protocols') ?></a>
                </div>
            </div>
        </div>
    </footer>
<?php endif; ?>
<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    /**
     * Send a broadcast message via AJAX
     */
    function sendBroadcast() {
        const messageEl = document.getElementById('broadcast-message');
        const statusEl = document.getElementById('broadcast-status');
        const btnEl = document.getElementById('broadcast-send-btn');
        const priorityEl = document.getElementById('broadcast-priority');

        const message = messageEl.value.trim();
        const priority = priorityEl ? priorityEl.value : 'normal';

        if (!message) {
            statusEl.className = 'alert alert-warning mb-3 py-2 small';
            statusEl.textContent = 'Please enter a message to broadcast.';
            statusEl.classList.remove('d-none');
            return;
        }

        // Disable button and show loading
        btnEl.disabled = true;
        btnEl.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Sending...';
        statusEl.className = 'alert d-none mb-3 py-2 small';

        const formData = new FormData();
        formData.append('message', message);
        formData.append('priority', priority);

        fetch('<?= ROOTCASEWORKERS ?>/Organizationdashboard/send_broadcast', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    statusEl.className = 'alert alert-success mb-3 py-2 small';
                    statusEl.textContent = 'Broadcast sent successfully!';
                    statusEl.classList.remove('d-none');

                    // Clear the textarea
                    messageEl.value = '';

                    // Add the new broadcast to the list
                    const broadcastsContainer = document.getElementById('recent-broadcasts');
                    const bc = data.broadcast;
                    const icon = bc.priority === 'urgent' ? 'emergency' : (bc.priority === 'important' ? 'priority_high' : 'campaign');
                    const time = new Date().toLocaleString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });

                    // Add header if first broadcast
                    let headerHtml = '';
                    if (!broadcastsContainer.querySelector('hr')) {
                        headerHtml = '<hr class="border-white border-opacity-25 my-3">' +
                            '<h6 class="text-white-50 small fw-bold mb-2">Recent Broadcasts</h6>';
                    }

                    const newItem = document.createElement('div');
                    newItem.className = 'broadcast-item d-flex align-items-start gap-2 mb-2 p-2 rounded';
                    newItem.style = 'background: rgba(255,255,255,0.05);';
                    newItem.innerHTML = headerHtml +
                        '<span class="material-symbols-outlined text-white-50" style="font-size: 16px;">' + icon + '</span>' +
                        '<div class="flex-grow-1">' +
                        '<div class="d-flex justify-content-between">' +
                        '<strong class="text-white small">' + bc.sender_name + '</strong>' +
                        '<small class="text-white-50" style="font-size: 10px;">' + time + '</small>' +
                        '</div>' +
                        '<p class="text-white-50 small mb-0">' + bc.message + '</p>' +
                        '</div>';

                    broadcastsContainer.prepend(newItem);

                    // Auto-hide success message after 3 seconds
                    setTimeout(() => {
                        statusEl.classList.add('d-none');
                    }, 3000);
                } else {
                    statusEl.className = 'alert alert-danger mb-3 py-2 small';
                    statusEl.textContent = data.message || 'Failed to send broadcast.';
                    statusEl.classList.remove('d-none');
                }
            })
            .catch(error => {
                statusEl.className = 'alert alert-danger mb-3 py-2 small';
                statusEl.textContent = 'Network error. Please try again.';
                statusEl.classList.remove('d-none');
            })
            .finally(() => {
                btnEl.disabled = false;
                btnEl.innerHTML = 'Send Secure Message';
            });
    }
</script>
</body>

</html>