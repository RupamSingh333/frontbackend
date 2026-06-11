<?php
// frontend/contact.php
// index.php includes helpers.php and loads Database connection before this file.
$pageTitle = 'Contact Us';
require_once FRONTEND_DIR . '/common/header.php';
?>

    <!-- Header Banner -->
    <div class="header-banner" style="background-image: url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?auto=format&fit=crop&q=80&w=1200');">
        <div class="header-banner-content container">
            <h1 class="display-4 fw-bold mb-0">Contact Us</h1>
            <p class="lead text-primary-light mb-0 mt-2">Get in touch with our team</p>
        </div>
    </div>

    <!-- Contact Form Box -->
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="contact-box">
                    <div class="row g-5">
                        
                        <!-- Contact Form Panel -->
                        <div class="col-md-7 border-end-md">
                            <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-paper-plane text-primary me-2"></i>Send an Enquiry</h4>
                            <form id="contactForm" action="<?= BASE_URL ?>submit-contact" method="POST">
                                <?= csrf_field() ?>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted small fw-medium">Your Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control px-3 py-2" required placeholder="John Doe">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted small fw-medium">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control px-3 py-2" required placeholder="john@example.com">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted small fw-medium">Mobile Number</label>
                                        <input type="tel" name="mobile" class="form-control px-3 py-2" placeholder="e.g. 123-456-7890">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted small fw-medium">Subject</label>
                                        <input type="text" name="subject" class="form-control px-3 py-2" placeholder="e.g. Partnership Opportunity">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label text-muted small fw-medium">Message Details <span class="text-danger">*</span></label>
                                    <textarea name="message" class="form-control px-3 py-2" rows="5" required placeholder="Tell us what you need help with..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 border-0 bg-primary-gradient shadow-sm">
                                    <span class="spinner-border spinner-border-sm d-none me-2" role="status"></span>
                                    <i class="fas fa-paper-plane me-2"></i>Submit Enquiry
                                </button>
                            </form>
                        </div>

                        <!-- Direct Contacts Panel -->
                        <div class="col-md-5">
                            <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-location-dot text-primary me-2"></i>Reach Us Directly</h4>
                            <p class="text-secondary small mb-4">Have questions? We are here to help. Feel free to contact us via the details below.</p>
                            
                            <ul class="list-unstyled lh-lg">
                                <?php if(!empty($settings['phone'])): ?>
                                    <li class="mb-3 d-flex align-items-start">
                                        <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px; flex-shrink: 0;"><i class="fas fa-phone"></i></div>
                                        <div>
                                            <strong class="d-block text-dark">Phone Number:</strong>
                                            <span class="text-muted small"><?= sanitize($settings['phone']) ?></span>
                                        </div>
                                    </li>
                                <?php endif; ?>
                                
                                <?php if(!empty($settings['email'])): ?>
                                    <li class="mb-3 d-flex align-items-start">
                                        <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px; flex-shrink: 0;"><i class="fas fa-envelope"></i></div>
                                        <div>
                                            <strong class="d-block text-dark">Email Address:</strong>
                                            <span class="text-muted small"><a href="mailto:<?= sanitize($settings['email']) ?>"><?= sanitize($settings['email']) ?></a></span>
                                        </div>
                                    </li>
                                <?php endif; ?>

                                <?php if(!empty($settings['address'])): ?>
                                    <li class="mb-3 d-flex align-items-start">
                                        <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px; flex-shrink: 0;"><i class="fas fa-location-pin"></i></div>
                                        <div>
                                            <strong class="d-block text-dark">Office Location:</strong>
                                            <span class="text-muted small"><?= sanitize($settings['address']) ?></span>
                                        </div>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php require_once FRONTEND_DIR . '/common/footer.php'; ?>

<!-- Contact Form AJAX Submission Script -->
<script>
$(document).ready(function() {
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const btn = form.find('button[type="submit"]');
        const spinner = btn.find('.spinner-border');

        btn.prop('disabled', true);
        spinner.removeClass('d-none');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Enquiry Received',
                        text: response.message,
                        confirmButtonColor: '#4f46e5'
                    }).then(() => {
                        form[0].reset();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Submission Failed',
                        text: response.message,
                        confirmButtonColor: '#ef4444'
                    });
                }
                btn.prop('disabled', false);
                spinner.addClass('d-none');
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.',
                    confirmButtonColor: '#ef4444'
                });
                btn.prop('disabled', false);
                spinner.addClass('d-none');
            }
        });
    });
});
</script>
