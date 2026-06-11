<?php
// views/admin/users/permissions.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-user-shield text-primary me-2"></i>User Permissions</h3>
    <a href="<?= BASE_URL ?>admin/users" class="btn btn-outline-secondary px-3 rounded-3 border-0 bg-white shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to Users
    </a>
</div>

<div class="row">
    <div class="col-12">
        <div class="admin-card border-0 shadow-sm p-4 mb-4">
            <div class="row align-items-center">
                <div class="col-md-4 mb-2 mb-md-0">
                    <label class="form-label text-muted small fw-medium">Select User to Edit Permissions:</label>
                </div>
                <div class="col-md-6">
                    <select class="form-select px-3 py-2" id="userSelector" style="border-radius: 8px;">
                        <?php foreach ($users as $u): ?>
                            <option value="<?= $u['id'] ?>" <?= $selectedUserId == $u['id'] ? 'selected' : '' ?>><?= sanitize($u['name']) ?> (<?= sanitize($u['role_name']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="admin-card border-0 shadow-sm">
            <div class="card-header-admin border-0">
                <h5 class="card-title mb-0 fw-bold text-secondary">Permissions Matrix</h5>
            </div>
            
            <div class="card-body-admin p-4">
                <form id="permissionsForm" action="<?= BASE_URL ?>admin/users/save-permissions" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="user_id" value="<?= $selectedUserId ?>">
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light text-secondary">
                                <tr>
                                    <th>Module Name</th>
                                    <th>View Permission</th>
                                    <th>Add Permission</th>
                                    <th>Edit Permission</th>
                                    <th>Delete Permission</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($allPermissions as $module => $actions): ?>
                                    <tr>
                                        <td class="fw-semibold text-dark text-capitalize">
                                            <?= str_replace('_', ' ', $module) ?>
                                        </td>
                                        
                                        <?php 
                                        $crudActions = ['view', 'add', 'edit', 'delete'];
                                        foreach ($crudActions as $act):
                                            $matchedPerm = null;
                                            foreach ($actions as $p) {
                                                if ($p['action'] === $act) {
                                                    $matchedPerm = $p;
                                                    break;
                                                }
                                            }
                                        ?>
                                            <td>
                                                <?php if ($matchedPerm): ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input permission-checkbox" type="checkbox" 
                                                               name="permissions[]" 
                                                               value="<?= $matchedPerm['id'] ?>"
                                                               <?= in_array($matchedPerm['id'], $activePermIds) ? 'checked' : '' ?>>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted small">-</span>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4 mt-3">
                        <button type="button" class="btn btn-outline-secondary px-4 py-2 border-0 rounded-3" id="selectAllPerms">Select All</button>
                        <button type="button" class="btn btn-outline-danger px-4 py-2 border-0 rounded-3" id="deselectAllPerms">Clear All</button>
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
    // User selector change trigger
    $('#userSelector').on('change', function() {
        const id = $(this).val();
        window.location.href = `<?= BASE_URL ?>admin/users/permissions?user_id=${id}`;
    });

    // Select All permissions toggle
    $('#selectAllPerms').on('click', function() {
        $('.permission-checkbox').prop('checked', true);
    });

    // Clear All permissions toggle
    $('#deselectAllPerms').on('click', function() {
        $('.permission-checkbox').prop('checked', false);
    });

    // Submit matrix form
    $('#permissionsForm').on('submit', function(e) {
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
                        title: 'Permissions Saved',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message,
                        confirmButtonColor: '#ef4444'
                    });
                }
                btn.prop('disabled', false);
                spinner.addClass('d-none');
            },
            error: function(xhr) {
                let errMsg = 'Failed to save permissions.';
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
