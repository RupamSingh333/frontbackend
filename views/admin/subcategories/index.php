<?php
// views/admin/subcategories/index.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-align-left text-primary me-2"></i>Subcategories</h3>
    <?php if (has_permission('subcategories', 'add')): ?>
        <a href="<?= BASE_URL ?>admin/subcategories/create" class="btn btn-primary px-3 rounded-3 border-0 bg-primary-gradient shadow-sm">
            <i class="fas fa-plus me-1"></i> Add Subcategory
        </a>
    <?php endif; ?>
</div>

<div class="admin-card border-0 shadow-sm">
    <div class="card-header-admin border-0">
        <h5 class="card-title mb-0 fw-bold text-secondary">All Subcategories</h5>
        <button id="bulkDeleteBtn" data-url="<?= BASE_URL ?>admin/subcategories/bulk-delete" class="btn btn-danger btn-sm d-none rounded-3 px-3">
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
                    <th>Subcategory Name</th>
                    <th>Parent Category</th>
                    <th>URL Slug</th>
                    <th>Status</th>
                    <th width="100" class="no-sort text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subcategories as $sub): ?>
                    <tr>
                        <td>
                            <div class="form-check">
                                <input class="form-check-input bulk-select-item" type="checkbox" value="<?= $sub['id'] ?>">
                            </div>
                        </td>
                        <td><span class="fw-bold text-dark"><?= sanitize($sub['name']) ?></span></td>
                        <td><span class="badge bg-light text-primary border small"><?= sanitize($sub['category_name']) ?></span></td>
                        <td><code class="text-secondary">/<?= sanitize($sub['slug']) ?></code></td>
                        <td>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                       data-id="<?= $sub['id'] ?>" 
                                       data-url="<?= BASE_URL ?>admin/subcategories/toggle-status"
                                       <?= $sub['status'] === 'active' ? 'checked' : '' ?>
                                       <?= !has_permission('subcategories', 'edit') ? 'disabled' : '' ?>>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <?php if (has_permission('subcategories', 'edit')): ?>
                                    <a href="<?= BASE_URL ?>admin/subcategories/edit?id=<?= $sub['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; line-height: 20px;" title="Edit">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (has_permission('subcategories', 'delete')): ?>
                                    <button class="btn btn-sm btn-outline-danger delete-record-btn rounded-circle" style="width: 32px; height: 32px; line-height: 20px;"
                                            data-id="<?= $sub['id'] ?>" 
                                            data-url="<?= BASE_URL ?>admin/subcategories/delete" title="Delete">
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
