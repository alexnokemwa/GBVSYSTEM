<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>
<?php
/**
 * nav  inclusion.
 */
renderpublicNav();
?>
<?php if (!empty($success_message_id)): ?>
    <div class="modal fade show" tabindex="-1" style="display: block; background: rgba(0,0,0,0.6);" id="successModal"
        aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4 shadow-lg border-0" style="border-radius: 12px;"
                id="printableSuccessArea">
                <div class="modal-body">
                    <div class="mb-3">
                        <span class="material-symbols-outlined text-success" style="font-size: 64px;">check_circle</span>
                    </div>
                    <h2 class="fw-bold mb-3"><?= __('msg_sent_success', 'Message Sent Successfully') ?></h2>
                    <p class="fs-5 text-dark mb-1">
                        <?= __('thank_you', 'Thank you') ?>, <strong><?= htmlspecialchars($sender_name) ?></strong>.
                    </p>
                    <p class="text-muted mb-4">
                        <?= __('msg_received_securely', 'Your message has been received securely. Our support team will review it soon.') ?>
                    </p>

                    <div class="bg-light p-3 rounded-3 mb-4 border">
                        <span
                            class="d-block small text-muted text-uppercase fw-bold mb-1"><?= __('msg_reference', 'Message Reference') ?></span>
                        <span class="fs-4 fw-bold text-primary"
                            style="letter-spacing: 1px;"><?= htmlspecialchars($success_message_id) ?></span>
                    </div>

                    <p class="small text-danger mb-4 mx-3">
                        <span class="fw-bold"><?= __('important', 'Important') ?>:</span>
                        <?= __('keep_ref_number', 'Keep this reference number if you may need help following up on your message later.') ?>
                    </p>

                    <div class="d-flex justify-content-center gap-2 flex-wrap no-print-btns">
                        <button type="button" id="printBtn"
                            class="btn btn-outline-primary btn-sm px-3 py-1 fw-bold d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined">download</span> <?= __('print', 'Print') ?>
                        </button>
                        <a href="<?= ROOT ?>/contactus"
                            class="btn btn-outline-primary px-4 py-2 fw-bold d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">mail</span>
                            <?= __('send_another', 'Send Another Message') ?>
                        </a>
                        <a href="<?= ROOT ?>" class="btn btn-primary px-4 py-2 fw-bold d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">home</span> <?= __('return_home', 'Return to Home') ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden !important;
            }

            #printableSuccessArea,
            #printableSuccessArea * {
                visibility: visible !important;
            }

            #printableSuccessArea {
                position: absolute;
                z-index: 9999;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 40px;
                background: white !important;
                box-shadow: none !important;
            }

            #printableSuccessArea .modal-content {
                border: none !important;
                box-shadow: none !important;
            }

            .no-print-btns,
            #printableSuccessArea .no-print-btns {
                display: none !important;
            }
        }
    </style>
    <script>
        document.getElementById('printBtn').addEventListener('click', function () {
            window.print();
        });
    </script>
