<?php
// views/admin/settings.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-sliders-h text-primary me-2"></i>Website Settings</h3>
    <button type="submit" form="settingsForm" class="btn btn-primary px-4 rounded-3 border-0 bg-primary-gradient shadow-sm">
        <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
        <i class="fas fa-save me-1"></i> Save Configurations
    </button>
</div>

<form id="settingsForm" action="<?= BASE_URL ?>admin/settings/update" method="POST">
    <?= csrf_field() ?>
    
    <div class="row">
        <!-- 1. General & Brand Settings -->
        <div class="col-lg-6 mb-4">
            <div class="admin-card border-0 shadow-sm h-100">
                <div class="card-header-admin border-0">
                    <h5 class="card-title mb-0 fw-bold text-secondary">General & Branding</h5>
                </div>
                <div class="card-body-admin p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Website Name <span class="text-danger">*</span></label>
                        <input type="text" name="website_name" class="form-control px-3 py-2" required value="<?= sanitize($settings['website_name'] ?? '') ?>">
                    </div>

                    <!-- Logo Selector -->
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Website Logo</label>
                        <div class="input-group">
                            <input type="text" name="logo" id="settings-logo" class="form-control px-3 py-2" value="<?= sanitize($settings['logo'] ?? '') ?>" readonly placeholder="Select logo...">
                            <button class="btn btn-outline-primary px-3" type="button" id="select-logo-btn">
                                <i class="fas fa-image me-1"></i> Media Library
                            </button>
                        </div>
                        <div class="mt-2">
                            <img id="logo-preview" src="<?= !empty($settings['logo']) ? UPLOAD_URL . $settings['logo'] : '' ?>" class="img-thumbnail <?= empty($settings['logo']) ? 'd-none' : '' ?>" style="max-height: 60px; object-fit: contain;">
                        </div>
                    </div>

                    <!-- Favicon Selector -->
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Favicon Icon</label>
                        <div class="input-group">
                            <input type="text" name="favicon" id="settings-favicon" class="form-control px-3 py-2" value="<?= sanitize($settings['favicon'] ?? '') ?>" readonly placeholder="Select favicon...">
                            <button class="btn btn-outline-primary px-3" type="button" id="select-favicon-btn">
                                <i class="fas fa-image me-1"></i> Media Library
                            </button>
                        </div>
                        <div class="mt-2">
                            <img id="favicon-preview" src="<?= !empty($settings['favicon']) ? UPLOAD_URL . $settings['favicon'] : '' ?>" class="img-thumbnail <?= empty($settings['favicon']) ? 'd-none' : '' ?>" style="max-height: 32px; object-fit: contain;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Footer Copy Text</label>
                        <input type="text" name="copyright_text" class="form-control px-3 py-2" value="<?= sanitize($settings['copyright_text'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Footer Content / Bio Info</label>
                        <textarea name="footer_content" class="form-control px-3 py-2" rows="3"><?= sanitize($settings['footer_content'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Contact Informations -->
        <div class="col-lg-6 mb-4">
            <div class="admin-card border-0 shadow-sm h-100">
                <div class="card-header-admin border-0">
                    <h5 class="card-title mb-0 fw-bold text-secondary">Contact Details</h5>
                </div>
                <div class="card-body-admin p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Contact Email Address</label>
                        <input type="email" name="email" class="form-control px-3 py-2" value="<?= sanitize($settings['email'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Phone Number</label>
                        <input type="text" name="phone" class="form-control px-3 py-2" value="<?= sanitize($settings['phone'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Office Address</label>
                        <textarea name="address" class="form-control px-3 py-2" rows="3"><?= sanitize($settings['address'] ?? '') ?></textarea>
                    </div>

                    <!-- Integration Analytics Codes -->
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Google Analytics Code (or header tracking scripts)</label>
                        <textarea name="google_analytics_code" class="form-control px-3 py-2 text-monospace" rows="4" style="font-family: monospace; font-size: 0.8rem;" placeholder="<!-- Global site tag (gtag.js) --> ..."><?= sanitize($settings['google_analytics_code'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- 3. Social Media URLs -->
        <div class="col-lg-6 mb-4">
            <div class="admin-card border-0 shadow-sm h-100">
                <div class="card-header-admin border-0">
                    <h5 class="card-title mb-0 fw-bold text-secondary">Social Profiles Links</h5>
                </div>
                <div class="card-body-admin p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium"><i class="fab fa-facebook text-primary me-2"></i>Facebook Page URL</label>
                        <input type="url" name="facebook_url" class="form-control px-3 py-2" value="<?= sanitize($settings['facebook_url'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium"><i class="fab fa-instagram text-danger me-2"></i>Instagram Account URL</label>
                        <input type="url" name="instagram_url" class="form-control px-3 py-2" value="<?= sanitize($settings['instagram_url'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium"><i class="fab fa-linkedin text-info me-2"></i>LinkedIn Company URL</label>
                        <input type="url" name="linkedin_url" class="form-control px-3 py-2" value="<?= sanitize($settings['linkedin_url'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium"><i class="fab fa-youtube text-danger me-2"></i>YouTube Channel URL</label>
                        <input type="url" name="youtube_url" class="form-control px-3 py-2" value="<?= sanitize($settings['youtube_url'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Default SEO tags -->
        <div class="col-lg-6 mb-4">
            <div class="admin-card border-0 shadow-sm h-100">
                <div class="card-header-admin border-0">
                    <h5 class="card-title mb-0 fw-bold text-secondary">Default SEO Optimization</h5>
                </div>
                <div class="card-body-admin p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Default Meta Title</label>
                        <input type="text" name="meta_title" class="form-control px-3 py-2" value="<?= sanitize($settings['meta_title'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Default Meta Keywords</label>
                        <input type="text" name="meta_keywords" class="form-control px-3 py-2" value="<?= sanitize($settings['meta_keywords'] ?? '') ?>" placeholder="e.g. keywords, separated, by, commas">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Default Meta Description</label>
                        <textarea name="meta_description" class="form-control px-3 py-2" rows="4"><?= sanitize($settings['meta_description'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Include centralized Media Manager Modal Popup -->
<?php require_once VIEWS_DIR . '/admin/media/popup.php'; ?>

<script>
$(document).ready(function() {
    // Map buttons to target fields
    initMediaSelector('#select-logo-btn', '#settings-logo', '#logo-preview');
    initMediaSelector('#select-favicon-btn', '#settings-favicon', '#favicon-preview');

    $('#settingsForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const btn = $('button[form="settingsForm"]');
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
                        title: 'Settings Saved',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message,
                        confirmButtonColor: '#ef4444'
                    });
                }
                btn.prop('disabled', false);
                spinner.addClass('d-none');
            },
            error: function(xhr) {
                let errMsg = 'Failed to save settings configurations.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errMsg,
                    confirmButtonColor: '#ef4444'
                });
                btn.prop('disabled', false);
                spinner.addClass('d-none');
            }
        });
    });
});
</script>
