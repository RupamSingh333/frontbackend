<?php
// views/admin/testimonials/index.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-comment-dots text-primary me-2"></i>Testimonials</h3>
    <?php if (has_permission('testimonials', 'add')): ?>
        <a href="<?= BASE_URL ?>admin/testimonials/create" class="btn btn-primary px-3 rounded-3 border-0 bg-primary-gradient shadow-sm">
            <i class="fas fa-plus me-1"></i> Add Testimonial
        </a>
    <?php endif; ?>
</div>

<div class="admin-card border-0 shadow-sm">
    <div class="card-header-admin border-0">
        <h5 class="card-title mb-0 fw-bold text-secondary">All Feedback</h5>
        <button id="bulkDeleteBtn" data-url="<?= BASE_URL ?>admin/testimonials/bulk-delete" class="btn btn-danger btn-sm d-none rounded-3 px-3">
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
                    <th width="80">Avatar</th>
                    <th>Name</th>
                    <th>Designation & Company</th>
                    <th>Rating</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th width="100" class="no-sort text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($testimonials as $item): ?>
                    <tr>
                        <td>
                            <div class="form-check">
                                <input class="form-check-input bulk-select-item" type="checkbox" value="<?= $item['id'] ?>">
                            </div>
                        </td>
                        <td>
                            <?php if(!empty($item['image'])): ?>
                                <img src="<?= UPLOAD_URL . sanitize($item['image']) ?>" alt="Avatar" class="rounded-circle shadow-xs" style="width: 45px; height: 45px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold small shadow-xs" style="width: 45px; height: 45px; font-size: 14px;">
                                    <?= strtoupper(substr($item['name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><span class="fw-bold text-dark"><?= sanitize($item['name']) ?></span></td>
                        <td class="text-secondary small">
                            <?= sanitize($item['designation']) ?><br>
                            <span class="text-muted"><?= sanitize($item['company']) ?></span>
                        </td>
                        <td>
                            <div class="text-warning">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="<?= $i <= $item['rating'] ? 'fas' : 'far' ?> fa-star small"></i>
                                <?php endfor; ?>
                            </div>
                        </td>
                        <td class="text-muted small word-break" style="max-width: 280px;"><?= sanitize($item['message']) ?></td>
                        <td>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                       data-id="<?= $item['id'] ?>" 
                                       data-url="<?= BASE_URL ?>admin/testimonials/toggle-status"
                                       <?= $item['status'] === 'active' ? 'checked' : '' ?>
                                       <?= !has_permission('testimonials', 'edit') ? 'disabled' : '' ?>>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <?php if (has_permission('testimonials', 'edit')): ?>
                                    <a href="<?= BASE_URL ?>admin/testimonials/edit?id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; line-height: 20px;" title="Edit">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (has_permission('testimonials', 'delete')): ?>
                                    <button class="btn btn-sm btn-outline-danger delete-record-btn rounded-circle" style="width: 32px; height: 32px; line-height: 20px;"
                                            data-id="<?= $item['id'] ?>" 
                                            data-url="<?= BASE_URL ?>admin/testimonials/delete" title="Delete">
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
