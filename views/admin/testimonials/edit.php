<?php
// views/admin/testimonials/edit.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-pen text-primary me-2"></i>Edit Testimonial</h3>
    <a href="<?= BASE_URL ?>admin/testimonials" class="btn btn-outline-secondary px-3 rounded-3 border-0 bg-white shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card border-0 shadow-sm">
            <div class="card-header-admin border-0">
                <h5 class="card-title mb-0 fw-bold text-secondary">Modify Testimonial Details</h5>
            </div>
            
            <div class="card-body-admin p-4">
                <form id="editTestimonialForm" action="<?= BASE_URL ?>admin/testimonials/update" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $testimonial['id'] ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control px-3 py-2" required value="<?= sanitize($testimonial['name']) ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Rating Score <span class="text-danger">*</span></label>
                            <select name="rating" class="form-select px-3 py-2" required>
                                <option value="5" <?= $testimonial['rating'] == 5 ? 'selected' : '' ?>>5 Stars (Excellent)</option>
                                <option value="4" <?= $testimonial['rating'] == 4 ? 'selected' : '' ?>>4 Stars (Good)</option>
                                <option value="3" <?= $testimonial['rating'] == 3 ? 'selected' : '' ?>>3 Stars (Average)</option>
                                <option value="2" <?= $testimonial['rating'] == 2 ? 'selected' : '' ?>>2 Stars (Fair)</option>
                                <option value="1" <?= $testimonial['rating'] == 1 ? 'selected' : '' ?>>1 Star (Poor)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Designation</label>
                            <input type="text" name="designation" class="form-control px-3 py-2" value="<?= sanitize($testimonial['designation'] ?: '') ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Company Name</label>
                            <input type="text" name="company" class="form-control px-3 py-2" value="<?= sanitize($testimonial['company'] ?: '') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Message / Review Content <span class="text-danger">*</span></label>
                        <textarea name="message" class="form-control px-3 py-2" rows="4" required><?= sanitize($testimonial['message']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Customer Image / Profile Avatar</label>
                        <div class="input-group">
                            <input type="text" name="image" id="testimonial-image" class="form-control px-3 py-2" value="<?= sanitize($testimonial['image'] ?? '') ?>" readonly style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">
                            <button class="btn btn-outline-primary px-3" type="button" id="select-image-btn" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                <i class="fas fa-image me-1"></i> Media Library
                            </button>
                        </div>
                        <div class="mt-2">
                            <img id="testimonial-preview" src="<?= !empty($testimonial['image']) ? UPLOAD_URL . sanitize($testimonial['image']) : '' ?>" class="img-thumbnail rounded-circle <?= empty($testimonial['image']) ? 'd-none' : '' ?>" style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Status</label>
                            <select name="status" class="form-select px-3 py-2">
                                <option value="active" <?= $testimonial['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $testimonial['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <a href="<?= BASE_URL ?>admin/testimonials" class="btn btn-secondary px-4 py-2 border-0 rounded-3">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 py-2 border-0 rounded-3 bg-primary-gradient">
                            <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                            Save Changes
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
    initMediaSelector('#select-image-btn', '#testimonial-image', '#testimonial-preview');

    $('#editTestimonialForm').on('submit', function(e) {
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
                        title: 'Testimonial Saved',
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
                let errMsg = 'Failed to update testimonial.';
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
