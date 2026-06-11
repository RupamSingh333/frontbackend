<?php
// views/admin/menus/create.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-plus text-primary me-2"></i>Add Menu Link</h3>
    <a href="<?= BASE_URL ?>admin/menus" class="btn btn-outline-secondary px-3 rounded-3 border-0 bg-white shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card border-0 shadow-sm">
            <div class="card-header-admin border-0">
                <h5 class="card-title mb-0 fw-bold text-secondary">Fill Link Details</h5>
            </div>
            
            <div class="card-body-admin p-4">
                <form id="addMenuForm" action="<?= BASE_URL ?>admin/menus/store" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Menu Name <span class="text-danger">*</span></label>
                            <input type="text" name="menu_name" class="form-control px-3 py-2" required placeholder="e.g. Product Manager">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">FontAwesome Icon Class</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0" id="icon-preview"><i class="fas fa-link"></i></span>
                                <input type="text" name="menu_icon" id="menu_icon" class="form-control px-3 py-2 border-start-0" value="fas fa-link" placeholder="e.g. fas fa-shopping-bag">
                            </div>
                            <span class="text-muted small" style="font-size: 0.75rem;">Get icon classes from <a href="https://fontawesome.com/search?o=r&m=free" target="_blank">FontAwesome</a></span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Menu URL <span class="text-danger">*</span></label>
                            <input type="text" name="menu_url" class="form-control px-3 py-2" required placeholder="e.g. admin/products (use '#' for parent folders)">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Parent Category</label>
                            <select name="parent_id" class="form-select px-3 py-2">
                                <option value="" selected>No Parent (Top Level Menu)</option>
                                <?php foreach ($parents as $parent): ?>
                                    <option value="<?= $parent['id'] ?>"><?= sanitize($parent['menu_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="text-muted small" style="font-size: 0.75rem;">Only parent items mapped to '#' appear here.</span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Menu Status</label>
                            <select name="status" class="form-select px-3 py-2">
                                <option value="active" selected>Active (Visible)</option>
                                <option value="inactive">Inactive (Hidden)</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <button type="reset" class="btn btn-secondary px-4 py-2 border-0 rounded-3">Reset Form</button>
                        <button type="submit" class="btn btn-primary px-4 py-2 border-0 rounded-3 bg-primary-gradient">
                            <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                            Save Menu Link
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Dynamic icon input preview listener
    $('#menu_icon').on('input', function() {
        const val = $(this).val();
        $('#icon-preview').html(`<i class="${val}"></i>`);
    });

    $('#addMenuForm').on('submit', function(e) {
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
                        title: 'Link Added',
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
                let errMsg = 'Failed to create menu link.';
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
