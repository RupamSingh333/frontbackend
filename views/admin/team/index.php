<?php
// views/admin/team/index.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-users text-primary me-2"></i>Team Members</h3>
    <?php if (has_permission('team_members', 'add')): ?>
        <a href="<?= BASE_URL ?>admin/team-members/create" class="btn btn-primary px-3 rounded-3 border-0 bg-primary-gradient shadow-sm">
            <i class="fas fa-plus me-1"></i> Add Member
        </a>
    <?php endif; ?>
</div>

<div class="admin-card border-0 shadow-sm">
    <div class="card-header-admin border-0">
        <h5 class="card-title mb-0 fw-bold text-secondary">All Staff Members</h5>
        <button id="bulkDeleteBtn" data-url="<?= BASE_URL ?>admin/team-members/bulk-delete" class="btn btn-danger btn-sm d-none rounded-3 px-3">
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
                    <th width="80">Photo</th>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Bio Excerpt</th>
                    <th>Social Links</th>
                    <th>Status</th>
                    <th width="100" class="no-sort text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($members as $member): ?>
                    <tr>
                        <td>
                            <div class="form-check">
                                <input class="form-check-input bulk-select-item" type="checkbox" value="<?= $member['id'] ?>">
                            </div>
                        </td>
                        <td>
                            <?php if(!empty($member['profile_image'])): ?>
                                <img src="<?= UPLOAD_URL . sanitize($member['profile_image']) ?>" alt="Avatar" class="rounded-circle shadow-xs" style="width: 45px; height: 45px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold small shadow-xs" style="width: 45px; height: 45px; font-size: 14px;">
                                    <?= strtoupper(substr($member['name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><span class="fw-bold text-dark"><?= sanitize($member['name']) ?></span></td>
                        <td><span class="badge bg-light text-dark border px-3 py-1.5"><?= sanitize($member['designation'] ?: 'Staff') ?></span></td>
                        <td class="text-muted small word-break" style="max-width: 200px;"><?= sanitize($member['bio']) ?></td>
                        <td>
                            <div class="d-inline-flex gap-2 fs-5">
                                <?php if(!empty($member['facebook_url'])): ?>
                                    <a href="<?= sanitize($member['facebook_url']) ?>" target="_blank" class="text-primary"><i class="fab fa-facebook"></i></a>
                                <?php endif; ?>
                                <?php if(!empty($member['linkedin_url'])): ?>
                                    <a href="<?= sanitize($member['linkedin_url']) ?>" target="_blank" class="text-info"><i class="fab fa-linkedin"></i></a>
                                <?php endif; ?>
                                <?php if(!empty($member['instagram_url'])): ?>
                                    <a href="<?= sanitize($member['instagram_url']) ?>" target="_blank" class="text-danger"><i class="fab fa-instagram"></i></a>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                       data-id="<?= $member['id'] ?>" 
                                       data-url="<?= BASE_URL ?>admin/team-members/toggle-status"
                                       <?= $member['status'] === 'active' ? 'checked' : '' ?>
                                       <?= !has_permission('team_members', 'edit') ? 'disabled' : '' ?>>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <?php if (has_permission('team_members', 'edit')): ?>
                                    <a href="<?= BASE_URL ?>admin/team-members/edit?id=<?= $member['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; line-height: 20px;" title="Edit">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (has_permission('team_members', 'delete')): ?>
                                    <button class="btn btn-sm btn-outline-danger delete-record-btn rounded-circle" style="width: 32px; height: 32px; line-height: 20px;"
                                            data-id="<?= $member['id'] ?>" 
                                            data-url="<?= BASE_URL ?>admin/team-members/delete" title="Delete">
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
