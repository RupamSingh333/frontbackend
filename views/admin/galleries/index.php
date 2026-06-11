<?php
// views/admin/galleries/index.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-images text-primary me-2"></i>Gallery Manager</h3>
    <?php if (has_permission('galleries', 'add')): ?>
        <a href="<?= BASE_URL ?>admin/galleries/create" class="btn btn-primary px-3 rounded-3 border-0 bg-primary-gradient shadow-sm">
            <i class="fas fa-plus me-1"></i> Add Images
        </a>
    <?php endif; ?>
</div>

<div class="admin-card border-0 shadow-sm">
    <div class="card-header-admin border-0">
        <h5 class="card-title mb-0 fw-bold text-secondary">All Gallery Images</h5>
        <button id="bulkDeleteBtn" data-url="<?= BASE_URL ?>admin/galleries/bulk-delete" class="btn btn-danger btn-sm d-none rounded-3 px-3">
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
                    <th width="120">Preview</th>
                    <th>Image Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th width="100" class="no-sort text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <div class="form-check">
                                <input class="form-check-input bulk-select-item" type="checkbox" value="<?= $item['id'] ?>">
                            </div>
                        </td>
                        <td>
                            <a href="<?= UPLOAD_URL . sanitize($item['image']) ?>" target="_blank">
                                <img src="<?= UPLOAD_URL . sanitize($item['image']) ?>" alt="Gallery item" class="img-thumbnail rounded-3" style="max-height: 60px; max-width: 100px; object-fit: cover;">
                            </a>
                        </td>
                        <td><span class="fw-semibold text-dark"><?= sanitize($item['title']) ?></span></td>
                        <td><span class="badge bg-light text-dark border small"><?= sanitize($item['category'] ?: 'General') ?></span></td>
                        <td>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                       data-id="<?= $item['id'] ?>" 
                                       data-url="<?= BASE_URL ?>admin/galleries/toggle-status"
                                       <?= $item['status'] === 'active' ? 'checked' : '' ?>
                                       <?= !has_permission('galleries', 'edit') ? 'disabled' : '' ?>>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <?php if (has_permission('galleries', 'edit')): ?>
                                    <a href="<?= BASE_URL ?>admin/galleries/edit?id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; line-height: 20px;" title="Edit">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (has_permission('galleries', 'delete')): ?>
                                    <button class="btn btn-sm btn-outline-danger delete-record-btn rounded-circle" style="width: 32px; height: 32px; line-height: 20px;"
                                            data-id="<?= $item['id'] ?>" 
                                            data-url="<?= BASE_URL ?>admin/galleries/delete" title="Delete">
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
