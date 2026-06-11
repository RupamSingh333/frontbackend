<?php
// views/admin/videos/index.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-video text-primary me-2"></i>Video Manager</h3>
    <?php if (has_permission('videos', 'add')): ?>
        <a href="<?= BASE_URL ?>admin/videos/create" class="btn btn-primary px-3 rounded-3 border-0 bg-primary-gradient shadow-sm">
            <i class="fas fa-plus me-1"></i> Add Video Link
        </a>
    <?php endif; ?>
</div>

<div class="admin-card border-0 shadow-sm">
    <div class="card-header-admin border-0">
        <h5 class="card-title mb-0 fw-bold text-secondary">All Embed Videos</h5>
        <button id="bulkDeleteBtn" data-url="<?= BASE_URL ?>admin/videos/bulk-delete" class="btn btn-danger btn-sm d-none rounded-3 px-3">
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
                    <th width="120">Thumbnail</th>
                    <th>Video Title</th>
                    <th>Video Link URL</th>
                    <th>Status</th>
                    <th width="100" class="no-sort text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($videos as $video): ?>
                    <tr>
                        <td>
                            <div class="form-check">
                                <input class="form-check-input bulk-select-item" type="checkbox" value="<?= $video['id'] ?>">
                            </div>
                        </td>
                        <td>
                            <?php if(!empty($video['thumbnail'])): ?>
                                <img src="<?= UPLOAD_URL . sanitize($video['thumbnail']) ?>" alt="Thumbnail" class="img-thumbnail rounded-3" style="max-height: 55px; max-width: 95px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-light border text-muted rounded-3 d-flex align-items-center justify-content-center" style="width: 95px; height: 55px;">
                                    <i class="fas fa-film fs-5"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><span class="fw-bold text-dark"><?= sanitize($video['title']) ?></span></td>
                        <td>
                            <a href="<?= sanitize($video['video_url']) ?>" target="_blank" class="text-decoration-none">
                                <i class="fab fa-youtube text-danger me-1"></i> <?= sanitize($video['video_url']) ?>
                            </a>
                        </td>
                        <td>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                       data-id="<?= $video['id'] ?>" 
                                       data-url="<?= BASE_URL ?>admin/videos/toggle-status"
                                       <?= $video['status'] === 'active' ? 'checked' : '' ?>
                                       <?= !has_permission('videos', 'edit') ? 'disabled' : '' ?>>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <?php if (has_permission('videos', 'edit')): ?>
                                    <a href="<?= BASE_URL ?>admin/videos/edit?id=<?= $video['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; line-height: 20px;" title="Edit">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (has_permission('videos', 'delete')): ?>
                                    <button class="btn btn-sm btn-outline-danger delete-record-btn rounded-circle" style="width: 32px; height: 32px; line-height: 20px;"
                                            data-id="<?= $video['id'] ?>" 
                                            data-url="<?= BASE_URL ?>admin/videos/delete" title="Delete">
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
