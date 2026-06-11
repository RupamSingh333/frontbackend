<?php
// views/admin/activity_logs.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-history text-primary me-2"></i>Activity Logs</h3>
    <a href="<?= BASE_URL ?>admin/dashboard" class="btn btn-outline-secondary px-3 rounded-3 border-0 bg-white shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
    </a>
</div>

<div class="admin-card border-0 shadow-sm">
    <div class="card-header-admin border-0">
        <h5 class="card-title mb-0 fw-bold text-secondary">All System Activities</h5>
    </div>
    
    <div class="card-body-admin table-responsive p-4">
        <table class="table table-hover datatables-init align-middle w-100">
            <thead class="table-light text-secondary">
                <tr>
                    <th width="80">Log ID</th>
                    <th>User</th>
                    <th>Action Details</th>
                    <th>Module Affected</th>
                    <th>IP Address</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td class="text-secondary fw-semibold">#<?= $log['id'] ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 11px; font-weight: 600;">
                                    <?= strtoupper(substr($log['user_name'] ?? 'S', 0, 1)) ?>
                                </div>
                                <div>
                                    <span class="d-block fw-bold text-dark"><?= sanitize($log['name'] ?? 'System') ?></span>
                                    <span class="d-block text-muted small">@<?= sanitize($log['user_name'] ?? 'system') ?></span>
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary"><?= sanitize($log['action']) ?></td>
                        <td>
                            <span class="badge bg-light text-secondary border px-3 py-1.5 text-capitalize"><?= sanitize($log['module'] ?: 'System') ?></span>
                        </td>
                        <td class="text-muted small"><?= sanitize($log['ip_address']) ?></td>
                        <td class="text-muted small" data-order="<?= strtotime($log['created_at']) ?>">
                            <?= date('M j, Y, h:i A', strtotime($log['created_at'])) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
