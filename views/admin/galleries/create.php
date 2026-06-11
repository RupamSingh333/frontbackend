<?php
// views/admin/galleries/create.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-plus text-primary me-2"></i>Add Gallery Images</h3>
    <a href="<?= BASE_URL ?>admin/galleries" class="btn btn-outline-secondary px-3 rounded-3 border-0 bg-white shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card border-0 shadow-sm">
            <div class="card-header-admin border-0 pb-0">
                <ul class="nav nav-tabs border-bottom-0" id="uploadModeTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold px-3 py-2" id="single-upload-tab" data-bs-toggle="tab" data-bs-target="#single-pane" type="button" role="tab">
                            <i class="fas fa-image me-1"></i> Single Select
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-3 py-2" id="multiple-upload-tab" data-bs-toggle="tab" data-bs-target="#multiple-pane" type="button" role="tab">
                            <i class="fas fa-images me-1"></i> Bulk Upload Files
                        </button>
                    </li>
                </ul>
            </div>
            
            <div class="card-body-admin p-4">
                <form id="galleryForm" action="<?= BASE_URL ?>admin/galleries/store" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="upload_type" id="upload_type" value="single">

                    <!-- Shared Category and Status -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Gallery Category <span class="text-danger">*</span></label>
                            <input type="text" name="category" class="form-control px-3 py-2" required value="General" placeholder="e.g. Events, Infrastructure">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Status</label>
                            <select name="status" class="form-select px-3 py-2">
                                <option value="active" selected>Active (Visible)</option>
                                <option value="inactive">Inactive (Hidden)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tab content panes -->
                    <div class="tab-content" id="modePanesContent">
                        
                        <!-- 1. Single Select Pane -->
                        <div class="tab-pane fade show active" id="single-pane" role="tabpanel">
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-medium">Image Title</label>
                                <input type="text" name="title" class="form-control px-3 py-2" placeholder="Leave empty to use file name">
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label text-muted small fw-medium">Gallery Image <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" name="image" id="gallery-image" class="form-control px-3 py-2" readonly placeholder="Select image from library..." style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">
                                    <button class="btn btn-outline-primary px-3" type="button" id="select-image-btn" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                        <i class="fas fa-image me-1"></i> Media Library
                                    </button>
                                </div>
                                <div class="mt-2">
                                    <img id="gallery-preview" class="img-thumbnail d-none" style="max-height: 120px; object-fit: contain;">
                                </div>
                            </div>
                        </div>

                        <!-- 2. Multiple File Pane -->
                        <div class="tab-pane fade" id="multiple-pane" role="tabpanel">
                            <div class="mb-4 text-center border rounded-3 p-4 bg-light">
                                <i class="fas fa-images text-muted display-6 mb-2"></i>
                                <h6 class="fw-semibold text-secondary">Upload Multiple Images</h6>
                                <p class="text-muted small mb-3">Max size: 5MB per file. Formats: JPG, PNG, WEBP, GIF, SVG</p>
                                <input type="file" name="files[]" id="gallery-multiple-files" class="form-control" multiple accept="image/*" style="max-width: 400px; margin: 0 auto;">
                            </div>
                        </div>

                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <button type="reset" class="btn btn-secondary px-4 py-2 border-0 rounded-3">Reset</button>
                        <button type="submit" class="btn btn-primary px-4 py-2 border-0 rounded-3 bg-primary-gradient">
                            <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                            Upload Images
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
    initMediaSelector('#select-image-btn', '#gallery-image', '#gallery-preview');

    // Toggle upload type on tab change
    $('#single-upload-tab').on('click', function() {
        $('#upload_type').val('single');
        $('#gallery-multiple-files').prop('required', false);
        $('#gallery-image').prop('required', true);
    });

    $('#multiple-upload-tab').on('click', function() {
        $('#upload_type').val('multiple');
        $('#gallery-image').prop('required', false);
        $('#gallery-multiple-files').prop('required', true);
    });

    // Default required validation
    $('#gallery-image').prop('required', true);

    $('#galleryForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const btn = form.find('button[type="submit"]');
        const spinner = btn.find('.spinner-border');
        
        // Use FormData to support bulk uploading file transfers
        const formData = new FormData(this);

        btn.prop('disabled', true);
        spinner.removeClass('d-none');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Images Uploaded',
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
                let errMsg = 'An error occurred during upload.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Upload Error',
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
