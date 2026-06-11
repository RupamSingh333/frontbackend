<?php
// views/admin/banners/create.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-plus text-primary me-2"></i>Add Banner</h3>
    <a href="<?= BASE_URL ?>admin/banners" class="btn btn-outline-secondary px-3 rounded-3 border-0 bg-white shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card border-0 shadow-sm">
            <div class="card-header-admin border-0">
                <h5 class="card-title mb-0 fw-bold text-secondary">Banner Details</h5>
            </div>
            
            <div class="card-body-admin p-4">
                <form id="addBannerForm" action="<?= BASE_URL ?>admin/banners/store" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Banner Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control px-3 py-2" required placeholder="Enter banner main title">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Banner Subtitle</label>
                            <input type="text" name="subtitle" class="form-control px-3 py-2" placeholder="Enter banner subtitle">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Description</label>
                        <textarea name="description" class="form-control px-3 py-2" rows="3" placeholder="Enter short description"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Banner Image <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" name="image" id="banner-image" class="form-control px-3 py-2" placeholder="Select image from library..." readonly required style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">
                            <button class="btn btn-outline-primary px-3" type="button" id="select-image-btn" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                <i class="fas fa-image me-1"></i> Choose from Media
                            </button>
                        </div>
                        <div class="mt-2">
                            <img id="banner-preview" class="img-thumbnail d-none" style="max-height: 120px; object-fit: contain;">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Button Text</label>
                            <input type="text" name="button_text" class="form-control px-3 py-2" placeholder="e.g. Read More">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Button Link URL</label>
                            <input type="text" name="button_url" class="form-control px-3 py-2" placeholder="e.g. https://domain.com/about-us">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control px-3 py-2" value="0" min="0">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Status</label>
                            <select name="status" class="form-select px-3 py-2">
                                <option value="active" selected>Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <button type="reset" class="btn btn-secondary px-4 py-2 border-0 rounded-3">Reset Form</button>
                        <button type="submit" class="btn btn-primary px-4 py-2 border-0 rounded-3 bg-primary-gradient">
                            <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                            Save Banner
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Include centralized Media Manager Modal Popup -->
<?php require_once VIEWS_DIR . '/admin/media/popup.php'; ?>

<script>
$(document).ready(function() {
    // Connect selector targets to popups
    initMediaSelector('#select-image-btn', '#banner-image', '#banner-preview');

    $('#addBannerForm').on('submit', function(e) {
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
                        title: 'Banner Added',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = response.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message,
                        confirmButtonColor: '#ef4444'
                    });
                    btn.prop('disabled', false);
                    spinner.addClass('d-none');
                }
            },
            error: function(xhr) {
                let errMsg = 'Failed to create banner.';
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
