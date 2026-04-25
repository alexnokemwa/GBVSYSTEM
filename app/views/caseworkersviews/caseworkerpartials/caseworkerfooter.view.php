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
     * Send a broadcast message via AJAX (used on Organization Dashboard)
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
                    statusEl.className = 'alert alert-success mb-3 py-2 small';
                    statusEl.textContent = 'Broadcast sent successfully!';
                    statusEl.classList.remove('d-none');
                    messageEl.value = '';

                    const broadcastsContainer = document.getElementById('recent-broadcasts');
                    const bc = data.broadcast;
                    const icon = bc.priority === 'urgent' ? 'emergency' : (bc.priority === 'important' ? 'priority_high' : 'campaign');
                    const time = new Date().toLocaleString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });

                    let headerHtml = '';
                    if (!broadcastsContainer.querySelector('hr')) {
                        headerHtml = '<hr class="border-white border-opacity-25 my-3">' +
                            '<h6 class="text-white-50 small fw-bold mb-2">Recent Broadcasts</h6>';
                    }

                    const newItem = document.createElement('div');
                    newItem.className = 'broadcast-item d-flex align-items-start gap-2 mb-2 p-2 rounded';
                    newItem.style = 'background: rgba(255,255,255,0.05);';
                    newItem.setAttribute('data-broadcast-id', bc.broadcastid);
                    // Add delete button if the sender matches current user
                    let deleteBtnHtml = '';
                    if (bc.sender_id) {
                        deleteBtnHtml = '<button type="button" class="btn p-0 border-0 text-white-50 delete-broadcast-btn" style="font-size: 14px; line-height: 1;" onclick="deleteBroadcast(' + bc.broadcastid + ', this)" title="Delete broadcast"><span class="material-symbols-outlined" style="font-size: 14px;">close</span></button>';
                    }
                    newItem.innerHTML = headerHtml +
                        '<span class="material-symbols-outlined text-white-50" style="font-size: 16px;">' + icon + '</span>' +
                        '<div class="flex-grow-1">' +
                        '<div class="d-flex justify-content-between">' +
                        '<strong class="text-white small">' + bc.sender_name + '</strong>' +
                        '<div class="d-flex align-items-center gap-1">' +
                        deleteBtnHtml +
                        '<small class="text-white-50" style="font-size: 10px;">' + time + '</small>' +
                        '</div>' +
                        '</div>' +
                        '<p class="text-white-50 small mb-0">' + bc.message + '</p>' +
                        '</div>';

                    broadcastsContainer.prepend(newItem);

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

    /**
     * Delete a broadcast message (only the sender can delete)
     */
    function deleteBroadcast(broadcastid, btnElement) {
        if (!confirm('Delete this broadcast?')) return;

        const formData = new FormData();
        formData.append('broadcastid', broadcastid);

        fetch('<?= ROOTCASEWORKERS ?>/Organizationdashboard/delete_broadcast', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove the broadcast item from the DOM
                    const item = btnElement.closest('.broadcast-item');
                    if (item) {
                        item.remove();
                    }
                    // Show success feedback
                    const statusEl = document.getElementById('broadcast-status');
                    if (statusEl) {
                        statusEl.className = 'alert alert-success mb-3 py-2 small';
                        statusEl.textContent = 'Broadcast deleted';
                        statusEl.classList.remove('d-none');
                        setTimeout(() => { statusEl.classList.add('d-none'); }, 3000);
                    }
                } else {
                    alert(data.message || 'Failed to delete broadcast');
                }
            })
            .catch(() => {
                alert('Network error. Please try again.');
            });
    }

    /**
     * Dismiss the broadcast notification banner and mark as seen
     */
    function dismissBroadcastBanner() {
        const banner = document.getElementById('broadcast-banner');
        if (banner) {
            // Get the broadcast ID from the data attribute
            const broadcastid = banner.getAttribute('data-broadcast-id');
            if (broadcastid) {
                // Mark as seen via AJAX
                const formData = new FormData();
                formData.append('broadcastid', broadcastid);
                fetch('<?= ROOTCASEWORKERS ?>/Organizationdashboard/mark_broadcast_seen', {
                    method: 'POST',
                    body: formData
                }).catch(() => { });
            }
            banner.classList.add('d-none');
        }
    }

    /**
     * Fetch latest broadcasts for the caseworker's organization and show banner + notification badge
     */
    function fetchBroadcasts() {
        const banner = document.getElementById('broadcast-banner');
        const bannerText = document.getElementById('broadcast-banner-text');
        if (!banner || !bannerText) return;

        fetch('<?= ROOTCASEWORKERS ?>/Organizationdashboard/get_broadcasts')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.broadcasts && data.broadcasts.length > 0) {
                    // Show the latest unseen broadcast in the banner
                    const latest = data.broadcasts[0];
                    const priorityLabel = latest.priority === 'urgent' ? '🔴 URGENT' : (latest.priority === 'important' ? '⚡ IMPORTANT' : '📢');
                    bannerText.innerHTML = '<strong>' + priorityLabel + ':</strong> ' + latest.message + ' <span class="opacity-75">— ' + latest.sender_name + '</span>';
                    banner.setAttribute('data-broadcast-id', latest.broadcastid);
                    banner.classList.remove('d-none');

                    // Update notification badge on bell icon with unseen count
                    updateNotificationBadge(data.broadcasts, data.unseen_count || 0);
                } else {
                    // No broadcasts - hide banner and badge
                    banner.classList.add('d-none');
                    removeNotificationBadge();
                }
            })
            .catch(() => {
                // Silently fail - don't disrupt the user
            });
    }

    /**
     * Remove the notification badge and dropdown
     */
    function removeNotificationBadge() {
        const allIcons = document.querySelectorAll('.top-navbar .material-symbols-outlined');
        let notifIcon = null;
        for (let icon of allIcons) {
            if (icon.textContent.trim() === 'notifications') {
                notifIcon = icon;
                break;
            }
        }
        if (!notifIcon) return;
        const btnParent = notifIcon.closest('button');
        if (!btnParent) return;
        const existingBadge = btnParent.querySelector('.broadcast-notif-badge');
        const existingDropdown = document.getElementById('broadcast-notif-dropdown');
        if (existingBadge) existingBadge.remove();
        if (existingDropdown) existingDropdown.remove();
    }

    /**
     * Update the notification bell icon with badge count and dropdown
     * @param {Array} broadcasts - All broadcasts for the dropdown list
     * @param {number} unseenCount - Count of unseen broadcasts for the badge
     */
    function updateNotificationBadge(broadcasts, unseenCount) {
        // Find the notifications icon specifically in the top navbar
        const allIcons = document.querySelectorAll('.top-navbar .material-symbols-outlined');
        let notifIcon = null;
        for (let icon of allIcons) {
            if (icon.textContent.trim() === 'notifications') {
                notifIcon = icon;
                break;
            }
        }
        if (!notifIcon) return;

        const btnParent = notifIcon.closest('button');
        if (!btnParent) return;

        // Remove existing badge and dropdown
        const existingBadge = btnParent.querySelector('.broadcast-notif-badge');
        const existingDropdown = document.getElementById('broadcast-notif-dropdown');
        if (existingBadge) existingBadge.remove();
        if (existingDropdown) existingDropdown.remove();

        // Use unseenCount for the badge (default to broadcasts.length if not provided)
        const badgeCount = (typeof unseenCount !== 'undefined') ? unseenCount : broadcasts.length;

        // Only show badge if there are unseen broadcasts
        if (badgeCount > 0) {
            const badge = document.createElement('span');
            badge.className = 'broadcast-notif-badge';
            badge.textContent = badgeCount;
            badge.style.cssText = 'position:absolute;top:-4px;right:-4px;background:#dc3545;color:#fff;border-radius:50%;width:18px;height:18px;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;border:2px solid #fff;';
            btnParent.style.position = 'relative';
            btnParent.appendChild(badge);
        }

        // Create dropdown with all broadcasts
        const dropdown = document.createElement('div');
        dropdown.id = 'broadcast-notif-dropdown';
        dropdown.className = 'broadcast-notif-dropdown';
        dropdown.style.cssText = 'display:none;position:absolute;top:100%;right:0;width:360px;max-height:400px;overflow-y:auto;background:#fff;border-radius:12px;box-shadow:0 8px 32px rgba(0,0,0,0.15);z-index:1060;margin-top:8px;';

        let dropdownHtml = '<div class="p-3 border-bottom"><h6 class="fw-bold mb-0">Broadcasts (' + broadcasts.length + ')</h6></div>';
        broadcasts.forEach(function (b) {
            const icon = b.priority === 'urgent' ? 'emergency' : (b.priority === 'important' ? 'priority_high' : 'campaign');
            const bgColor = b.priority === 'urgent' ? '#fff5f5' : (b.priority === 'important' ? '#fffbe6' : '#f8f9fa');
            const borderColor = b.priority === 'urgent' ? '#dc3545' : (b.priority === 'important' ? '#ffc107' : '#dee2e6');
            dropdownHtml += '<div class="p-3 border-bottom" style="background:' + bgColor + ';border-left:3px solid ' + borderColor + ';">' +
                '<div class="d-flex justify-content-between align-items-start">' +
                '<strong class="small">' + b.sender_name + '</strong>' +
                '<small class="text-muted" style="font-size:10px;">' + new Date(b.created_at).toLocaleString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }) + '</small>' +
                '</div>' +
                '<p class="small mb-0 mt-1">' + b.message + '</p>' +
                '</div>';
        });
        dropdown.innerHTML = dropdownHtml;
        btnParent.appendChild(dropdown);

        // Toggle dropdown on click
        btnParent.addEventListener('click', function (e) {
            e.stopPropagation();
            const dd = document.getElementById('broadcast-notif-dropdown');
            if (dd) {
                dd.style.display = dd.style.display === 'none' ? 'block' : 'none';
            }
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function closeNotif(e) {
            const dd = document.getElementById('broadcast-notif-dropdown');
            if (dd && !dd.contains(e.target) && !btnParent.contains(e.target)) {
                dd.style.display = 'none';
            }
        });
    }

    /**
     * Poll for new broadcasts every 30 seconds
     */
    document.addEventListener('DOMContentLoaded', function () {
        // Check if user is logged in (broadcast-banner exists in DOM)
        if (document.getElementById('broadcast-banner')) {
            // Initial fetch after 2 seconds
            setTimeout(fetchBroadcasts, 2000);
            // Then poll every 30 seconds
            setInterval(fetchBroadcasts, 30000);
        }
    });
</script>
</body>

</html>