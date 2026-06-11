<?php
// views/admin/blogs/index.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-newspaper text-primary me-2"></i>Blog Posts</h3>
    <?php if (has_permission('blogs', 'add')): ?>
        <a href="<?= BASE_URL ?>admin/blogs/create" class="btn btn-primary px-3 rounded-3 border-0 bg-primary-gradient shadow-sm">
            <i class="fas fa-plus me-1"></i> Add Blog Post
        </a>
    <?php endif; ?>
</div>

<div class="admin-card border-0 shadow-sm">
    <div class="card-header-admin border-0">
        <h5 class="card-title mb-0 fw-bold text-secondary">All Articles</h5>
        <button id="bulkDeleteBtn" data-url="<?= BASE_URL ?>admin/blogs/bulk-delete" class="btn btn-danger btn-sm d-none rounded-3 px-3">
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
                    <th width="100">Cover</th>
                    <th>Post Title</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th width="100" class="no-sort text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($blogs as $blog): ?>
                    <tr>
                        <td>
                            <div class="form-check">
                                <input class="form-check-input bulk-select-item" type="checkbox" value="<?= $blog['id'] ?>">
                            </div>
                        </td>
                        <td>
                            <?php if(!empty($blog['featured_image'])): ?>
                                <img src="<?= UPLOAD_URL . sanitize($blog['featured_image']) ?>" alt="Cover" class="img-thumbnail rounded-3" style="max-height: 50px; max-width: 80px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-light border text-muted rounded-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 50px;">
                                    <i class="fas fa-file-invoice fs-5"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><span class="fw-bold text-dark"><?= sanitize($blog['title']) ?></span></td>
                        <td><code class="text-secondary">/blog-details?slug=<?= sanitize($blog['slug']) ?></code></td>
                        <td>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                       data-id="<?= $blog['id'] ?>" 
                                       data-url="<?= BASE_URL ?>admin/blogs/toggle-status"
                                       <?= $blog['status'] === 'active' ? 'checked' : '' ?>
                                       <?= !has_permission('blogs', 'edit') ? 'disabled' : '' ?>>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <?php if (has_permission('blogs', 'edit')): ?>
                                    <a href="<?= BASE_URL ?>admin/blogs/edit?id=<?= $blog['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; line-height: 20px;" title="Edit">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (has_permission('blogs', 'delete')): ?>
                                    <button class="btn btn-sm btn-outline-danger delete-record-btn rounded-circle" style="width: 32px; height: 32px; line-height: 20px;"
                                            data-id="<?= $blog['id'] ?>" 
                                            data-url="<?= BASE_URL ?>admin/blogs/delete" title="Delete">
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
