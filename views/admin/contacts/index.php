<?php
// views/admin/contacts/index.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-envelope text-primary me-2"></i>Enquiries Log</h3>
</div>

<div class="admin-card border-0 shadow-sm">
    <div class="card-header-admin border-0">
        <h5 class="card-title mb-0 fw-bold text-secondary">All Frontend Submissions</h5>
        <button id="bulkDeleteBtn" data-url="<?= BASE_URL ?>admin/contacts/bulk-delete" class="btn btn-danger btn-sm d-none rounded-3 px-3">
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
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Subject</th>
                    <th>Message Details</th>
                    <th>Date Received</th>
                    <th width="60" class="no-sort text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacts as $item): ?>
                    <tr>
                        <td>
                            <div class="form-check">
                                <input class="form-check-input bulk-select-item" type="checkbox" value="<?= $item['id'] ?>">
                            </div>
                        </td>
                        <td><span class="fw-bold text-dark"><?= sanitize($item['name']) ?></span></td>
                        <td><a href="mailto:<?= sanitize($item['email']) ?>" class="text-decoration-none"><?= sanitize($item['email']) ?></a></td>
                        <td class="text-secondary"><?= sanitize($item['mobile'] ?: 'N/A') ?></td>
                        <td><span class="fw-semibold text-secondary"><?= sanitize($item['subject'] ?: 'No Subject') ?></span></td>
                        <td class="text-muted small word-break" style="max-width: 250px;">
                            <!-- View Message modal trigger link -->
                            <a href="#" class="text-dark text-decoration-none view-message-link" 
                               data-name="<?= sanitize($item['name']) ?>" 
                               data-email="<?= sanitize($item['email']) ?>" 
                               data-subject="<?= sanitize($item['subject']) ?>" 
                               data-message="<?= sanitize($item['message']) ?>">
                                <?= substr(sanitize($item['message']), 0, 80) . (strlen($item['message']) > 80 ? '...' : '') ?>
                            </a>
                        </td>
                        <td class="text-muted small" data-order="<?= strtotime($item['created_at']) ?>">
                            <?= date('M j, Y, g:i A', strtotime($item['created_at'])) ?>
                        </td>
                        <td class="text-end">
                            <?php if (has_permission('contacts', 'delete')): ?>
                                <button class="btn btn-sm btn-outline-danger delete-record-btn rounded-circle" style="width: 32px; height: 32px; line-height: 20px;"
                                        data-id="<?= $item['id'] ?>" 
                                        data-url="<?= BASE_URL ?>admin/contacts/delete" title="Delete">
                                    <i class="fas fa-trash-can"></i>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- View Enquiry Message Modal -->
<div class="modal fade" id="viewMessageModal" tabindex="-1" aria-labelledby="viewMessageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-bottom px-4">
                <h5 class="modal-title fw-bold text-dark" id="viewMessageModalLabel"><i class="fas fa-envelope-open text-primary me-2"></i>Enquiry Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <span class="d-block text-muted small fw-medium">From:</span>
                    <strong class="text-dark" id="msgSenderName"></strong> (<span id="msgSenderEmail"></span>)
                </div>
                <div class="mb-3">
                    <span class="d-block text-muted small fw-medium">Subject:</span>
                    <strong class="text-dark" id="msgSubject"></strong>
                </div>
                <hr>
                <div class="mb-3">
                    <span class="d-block text-muted small fw-medium mb-1">Message Content:</span>
                    <div class="bg-light p-3 rounded-3 text-secondary word-break" id="msgBody" style="font-size: 0.92rem; white-space: pre-wrap;"></div>
                </div>
            </div>
            <div class="modal-footer border-top px-4 py-3 bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                <button type="button" class="btn btn-secondary border-0 px-4 py-2 rounded-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Show Enquiry Message in Modal
    $('.view-message-link').on('click', function(e) {
        e.preventDefault();
        const link = $(this);
        
        $('#msgSenderName').text(link.data('name'));
        $('#msgSenderEmail').text(link.data('email')).attr('href', `mailto:${link.data('email')}`);
        $('#msgSubject').text(link.data('subject'));
        $('#msgBody').text(link.data('message'));
        
        const modal = new bootstrap.Modal(document.getElementById('viewMessageModal'));
        modal.show();
    });
});
</script>