<?php endif; ?>
<!-- Hero Section -->
<main class="container-xl py-5">
    <div class="row justify-content-center mb-5">
        <div class="col-lg-8 text-center">
            <h1 class="display-4 fw-extrabold mb-4"><?= __('contact_us', 'Contact Us') ?></h1>
            <p class="lead text-muted fw-light px-md-5">
                <?= __('contact_desc', 'We are here to listen and support you safely and confidentially. Your voice matters in this digital sanctuary.') ?>
            </p>
        </div>
    </div>
    <!-- Main Content -->
    <div class="row g-4 align-items-start">
        <!-- Left Side: Contact Information -->
        <div class="col-lg-5">
            <div class="card p-4 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box">
                            <span class="material-symbols-outlined">support_agent</span>
                        </div>
                        <h3 class="h4 fw-bold m-0"><?= __('get_in_touch', 'Get in Touch') ?></h3>
                    </div>
                    <div class="mb-4">
                        <label
                            class="text-uppercase small fw-bold text-muted d-block mb-1"><?= __('emergency_helpline', 'Emergency Helpline') ?></label>
                        <div class="d-flex align-items-center">
                            <span class="material-symbols-outlined text-success me-2">call</span>
                            <span class="h3 fw-bold text-success mb-0">1195</span>
                        </div>
                        <p class="text-muted small"><?= __('toll_free_24_7', 'Toll-free, 24/7 service') ?></p>
                    </div>
                    <div class="mb-4">
                        <label
                            class="text-uppercase small fw-bold text-muted d-block mb-1"><?= __('email_address', 'Email Address') ?></label>
                        <div class="d-flex align-items-center">
                            <span class="material-symbols-outlined text-success me-2">mail</span>
                            <span class="fw-medium">help@gbvkenya.org</span>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label
                            class="text-uppercase small fw-bold text-muted d-block mb-1"><?= __('availability', 'Availability') ?></label>
                        <div class="d-flex align-items-center">
                            <span class="material-symbols-outlined text-success me-2">schedule</span>
                            <span
                                class="fw-medium"><?= __('available_24_7', 'Available 24 hours, 7 days a week') ?></span>
                        </div>
                    </div>
                    <div class="bg-light p-3 rounded-3 mt-4 border-start border-success border-4">
                        <div class="d-flex">
                            <span class="material-symbols-outlined text-success me-2">encrypted</span>
                            <p class="small mb-0 text-dark">
                                <?= __('confidentiality_protocols', 'Your communication with us is protected by <strong>strict confidentiality protocols</strong>. We use end-to-end encryption for all digital messages.') ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Right Side: Contact Form -->
        <div class="col-lg-7">
            <div class="card p-4 p-md-5">
                <form method="post">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold"><?= __('full_name', 'Full Name') ?></label>
                            <input value="<?= old_value('name') ?>" name="name" id="nameinput" class="form-control"
                                placeholder="<?= __('your_name_placeholder', 'Your name') ?>" type="text" />
                            <div class="text-danger"> <?= $contactus->getError('name') ?></div>
                            <div class="invalid-feedback">Please enter your name</div>
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"><?= __('phone_number', 'Phone Number') ?></label>
                            <input value="<?= old_value('phone_number') ?>" name="phone_number" id="phoneinput"
                                class="form-control"
                                placeholder="<?= __('phone_number_placeholder', '07--- --- ---') ?>" type="tel" />
                            <div class="text-danger"> <?= $contactus->getError('phone_number') ?></div>
                            <div class="invalid-feedback">Please enter a valid phone number</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label
                            class="form-label small fw-semibold"><?= __('email_optional', 'Email Address (Optional)') ?></label>
                        <input value="<?= old_value('email') ?>" name="email" id="emailinput" class="form-control"
                            placeholder="<?= __('email_placeholder', 'email@example.com') ?>" type="email" />
                        <div class="text-danger"> <?= $contactus->getError('email') ?></div>
                        <div class="invalid-feedback">Please enter a valid email address</div>
                    </div>
                    <div class="mb-3">
                        <label
                            class="form-label small fw-semibold"><?= __('how_can_help', 'How can we help?') ?></label>
                        <select value="<?= old_value('subject') ?>" name="subject" class="form-select" required>
                            <option value="" disabled <?= old_value('subject') == '' ? 'selected' : '' ?>>
                                <?= __('how_can_help', 'How can we help?') ?>
                            </option>
                            <option value="General Inquiry" <?= old_value('subject') == 'General Inquiry' ? 'selected' : '' ?>>
                                <?= __('general_inquiry', 'General Inquiry') ?>
                            </option>
                            <option value="Technical Issue" <?= old_value('subject') == 'Technical Issue' ? 'selected' : '' ?>>
                                <?= __('technical_issue', 'Technical Issue') ?>
                            </option>
                            <option value="Feedback" <?= old_value('subject') == 'Feedback' ? 'selected' : '' ?>>
                                <?= __('feedback', 'Feedback') ?>
                            </option>
                            <option value="Other Support" <?= old_value('subject') == 'Other Support' ? 'selected' : '' ?>>
                                <?= __('other_support', 'Other Support') ?>
                            </option>
                        </select>
                        <div class="text-danger" id="subjectError">
                            <?= $contactus->getError('subject') ?>
                        </div>
                        <div class="invalid-feedback">Please select a subject</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold"><?= __('your_message', 'Your Message') ?></label>
                        <textarea value="<?= old_value("message") ?>" name="message" id="messageinput"
                            class="form-control"
                            placeholder="<?= __('tell_us_how', 'Tell us how we can support you...') ?>"
                            rows="5"><?= old_value("message") ?></textarea>
                        <div class="text-danger"> <?= $contactus->getError('message') ?></div>
                        <div class="invalid-feedback">Please enter your message</div>
                    </div>
                    <div class="d-grid d-md-flex gap-3 mb-4">
                        <button
                            class="btn btn-success btn-lg flex-grow-1 rounded-pill fw-bold d-flex align-items-center justify-content-center gap-2"
                            type="submit">
                            <span class="material-symbols-outlined">send</span>
                            <?= __('send_message', 'Send Message') ?>
                        </button>

                    </div>
                    <p class="text-center small text-muted fst-italic mb-0">
                        <span class="material-symbols-outlined fs-6 text-success me-1">verified_user</span>
                        <?= __('strict_confidentiality', 'All messages are treated with strict confidentiality and respect.') ?>
                    </p>
                </form>
            </div>
        </div>
    </div>
</main>
<?php
/**
 *footer inclusion.
 */
renderpublicFooter();
?>