<?php
// views/admin/users/index.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-user-shield text-primary me-2"></i>User Manager</h3>
    <div class="d-flex gap-2">
        <?php if (has_permission('users', 'edit')): ?>
            <a href="<?= BASE_URL ?>admin/users/permissions" class="btn btn-outline-primary px-3 rounded-3 border-0 bg-white shadow-sm">
                <i class="fas fa-key me-1"></i> Permissions Matrix
            </a>
        <?php endif; ?>
        <?php if (has_permission('users', 'add')): ?>
            <a href="<?= BASE_URL ?>admin/users/create" class="btn btn-primary px-3 rounded-3 border-0 bg-primary-gradient shadow-sm">
                <i class="fas fa-plus me-1"></i> Add New User
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="admin-card border-0 shadow-sm">
    <div class="card-header-admin border-0">
        <h5 class="card-title mb-0 fw-bold text-secondary">All Users</h5>
        <button id="bulkDeleteBtn" data-url="<?= BASE_URL ?>admin/users/bulk-delete" class="btn btn-danger btn-sm d-none rounded-3 px-3">
            <i class="fas fa-trash-can me-1"></i> Delete Selected <span class="checked-count"></span>
        </button>
    </div>
    
    <div class="card-body-admin table-responsive p-4">
        <table class="table table-hover datatables-init align-middle w-100">
            <thead class="table-light text-secondary">
                <tr>
                    <th width="30" class="no-sort">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="checkAll">
                        </div>
                    </th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th width="120" class="no-sort text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <?php if ($user['id'] !== intval($_SESSION['user_id'])): ?>
                                <div class="form-check">
                                    <input class="form-check-input bulk-select-item" type="checkbox" value="<?= $user['id'] ?>">
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark"><?= sanitize($user['name']) ?></div>
                            <?php if ($user['id'] === intval($_SESSION['user_id'])): ?>
                                <span class="badge bg-success-subtle text-success small rounded-pill py-1">You</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-secondary"><?= sanitize($user['username']) ?></td>
                        <td><a href="mailto:<?= sanitize($user['email']) ?>" class="text-decoration-none"><?= sanitize($user['email']) ?></a></td>
                        <td class="text-secondary"><?= sanitize($user['mobile'] ?: 'N/A') ?></td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1.5 <?= $user['role_id'] == 1 ? 'bg-primary' : ($user['role_id'] == 2 ? 'bg-info text-dark' : 'bg-secondary') ?>">
                                <?= sanitize($user['role_name']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                       data-id="<?= $user['id'] ?>" 
                                       data-url="<?= BASE_URL ?>admin/users/toggle-status"
                                       <?= $user['status'] === 'active' ? 'checked' : '' ?>
                                       <?= ($user['id'] === intval($_SESSION['user_id'])) ? 'disabled' : '' ?>>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <?php if (has_permission('users', 'edit') && $user['role_id'] != 1): ?>
                                    <a href="<?= BASE_URL ?>admin/users/permissions?user_id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-primary rounded-circle" style="width: 32px; height: 32px; line-height: 20px;" title="User Permissions">
                                        <i class="fas fa-user-lock"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (has_permission('users', 'edit')): ?>
                                    <a href="<?= BASE_URL ?>admin/users/edit?id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; line-height: 20px;" title="Edit">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (has_permission('users', 'delete') && $user['id'] !== intval($_SESSION['user_id'])): ?>
                                    <button class="btn btn-sm btn-outline-danger delete-record-btn rounded-circle" style="width: 32px; height: 32px; line-height: 20px;"
                                            data-id="<?= $user['id'] ?>" 
                                            data-url="<?= BASE_URL ?>admin/users/delete" title="Delete">
                                        <i class="fas fa-trash-can"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
