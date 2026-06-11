<?php
// views/admin/blogs/edit.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-pen text-primary me-2"></i>Edit Blog Post</h3>
    <a href="<?= BASE_URL ?>admin/blogs" class="btn btn-outline-secondary px-3 rounded-3 border-0 bg-white shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<form id="editBlogForm" action="<?= BASE_URL ?>admin/blogs/update" method="POST">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $blog['id'] ?>">
    
    <div class="row">
        <!-- Main blog content card -->
        <div class="col-lg-8 mb-4">
            <div class="admin-card border-0 shadow-sm">
                <div class="card-header-admin border-0">
                    <h5 class="card-title mb-0 fw-bold text-secondary">Article Details</h5>
                </div>
                <div class="card-body-admin p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Post Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="blog_title" class="form-control px-3 py-2" required value="<?= sanitize($blog['title']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">SEO URL Slug</label>
                        <input type="text" name="slug" id="blog_slug" class="form-control px-3 py-2" value="<?= sanitize($blog['slug']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Short Summary / Excerpt</label>
                        <textarea name="short_description" class="form-control px-3 py-2" rows="2"><?= sanitize($blog['short_description'] ?: '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Full Article Content</label>
                        <textarea name="description" id="blog_description" class="form-control px-3 py-2" rows="10"><?= sanitize($blog['description'] ?: '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar options card (Image, Meta details, and Status) -->
        <div class="col-lg-4 mb-4">
            <!-- Publishing parameters -->
            <div class="admin-card border-0 shadow-sm mb-4">
                <div class="card-header-admin border-0">
                    <h5 class="card-title mb-0 fw-bold text-secondary">Publishing Options</h5>
                </div>
                <div class="card-body-admin p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Featured Image <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" name="featured_image" id="blog-image" class="form-control px-3 py-2 text-truncate" value="<?= sanitize($blog['featured_image']) ?>" readonly required style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">
                            <button class="btn btn-outline-primary px-3" type="button" id="select-image-btn" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                <i class="fas fa-image"></i>
                            </button>
                        </div>
                        <div class="mt-2">
                            <img id="blog-preview" src="<?= UPLOAD_URL . sanitize($blog['featured_image']) ?>" class="img-thumbnail" style="max-height: 100px; width: 100%; object-fit: cover;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Status</label>
                        <select name="status" class="form-select px-3 py-2">
                            <option value="active" <?= $blog['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $blog['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- SEO Optimization metadata tags -->
            <div class="admin-card border-0 shadow-sm">
                <div class="card-header-admin border-0">
                    <h5 class="card-title mb-0 fw-bold text-secondary">SEO Meta Info</h5>
                </div>
                <div class="card-body-admin p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control px-3 py-2" value="<?= sanitize($blog['meta_title'] ?: '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Meta Keywords</label>
                        <input type="text" name="meta_keywords" class="form-control px-3 py-2" value="<?= sanitize($blog['meta_keywords'] ?: '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Meta Description</label>
                        <textarea name="meta_description" class="form-control px-3 py-2" rows="3"><?= sanitize($blog['meta_description'] ?: '') ?></textarea>
                    </div>
                </div>
            </div>
            
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary btn-lg py-2.5 rounded-3 border-0 bg-primary-gradient shadow">
                    <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                    <i class="fas fa-floppy-disk me-2"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</form>

<!-- Include centralized Media Manager Modal Popup -->
<?php require_once VIEWS_DIR . '/admin/media/popup.php'; ?>

<script>
$(document).ready(function() {
    // 1. Setup CKEditor for Description text area
    if (window.ClassicEditor) {
        ClassicEditor.create(document.querySelector('#blog_description'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo']
        }).catch(error => {
            console.error(error);
        });
    }

    // 2. Setup cover image selector target
    initMediaSelector('#select-image-btn', '#blog-image', '#blog-preview');

    // 3. Auto slug generation
    $('#blog_title').on('keyup', function() {
        const title = $(this).val();
        const slug = title.toLowerCase()
            .replace(/[^a-z0-9 -]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        $('#blog_slug').val(slug);
    });

    // 4. AJAX submit post form
    $('#editBlogForm').on('submit', function(e) {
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
                        title: 'Blog Updated',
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
                let errMsg = 'Failed to update blog post.';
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
