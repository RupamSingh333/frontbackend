<?php
// views/admin/dashboard.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-0">Dashboard</h3>
        <p class="text-muted small mb-0">Welcome back, <?= sanitize(auth()['name']) ?>! Here is your administration overview.</p>
    </div>
    <div class="text-muted small">
        <i class="far fa-clock me-1"></i> Current Time: <span class="fw-semibold text-dark"><?= date('F j, Y, g:i A') ?></span>
    </div>
</div>

<!-- Statistics Cards Grid Row -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3 mb-4">
    <?php if (has_permission('users', 'view')): ?>
        <!-- Total Users -->
        <div class="col">
            <div class="stat-card border-0 shadow-xs h-100" style="border-left: 4px solid #4f46e5 !important;">
                <div class="stat-icon" style="color: #4f46e5;"><i class="fas fa-users-gear"></i></div>
                <span class="text-muted small fw-medium d-block mb-1">Total Users</span>
                <h3 class="fw-bold text-dark mb-0"><?= $stats['users'] ?></h3>
                <a href="<?= BASE_URL ?>admin/users" class="stretched-link small text-decoration-none mt-2 d-inline-block text-primary">Manage Users</a>
            </div>
        </div>
    <?php endif; ?>

    <?php if (has_permission('products', 'view')): ?>
        <!-- Total Products -->
        <div class="col">
            <div class="stat-card border-0 shadow-xs h-100" style="border-left: 4px solid #10b981 !important;">
                <div class="stat-icon" style="color: #10b981;"><i class="fas fa-bag-shopping"></i></div>
                <span class="text-muted small fw-medium d-block mb-1">Total Products</span>
                <h3 class="fw-bold text-dark mb-0"><?= $stats['products'] ?></h3>
                <a href="<?= BASE_URL ?>admin/products" class="stretched-link small text-decoration-none mt-2 d-inline-block text-success">Manage Products</a>
            </div>
        </div>
    <?php endif; ?>

    <?php if (has_permission('categories', 'view')): ?>
        <!-- Total Categories -->
        <div class="col">
            <div class="stat-card border-0 shadow-xs h-100" style="border-left: 4px solid #3b82f6 !important;">
                <div class="stat-icon" style="color: #3b82f6;"><i class="fas fa-list-check"></i></div>
                <span class="text-muted small fw-medium d-block mb-1">Categories</span>
                <h3 class="fw-bold text-dark mb-0"><?= $stats['categories'] ?></h3>
                <a href="<?= BASE_URL ?>admin/categories" class="stretched-link small text-decoration-none mt-2 d-inline-block text-blue">Manage Catalog</a>
            </div>
        </div>
    <?php endif; ?>

    <?php if (has_permission('blogs', 'view')): ?>
        <!-- Total Blogs -->
        <div class="col">
            <div class="stat-card border-0 shadow-xs h-100" style="border-left: 4px solid #f59e0b !important;">
                <div class="stat-icon" style="color: #f59e0b;"><i class="fas fa-newspaper"></i></div>
                <span class="text-muted small fw-medium d-block mb-1">Total Blogs</span>
                <h3 class="fw-bold text-dark mb-0"><?= $stats['blogs'] ?></h3>
                <a href="<?= BASE_URL ?>admin/blogs" class="stretched-link small text-decoration-none mt-2 d-inline-block text-warning">Manage Articles</a>
            </div>
        </div>
    <?php endif; ?>

    <?php if (has_permission('contacts', 'view')): ?>
        <!-- Total Enquiries -->
        <div class="col">
            <div class="stat-card border-0 shadow-xs h-100" style="border-left: 4px solid #ec4899 !important;">
                <div class="stat-icon" style="color: #ec4899;"><i class="fas fa-envelope-open-text"></i></div>
                <span class="text-muted small fw-medium d-block mb-1">Total Enquiries</span>
                <h3 class="fw-bold text-dark mb-0"><?= $stats['enquiries'] ?></h3>
                <a href="<?= BASE_URL ?>admin/contacts" class="stretched-link small text-decoration-none mt-2 d-inline-block text-pink" style="color: #ec4899;">Manage Enquiries</a>
            </div>
        </div>
    <?php endif; ?>

    <?php if (has_permission('banners', 'view')): ?>
        <!-- Total Banners -->
        <div class="col">
            <div class="stat-card border-0 shadow-xs h-100" style="border-left: 4px solid #06b6d4 !important;">
                <div class="stat-icon" style="color: #06b6d4;"><i class="fas fa-image"></i></div>
                <span class="text-muted small fw-medium d-block mb-1">Total Banners</span>
                <h3 class="fw-bold text-dark mb-0"><?= $stats['banners'] ?></h3>
                <a href="<?= BASE_URL ?>admin/banners" class="stretched-link small text-decoration-none mt-2 d-inline-block text-info" style="color: #06b6d4;">Manage Banners</a>
            </div>
        </div>
    <?php endif; ?>

    <?php if (has_permission('testimonials', 'view')): ?>
        <!-- Total Testimonials -->
        <div class="col">
            <div class="stat-card border-0 shadow-xs h-100" style="border-left: 4px solid #f43f5e !important;">
                <div class="stat-icon" style="color: #f43f5e;"><i class="fas fa-comment-dots"></i></div>
                <span class="text-muted small fw-medium d-block mb-1">Testimonials</span>
                <h3 class="fw-bold text-dark mb-0"><?= $stats['testimonials'] ?></h3>
                <a href="<?= BASE_URL ?>admin/testimonials" class="stretched-link small text-decoration-none mt-2 d-inline-block text-danger" style="color: #f43f5e;">Manage Feedback</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="row">
    <!-- Recent Activity log -->
    <div class="col-lg-8 col-md-7 mb-4">
        <div class="admin-card border-0 shadow-sm h-100">
            <div class="card-header-admin border-0">
                <h5 class="card-title mb-0 fw-bold text-secondary">Recent System Activity Logs</h5>
                <?php if(has_permission('activity_logs', 'view')): ?>
                    <a href="<?= BASE_URL ?>admin/activity-logs" class="btn btn-sm btn-outline-primary rounded-3 px-3 border-0 bg-light">View All</a>
                <?php endif; ?>
            </div>
            <div class="card-body-admin p-0 table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th class="ps-4">User</th>
                            <th>Action Details</th>
                            <th>Module</th>
                            <th>IP Address</th>
                            <th class="pe-4 text-end">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($recentActivities)): ?>
                            <?php foreach ($recentActivities as $act): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 28px; height: 28px; font-size: 10px; font-weight: 600;">
                                                <?= strtoupper(substr($act['user_name'] ?? 'S', 0, 1)) ?>
                                            </div>
                                            <span class="fw-semibold text-dark small-plus"><?= sanitize($act['user_name'] ?? 'System') ?></span>
                                        </div>
                                    </td>
                                    <td class="text-muted small-plus"><?= sanitize($act['action']) ?></td>
                                    <td>
                                        <span class="badge bg-light text-secondary border small text-capitalize"><?= sanitize($act['module'] ?: 'System') ?></span>
                                    </td>
                                    <td class="text-muted small"><?= sanitize($act['ip_address']) ?></td>
                                    <td class="pe-4 text-end text-muted small"><?= date('h:i A', strtotime($act['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5"><i class="fas fa-history d-block fs-2 mb-3"></i>No activities recorded yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Authentication Logs -->
    <div class="col-lg-4 col-md-5 mb-4">
        <div class="admin-card border-0 shadow-sm h-100">
            <div class="card-header-admin border-0">
                <h5 class="card-title mb-0 fw-bold text-secondary">Recent Logins</h5>
            </div>
            <div class="card-body-admin p-4">
                <?php if(!empty($recentLogins)): ?>
                    <div class="timeline">
                        <?php foreach($recentLogins as $login): ?>
                            <?php
                            $isSuccess = strpos($login['action'], 'Logged In') !== false;
                            $isTimeout = strpos($login['action'], 'Timeout') !== false;
                            ?>
                            <div class="d-flex mb-4">
                                <div class="timeline-badge me-3 mt-1 d-flex justify-content-center align-items-center rounded-circle flex-shrink-0" 
                                     style="width: 32px; height: 32px; font-size: 12px;
                                            background: <?= $isSuccess ? 'rgba(16, 185, 129, 0.15)' : ($isTimeout ? 'rgba(245, 158, 11, 0.15)' : 'rgba(239, 68, 68, 0.15)') ?>;
                                            color: <?= $isSuccess ? '#10b981' : ($isTimeout ? '#f59e0b' : '#ef4444') ?>;">
                                    <i class="fas <?= $isSuccess ? 'fa-circle-check' : ($isTimeout ? 'fa-clock-rotate-left' : 'fa-circle-xmark') ?>"></i>
                                </div>
                                <div class="timeline-content">
                                    <span class="d-block text-dark fw-semibold small-plus"><?= sanitize($login['user_name'] ?? 'System') ?></span>
                                    <span class="d-block text-muted small"><?= sanitize($login['action']) ?></span>
                                    <span class="d-block text-muted" style="font-size: 0.72rem;"><?= date('M j, Y, h:i A', strtotime($login['created_at'])) ?> (<?= sanitize($login['ip_address']) ?>)</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-user-clock d-block fs-2 mb-3"></i>
                        <span>No login logs recorded yet.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.small-plus {
    font-size: 0.9rem;
}
.shadow-xs {
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
</style>
