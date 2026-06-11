<?php
// views/admin/menus/index.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-bars text-primary me-2"></i>Menu Manager</h3>
    <?php if (has_permission('menus', 'add')): ?>
        <a href="<?= BASE_URL ?>admin/menus/create" class="btn btn-primary px-3 rounded-3 border-0 bg-primary-gradient shadow-sm">
            <i class="fas fa-plus me-1"></i> Add Menu Link
        </a>
    <?php endif; ?>
</div>

<div class="alert alert-info py-2 px-3 border-0 rounded-3 mb-4 text-dark shadow-sm d-flex align-items-center" style="background: rgba(79, 70, 229, 0.08);">
    <i class="fas fa-circle-info text-primary fs-5 me-2"></i>
    <span><strong>Tip:</strong> Drag and drop the <i class="fas fa-grip-vertical text-muted mx-1"></i> handles to sort your sidebar menu order dynamically! Changes save instantly.</span>
</div>

<div class="admin-card border-0 shadow-sm">
    <div class="card-header-admin border-0">
        <h5 class="card-title mb-0 fw-bold text-secondary">Sidebar Navigation Structure</h5>
    </div>
    
    <div class="card-body-admin p-4">
        <?= csrf_field() ?>
        <ul class="list-group" id="sortable-parents" style="list-style: none; padding-left: 0;">
            <?php foreach ($menus as $parent): ?>
                <li class="list-group-item p-3 border rounded-3 mb-3 bg-white shadow-xs" data-id="<?= $parent['id'] ?>">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-grip-vertical text-muted drag-handle me-3 fs-5" style="cursor: move;"></i>
                            <div class="d-flex align-items-center bg-light text-primary rounded-circle justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="<?= sanitize($parent['menu_icon']) ?> fs-5"></i>
                            </div>
                            <div>
                                <span class="fw-bold text-dark fs-5"><?= sanitize($parent['menu_name']) ?></span>
                                <span class="badge bg-light text-muted border-0 ms-2 small"><?= sanitize($parent['menu_url']) ?></span>
                                <?php if ($parent['status'] === 'inactive'): ?>
                                    <span class="badge bg-danger-subtle text-danger ms-2 small py-1 rounded-pill">Hidden</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center gap-3">
                            <div class="form-check form-switch mb-0 me-2">
                                <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                       data-id="<?= $parent['id'] ?>" 
                                       data-url="<?= BASE_URL ?>admin/menus/toggle-status"
                                       <?= $parent['status'] === 'active' ? 'checked' : '' ?>>
                            </div>
                            
                            <div class="d-inline-flex gap-2">
                                <?php if (has_permission('menus', 'edit')): ?>
                                    <a href="<?= BASE_URL ?>admin/menus/edit?id=<?= $parent['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; line-height: 20px;" title="Edit">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (has_permission('menus', 'delete')): ?>
                                    <button class="btn btn-sm btn-outline-danger delete-record-btn rounded-circle" style="width: 32px; height: 32px; line-height: 20px;"
                                            data-id="<?= $parent['id'] ?>" 
                                            data-url="<?= BASE_URL ?>admin/menus/delete" title="Delete">
                                        <i class="fas fa-trash-can"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submenus list nested -->
                    <ul class="list-group sortable-children mt-3 ms-5" data-parent-id="<?= $parent['id'] ?>" style="list-style: none; padding-left: 0;">
                        <?php if (!empty($parent['children'])): ?>
                            <?php foreach ($parent['children'] as $child): ?>
                                <li class="list-group-item p-2.5 border rounded-2 mb-2 bg-light shadow-xs" data-id="<?= $child['id'] ?>">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-grip-vertical text-muted drag-handle me-2" style="cursor: move;"></i>
                                            <i class="<?= sanitize($child['menu_icon']) ?> text-secondary me-2 small"></i>
                                            <span class="fw-semibold text-dark small-plus"><?= sanitize($child['menu_name']) ?></span>
                                            <span class="badge bg-white text-muted ms-2 small" style="border: 1px solid #e2e8f0;"><?= sanitize($child['menu_url']) ?></span>
                                            <?php if ($child['status'] === 'inactive'): ?>
                                                <span class="badge bg-danger-subtle text-danger ms-2 small py-0.5 rounded-pill" style="font-size: 0.7rem;">Hidden</span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                                       data-id="<?= $child['id'] ?>" 
                                                       data-url="<?= BASE_URL ?>admin/menus/toggle-status"
                                                       <?= $child['status'] === 'active' ? 'checked' : '' ?>>
                                            </div>
                                            <div class="d-inline-flex gap-2">
                                                <?php if (has_permission('menus', 'edit')): ?>
                                                    <a href="<?= BASE_URL ?>admin/menus/edit?id=<?= $child['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 28px; height: 28px; line-height: 16px; font-size: 0.75rem;" title="Edit">
                                                        <i class="fas fa-pen-to-square"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <?php if (has_permission('menus', 'delete')): ?>
                                                    <button class="btn btn-sm btn-outline-danger delete-record-btn rounded-circle" style="width: 28px; height: 28px; line-height: 16px; font-size: 0.75rem;"
                                                            data-id="<?= $child['id'] ?>" 
                                                            data-url="<?= BASE_URL ?>admin/menus/delete" title="Delete">
                                                        <i class="fas fa-trash-can"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <?php if($parent['menu_url'] === '#'): ?>
                                <li class="text-muted small ps-3 py-1"><i class="fas fa-info-circle me-1"></i>No submenu links added inside this folder.</li>
                            <?php endif; ?>
                        <?php endif; ?>
                    </ul>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<!-- jQuery UI Sortable from CDN -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
$(document).ready(function() {
    // Enable sorting for top-level parent menus
    $("#sortable-parents").sortable({
        handle: '.drag-handle',
        placeholder: 'ui-state-highlight-parent mb-3',
        start: function(event, ui) {
            ui.placeholder.height(ui.item.height());
        },
        update: function(event, ui) {
            const order = [];
            $("#sortable-parents > li").each(function() {
                order.push($(this).data('id'));
            });
            saveMenuSortOrder(order);
        }
    });

    // Enable sorting for child menus inside each parent
    $(".sortable-children").sortable({
        handle: '.drag-handle',
        placeholder: 'ui-state-highlight-child mb-2',
        connectWith: '.sortable-children', // allow dragging submenus between folders!
        start: function(event, ui) {
            ui.placeholder.height(ui.item.height());
        },
        update: function(event, ui) {
            const order = [];
            const parentList = $(this);
            parentList.children("li").each(function() {
                order.push($(this).data('id'));
            });
            saveMenuSortOrder(order);
        }
    });

    /**
     * Send AJAX update for sort index
     */
    function saveMenuSortOrder(orderList) {
        if (orderList.length === 0) return;
        const csrfToken = $('input[name="csrf_token"]').val() || '';

        $.ajax({
            url: '<?= BASE_URL ?>admin/menus/sort',
            type: 'POST',
            data: {
                order: orderList,
                csrf_token: csrfToken
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: true
                    });
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ordering Failed',
                        text: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to update menu sorting.'
                });
            }
        });
    }
});
</script>

<style>
.ui-state-highlight-parent {
    border: 2px dashed var(--primary-color) !important;
    background: rgba(79, 70, 229, 0.03) !important;
    border-radius: 16px;
    visibility: visible !important;
}
.ui-state-highlight-child {
    border: 2px dashed #cbd5e1 !important;
    background: #f8fafc !important;
    border-radius: 8px;
    visibility: visible !important;
}
.small-plus {
    font-size: 0.9rem;
}
</style>
