<?php
// views/admin/pages/edit.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-pen text-primary me-2"></i>Edit Page</h3>
    <a href="<?= BASE_URL ?>admin/pages" class="btn btn-outline-secondary px-3 rounded-3 border-0 bg-white shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<form id="editPageForm" action="<?= BASE_URL ?>admin/pages/update" method="POST">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $page['id'] ?>">
    
    <div class="row">
        <!-- Main page content editor card -->
        <div class="col-lg-8 mb-4">
            <div class="admin-card border-0 shadow-sm">
                <div class="card-header-admin border-0">
                    <h5 class="card-title mb-0 fw-bold text-secondary">Page Content</h5>
                </div>
                <div class="card-body-admin p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Page Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="page_title" class="form-control px-3 py-2" required value="<?= sanitize($page['title']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">URL Slug path</label>
                        <input type="text" name="slug" id="page_slug" class="form-control px-3 py-2" value="<?= sanitize($page['slug']) ?>">
                        <span class="text-muted small" style="font-size: 0.75rem;">Slugs are case-insensitive. Must be unique. Reserved terms are ignored.</span>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label text-muted small fw-medium mb-0">Page Content <span class="text-danger">*</span></label>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="toggle_editor">
                                <label class="form-check-label text-muted small fw-medium" for="toggle_editor">Edit as Raw HTML Code</label>
                            </div>
                        </div>
                        <textarea name="content" id="page_content" class="form-control px-3 py-2" rows="12"><?= sanitize($page['content'] ?: '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar settings card (Banner, SEO, and Status) -->
        <div class="col-lg-4 mb-4">
            <!-- Header layout settings -->
            <div class="admin-card border-0 shadow-sm mb-4">
                <div class="card-header-admin border-0">
                    <h5 class="card-title mb-0 fw-bold text-secondary">Page Header settings</h5>
                </div>
                <div class="card-body-admin p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Header Banner Image</label>
                        <div class="input-group">
                            <input type="text" name="banner_image" id="page-banner-image" class="form-control px-3 py-2 text-truncate" value="<?= sanitize($page['banner_image'] ?? '') ?>" readonly style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">
                            <button class="btn btn-outline-primary px-3" type="button" id="select-image-btn" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                <i class="fas fa-image"></i>
                            </button>
                        </div>
                        <div class="mt-2">
                            <img id="page-banner-preview" src="<?= !empty($page['banner_image']) ? UPLOAD_URL . sanitize($page['banner_image']) : '' ?>" class="img-thumbnail <?= empty($page['banner_image']) ? 'd-none' : '' ?>" style="max-height: 100px; width: 100%; object-fit: cover;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Status</label>
                        <select name="status" class="form-select px-3 py-2">
                            <option value="active" <?= $page['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $page['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- SEO metadata details -->
            <div class="admin-card border-0 shadow-sm">
                <div class="card-header-admin border-0">
                    <h5 class="card-title mb-0 fw-bold text-secondary">SEO Metadata</h5>
                </div>
                <div class="card-body-admin p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control px-3 py-2" value="<?= sanitize($page['meta_title'] ?: '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Meta Keywords</label>
                        <input type="text" name="meta_keywords" class="form-control px-3 py-2" value="<?= sanitize($page['meta_keywords'] ?: '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Meta Description</label>
                        <textarea name="meta_description" class="form-control px-3 py-2" rows="3"><?= sanitize($page['meta_description'] ?: '') ?></textarea>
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
    let pageEditor = null;
    
    function initCKEditor() {
        if (window.ClassicEditor) {
            ClassicEditor.create(document.querySelector('#page_content'), {
                toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo']
            }).then(editor => {
                pageEditor = editor;
            }).catch(error => {
                console.error(error);
            });
        }
    }

    // Initialize CKEditor initially
    initCKEditor();

    // Toggle editor view type (CKEditor vs Raw Textarea)
    $('#toggle_editor').on('change', function() {
        if ($(this).is(':checked')) {
            // Save data from CKEditor back to textarea, then destroy instance
            if (pageEditor) {
                $('#page_content').val(pageEditor.getData());
                pageEditor.destroy().then(() => {
                    pageEditor = null;
                });
            }
        } else {
            // Re-initialize CKEditor
            initCKEditor();
        }
    });

    // 2. Setup banner image selector target
    initMediaSelector('#select-image-btn', '#page-banner-image', '#page-banner-preview');

    // 3. Auto slug generation
    $('#page_title').on('keyup', function() {
        const title = $(this).val();
        const slug = title.toLowerCase()
            .replace(/[^a-z0-9 -]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        $('#page_slug').val(slug);
    });

    // 4. AJAX submit post form
    $('#editPageForm').on('submit', function(e) {
        e.preventDefault();
        
        // Sync active editor content prior to AJAX serialize
        if (pageEditor) {
            $('#page_content').val(pageEditor.getData());
        }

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
                        title: 'Page Updated',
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
                let errMsg = 'Failed to update page details.';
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
