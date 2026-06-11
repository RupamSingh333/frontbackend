<?php
// views/admin/banners/index.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-image text-primary me-2"></i>Banner Manager</h3>
    <?php if (has_permission('banners', 'add')): ?>
        <a href="<?= BASE_URL ?>admin/banners/create" class="btn btn-primary px-3 rounded-3 border-0 bg-primary-gradient shadow-sm">
            <i class="fas fa-plus me-1"></i> Add New Banner
        </a>
    <?php endif; ?>
</div>

<div class="admin-card border-0 shadow-sm">
    <div class="card-header-admin border-0">
        <h5 class="card-title mb-0 fw-bold text-secondary">All Banners</h5>
        <button id="bulkDeleteBtn" data-url="<?= BASE_URL ?>admin/banners/bulk-delete" class="btn btn-danger btn-sm d-none rounded-3 px-3">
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
                    <th width="120">Image</th>
                    <th>Banner Details</th>
                    <th>Sort Order</th>
                    <th>Status</th>
                    <th width="100" class="no-sort text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($banners as $banner): ?>
                    <tr>
                        <td>
                            <div class="form-check">
                                <input class="form-check-input bulk-select-item" type="checkbox" value="<?= $banner['id'] ?>">
                            </div>
                        </td>
                        <td>
                            <img src="<?= UPLOAD_URL . sanitize($banner['image']) ?>" alt="Banner image" class="img-thumbnail rounded-3" style="max-height: 60px; max-width: 110px; object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-bold text-dark mb-0.5"><?= sanitize($banner['title']) ?></div>
                            <?php if(!empty($banner['subtitle'])): ?>
                                <span class="text-muted small d-block mb-1"><?= sanitize($banner['subtitle']) ?></span>
                            <?php endif; ?>
                            <?php if(!empty($banner['button_text'])): ?>
                                <a href="<?= sanitize($banner['button_url']) ?>" target="_blank" class="badge bg-light text-primary border small text-decoration-none">
                                    <i class="fas fa-arrow-up-right-from-square me-1"></i> <?= sanitize($banner['button_text']) ?>
                                </a>
                            <?php endif; ?>
                        </td>
                        <td class="text-secondary fw-semibold"><?= $banner['sort_order'] ?></td>
                        <td>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                       data-id="<?= $banner['id'] ?>" 
                                       data-url="<?= BASE_URL ?>admin/banners/toggle-status"
                                       <?= $banner['status'] === 'active' ? 'checked' : '' ?>
                                       <?= !has_permission('banners', 'edit') ? 'disabled' : '' ?>>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <?php if (has_permission('banners', 'edit')): ?>
                                    <a href="<?= BASE_URL ?>admin/banners/edit?id=<?= $banner['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; line-height: 20px;" title="Edit">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (has_permission('banners', 'delete')): ?>
                                    <button class="btn btn-sm btn-outline-danger delete-record-btn rounded-circle" style="width: 32px; height: 32px; line-height: 20px;"
                                            data-id="<?= $banner['id'] ?>" 
                                            data-url="<?= BASE_URL ?>admin/banners/delete" title="Delete">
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
