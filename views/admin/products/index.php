<?php
// views/admin/products/index.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-shopping-bag text-primary me-2"></i>Product Manager</h3>
    <?php if (has_permission('products', 'add')): ?>
        <a href="<?= BASE_URL ?>admin/products/create" class="btn btn-primary px-3 rounded-3 border-0 bg-primary-gradient shadow-sm">
            <i class="fas fa-plus me-1"></i> Add Product
        </a>
    <?php endif; ?>
</div>

<div class="admin-card border-0 shadow-sm">
    <div class="card-header-admin border-0">
        <h5 class="card-title mb-0 fw-bold text-secondary">All Products</h5>
        <button id="bulkDeleteBtn" data-url="<?= BASE_URL ?>admin/products/bulk-delete" class="btn btn-danger btn-sm d-none rounded-3 px-3">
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
                    <th width="100">Image</th>
                    <th>Product Name</th>
                    <th>Category & Subcategory</th>
                    <th>Price</th>
                    <th>Featured</th>
                    <th>Status</th>
                    <th width="100" class="no-sort text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $prod): ?>
                    <tr>
                        <td>
                            <div class="form-check">
                                <input class="form-check-input bulk-select-item" type="checkbox" value="<?= $prod['id'] ?>">
                            </div>
                        </td>
                        <td>
                            <?php if(!empty($prod['image'])): ?>
                                <img src="<?= UPLOAD_URL . sanitize($prod['image']) ?>" alt="Product image" class="img-thumbnail rounded-3" style="max-height: 50px; max-width: 50px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-light border rounded-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-box text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-bold text-dark mb-0.5"><?= sanitize($prod['name']) ?></div>
                            <code class="text-secondary small">/<?= sanitize($prod['slug']) ?></code>
                        </td>
                        <td>
                            <span class="d-block fw-semibold small text-dark"><?= sanitize($prod['category_name']) ?></span>
                            <?php if(!empty($prod['subcategory_name'])): ?>
                                <span class="text-muted small">/ <?= sanitize($prod['subcategory_name']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold text-dark">$<?= number_format($prod['price'], 2) ?></td>
                        <td>
                            <?php if($prod['featured'] == 1): ?>
                                <span class="badge bg-warning-subtle text-warning border-0 px-3 py-1.5 rounded-pill"><i class="fas fa-star me-1"></i> Featured</span>
                            <?php else: ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                       data-id="<?= $prod['id'] ?>" 
                                       data-url="<?= BASE_URL ?>admin/products/toggle-status"
                                       <?= $prod['status'] === 'active' ? 'checked' : '' ?>
                                       <?= !has_permission('products', 'edit') ? 'disabled' : '' ?>>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <?php if (has_permission('products', 'edit')): ?>
                                    <a href="<?= BASE_URL ?>admin/products/edit?id=<?= $prod['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; line-height: 20px;" title="Edit">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (has_permission('products', 'delete')): ?>
                                    <button class="btn btn-sm btn-outline-danger delete-record-btn rounded-circle" style="width: 32px; height: 32px; line-height: 20px;"
                                            data-id="<?= $prod['id'] ?>" 
                                            data-url="<?= BASE_URL ?>admin/products/delete" title="Delete">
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
