<?php
// views/admin/categories/create.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-plus text-primary me-2"></i>Add Category</h3>
    <a href="<?= BASE_URL ?>admin/categories" class="btn btn-outline-secondary px-3 rounded-3 border-0 bg-white shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card border-0 shadow-sm">
            <div class="card-header-admin border-0">
                <h5 class="card-title mb-0 fw-bold text-secondary">Category Details</h5>
            </div>
            
            <div class="card-body-admin p-4">
                <form id="addCategoryForm" action="<?= BASE_URL ?>admin/categories/store" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Category Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="category_name" class="form-control px-3 py-2" required placeholder="e.g. Electronics, Fashion">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">SEO Friendly Slug</label>
                            <input type="text" name="slug" id="category_slug" class="form-control px-3 py-2" placeholder="e.g. electronics (auto-generated)">
                            <span class="text-muted small" style="font-size: 0.75rem;">Slugs are used in URL paths. Only alphanumeric characters and hyphens allowed.</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Category Icon / Image</label>
                        <div class="input-group">
                            <input type="text" name="image" id="category-image" class="form-control px-3 py-2" placeholder="Select image from library..." readonly style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">
                            <button class="btn btn-outline-primary px-3" type="button" id="select-image-btn" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                <i class="fas fa-image me-1"></i> Media Library
                            </button>
                        </div>
                        <div class="mt-2">
                            <img id="category-preview" class="img-thumbnail d-none" style="max-height: 80px; max-width: 80px; object-fit: contain;">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Status</label>
                            <select name="status" class="form-select px-3 py-2">
                                <option value="active" selected>Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <button type="reset" class="btn btn-secondary px-4 py-2 border-0 rounded-3">Reset</button>
                        <button type="submit" class="btn btn-primary px-4 py-2 border-0 rounded-3 bg-primary-gradient">
                            <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                            Save Category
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
    initMediaSelector('#select-image-btn', '#category-image', '#category-preview');

    // Auto-generate slug from name input
    $('#category_name').on('keyup', function() {
        const title = $(this).val();
        // slugify locally
        const slug = title.toLowerCase()
            .replace(/[^a-z0-9 -]/g, '') // remove invalid chars
            .replace(/\s+/g, '-')       // replace spaces with -
            .replace(/-+/g, '-');       // replace multiple - with single -
        $('#category_slug').val(slug);
    });

    $('#addCategoryForm').on('submit', function(e) {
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
                        title: 'Category Created',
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
                let errMsg = 'Failed to create category.';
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
