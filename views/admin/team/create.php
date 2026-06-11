<?php
// views/admin/team/create.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-plus text-primary me-2"></i>Add Member</h3>
    <a href="<?= BASE_URL ?>admin/team-members" class="btn btn-outline-secondary px-3 rounded-3 border-0 bg-white shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card border-0 shadow-sm">
            <div class="card-header-admin border-0">
                <h5 class="card-title mb-0 fw-bold text-secondary">Member Details</h5>
            </div>
            
            <div class="card-body-admin p-4">
                <form id="addTeamForm" action="<?= BASE_URL ?>admin/team-members/store" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Member Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control px-3 py-2" required placeholder="Enter full name">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Designation</label>
                            <input type="text" name="designation" class="form-control px-3 py-2" placeholder="e.g. Lead Developer, Marketing Manager">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Short Biography</label>
                        <textarea name="bio" class="form-control px-3 py-2" rows="3" placeholder="Enter brief biography description..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Profile Image <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" name="profile_image" id="team-image" class="form-control px-3 py-2" placeholder="Select profile image..." readonly required style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">
                            <button class="btn btn-outline-primary px-3" type="button" id="select-image-btn" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                <i class="fas fa-image me-1"></i> Choose from Media
                            </button>
                        </div>
                        <div class="mt-2">
                            <img id="team-preview" class="img-thumbnail rounded-circle d-none" style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mt-4 mb-3 border-bottom pb-2">Social Profiles Links</h6>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small fw-medium"><i class="fab fa-facebook text-primary me-2"></i>Facebook URL</label>
                            <input type="url" name="facebook_url" class="form-control px-3 py-2" placeholder="https://facebook.com/username">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small fw-medium"><i class="fab fa-linkedin text-info me-2"></i>LinkedIn URL</label>
                            <input type="url" name="linkedin_url" class="form-control px-3 py-2" placeholder="https://linkedin.com/in/username">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small fw-medium"><i class="fab fa-instagram text-danger me-2"></i>Instagram URL</label>
                            <input type="url" name="instagram_url" class="form-control px-3 py-2" placeholder="https://instagram.com/username">
                        </div>
                    </div>

                    <div class="row mb-4 mt-2">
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
                            Save Member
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
    initMediaSelector('#select-image-btn', '#team-image', '#team-preview');

    $('#addTeamForm').on('submit', function(e) {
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
                        title: 'Member Added',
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
                let errMsg = 'Failed to create team member.';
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
