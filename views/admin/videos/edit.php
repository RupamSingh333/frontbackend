<?php
// views/admin/videos/edit.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-pen text-primary me-2"></i>Edit Video Link</h3>
    <a href="<?= BASE_URL ?>admin/videos" class="btn btn-outline-secondary px-3 rounded-3 border-0 bg-white shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card border-0 shadow-sm">
            <div class="card-header-admin border-0">
                <h5 class="card-title mb-0 fw-bold text-secondary">Modify Video Details</h5>
            </div>
            
            <div class="card-body-admin p-4">
                <form id="editVideoForm" action="<?= BASE_URL ?>admin/videos/update" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $video['id'] ?>">
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Video Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control px-3 py-2" required value="<?= sanitize($video['title']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Video URL (YouTube/Vimeo) <span class="text-danger">*</span></label>
                        <input type="url" name="video_url" class="form-control px-3 py-2" required value="<?= sanitize($video['video_url']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Video Thumbnail Image</label>
                        <div class="input-group">
                            <input type="text" name="thumbnail" id="video-thumbnail" class="form-control px-3 py-2" value="<?= sanitize($video['thumbnail']) ?>" readonly style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">
                            <button class="btn btn-outline-primary px-3" type="button" id="select-image-btn" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                <i class="fas fa-image me-1"></i> Choose from Media
                            </button>
                        </div>
                        <div class="mt-2">
                            <img id="video-preview" src="<?= !empty($video['thumbnail']) ? UPLOAD_URL . sanitize($video['thumbnail']) : '' ?>" class="img-thumbnail <?= empty($video['thumbnail']) ? 'd-none' : '' ?>" style="max-height: 100px; object-fit: contain;">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Status</label>
                            <select name="status" class="form-select px-3 py-2">
                                <option value="active" <?= $video['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $video['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <a href="<?= BASE_URL ?>admin/videos" class="btn btn-secondary px-4 py-2 border-0 rounded-3">Cancel</a>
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
    initMediaSelector('#select-image-btn', '#video-thumbnail', '#video-preview');

    $('#editVideoForm').on('submit', function(e) {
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
                        title: 'Video Updated',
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
                let errMsg = 'Failed to update video link.';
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
