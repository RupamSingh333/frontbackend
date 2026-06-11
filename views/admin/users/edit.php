<?php
// views/admin/users/edit.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-user-pen text-primary me-2"></i>Edit User</h3>
    <a href="<?= BASE_URL ?>admin/users" class="btn btn-outline-secondary px-3 rounded-3 border-0 bg-white shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card border-0 shadow-sm">
            <div class="card-header-admin border-0">
                <h5 class="card-title mb-0 fw-bold text-secondary">Modify User Details</h5>
            </div>
            
            <div class="card-body-admin p-4">
                <form id="editUserForm" action="<?= BASE_URL ?>admin/users/update" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $user['id'] ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control px-3 py-2" required value="<?= sanitize($user['name']) ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control px-3 py-2" required value="<?= sanitize($user['username']) ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control px-3 py-2" required value="<?= sanitize($user['email']) ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Mobile Number</label>
                            <input type="tel" name="mobile" class="form-control px-3 py-2" value="<?= sanitize($user['mobile'] ?: '') ?>" placeholder="e.g. +1234567890">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Password <span class="text-muted">(Leave empty to keep current)</span></label>
                            <input type="password" name="password" class="form-control px-3 py-2" minlength="6" placeholder="••••••••">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">User Role <span class="text-danger">*</span></label>
                            <select name="role_id" class="form-select px-3 py-2" required <?= ($user['id'] === intval($_SESSION['user_id'])) ? 'disabled' : '' ?>>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= $role['id'] ?>" <?= $user['role_id'] == $role['id'] ? 'selected' : '' ?>><?= sanitize($role['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($user['id'] === intval($_SESSION['user_id'])): ?>
                                <input type="hidden" name="role_id" value="<?= $user['role_id'] ?>">
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Account Status</label>
                            <select name="status" class="form-select px-3 py-2" <?= ($user['id'] === intval($_SESSION['user_id'])) ? 'disabled' : '' ?>>
                                <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                            <?php if ($user['id'] === intval($_SESSION['user_id'])): ?>
                                <input type="hidden" name="status" value="active">
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <a href="<?= BASE_URL ?>admin/users" class="btn btn-secondary px-4 py-2 border-0 rounded-3">Cancel</a>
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

<script>
$(document).ready(function() {
    $('#editUserForm').on('submit', function(e) {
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
                        title: 'User Updated',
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
                let errMsg = 'Failed to update user.';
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
