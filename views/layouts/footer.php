<?php
// views/layouts/footer.php
$settings = get_settings();
?>
            </div><!-- /.container-fluid -->
        </div><!-- /#page-content-wrapper -->
    </div><!-- /#wrapper -->

    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-bottom px-4">
                    <h5 class="modal-title fw-bold text-dark" id="changePasswordModalLabel"><i class="fas fa-lock me-2 text-primary"></i>Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="changePasswordForm" action="<?= BASE_URL ?>admin/change-password" method="POST">
                    <?= csrf_field() ?>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-medium">Current Password</label>
                            <input type="password" name="old_password" class="form-control px-3 py-2" style="border-radius: 8px;" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-medium">New Password</label>
                            <input type="password" name="new_password" class="form-control px-3 py-2" style="border-radius: 8px;" required minlength="6">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-medium">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control px-3 py-2" style="border-radius: 8px;" required minlength="6">
                        </div>
                    </div>
                    <div class="modal-footer border-top px-4 py-3 bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                        <button type="button" class="btn btn-secondary border-0 px-3 py-2 rounded-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-3 py-2 rounded-3 border-0 bg-primary-gradient">
                            <span class="spinner-border spinner-border-sm d-none me-1" role="status" aria-hidden="true"></span>
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables & Plugins -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- CKEditor 5 (Classic editor) -->
    <script src="https://cdn.jsdelivr.net/水源/ckeditor5/38.1.0/classic/ckeditor.js" onerror="this.onerror=null;this.src='https://cdn.ckeditor.com/ckeditor5/38.1.0/classic/ckeditor.js';"></script>
    
    <!-- Custom Admin JS -->
    <script src="<?= BASE_URL ?>assets/js/admin.js?v=<?= time() ?>"></script>

    <script>
    $(document).ready(function() {
        // Toggle Sidebar
        $("#sidebarToggle").click(function(e) {
            e.preventDefault();
            $("#wrapper").toggleClass("toggled");
            if ($("#wrapper").hasClass("toggled")) {
                $("#sidebar-wrapper").css("margin-left", "-260px");
                $("#page-content-wrapper").css("margin-left", "0").css("width", "100%");
            } else {
                $("#sidebar-wrapper").css("margin-left", "0");
                $("#page-content-wrapper").css("margin-left", "260px").css("width", "calc(100% - 260px)");
            }
        });

        // Change Password AJAX form
        $("#changePasswordForm").submit(function(e) {
            e.preventDefault();
            const form = $(this);
            const btn = form.find('button[type="submit"]');
            const spinner = btn.find('.spinner-border');

            btn.prop('disabled', true);
            spinner.removeClass('d-none');

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            confirmButtonColor: '#4f46e5'
                        }).then(() => {
                            form[0].reset();
                            bootstrap.Modal.getInstance(document.getElementById('changePasswordModal')).hide();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message,
                            confirmButtonColor: '#ef4444'
                        });
                    }
                    btn.prop('disabled', false);
                    spinner.addClass('d-none');
                },
                error: function(xhr) {
                    let errMsg = 'Failed to update password.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errMsg,
                        confirmButtonColor: '#ef4444'
                    });
                    btn.prop('disabled', false);
                    spinner.addClass('d-none');
                }
            });
        });
        
        // Log out alert
        $("#logoutBtn").click(function(e) {
            e.preventDefault();
            const logoutUrl = $(this).attr('href');
            Swal.fire({
                title: 'Sign Out?',
                text: "Are you sure you want to end your current administration session?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Sign Out'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: logoutUrl,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            Swal.fire({
                                title: 'Logged Out',
                                text: 'Your session has been securely closed.',
                                icon: 'success',
                                showConfirmButton: false,
                                timer: 1000
                            }).then(() => {
                                window.location.href = response.redirect;
                            });
                        },
                        error: function() {
                            // Direct redirect fallback
                            window.location.href = logoutUrl;
                        }
                    });
                }
            });
        });
    });
    </script>
</body>
</html>
