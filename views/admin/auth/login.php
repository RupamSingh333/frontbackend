<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> | <?= sanitize($settings['website_name'] ?? 'Admin Panel') ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 40px;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
            color: #f1f5f9;
        }
        .login-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-logo img {
            max-height: 55px;
            object-fit: contain;
        }
        .input-group {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .input-group:focus-within {
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.25);
        }
        .input-group-text {
            background: transparent;
            border: none;
            color: #64748b;
            padding-left: 15px;
        }
        .form-control {
            background: transparent;
            border: none;
            color: #f1f5f9;
            padding: 12px 15px;
        }
        .form-control:focus {
            background: transparent;
            color: #fff;
            box-shadow: none;
            border: none;
        }
        .form-control::placeholder {
            color: #475569;
        }
        .btn-submit {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            color: #fff;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.4);
        }
        .form-check-input {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
        }
        .form-check-input:checked {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }
        .text-link {
            color: #60a5fa;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .text-link:hover {
            color: #93c5fd;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-logo">
            <?php if(!empty($settings['logo'])): ?>
                <img src="<?= UPLOAD_URL . 'settings/' . $settings['logo'] ?>" alt="Logo" class="mb-2">
            <?php else: ?>
                <h2 class="fw-bold mb-1"><i class="fas fa-shield-halved text-primary me-2"></i><?= sanitize($settings['website_name'] ?? 'Admin Panel') ?></h2>
            <?php endif; ?>
            <p class="text-muted small">Access administrative command center</p>
        </div>

        <form id="loginForm" action="<?= BASE_URL ?>admin/login" method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label text-muted small fw-medium">Username or Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user-circle"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="admin or admin@example.com" required autocomplete="username">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label text-muted small fw-medium">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required autocomplete="current-password">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="rememberMe">
                    <label class="form-check-label text-muted small" for="rememberMe">Remember me</label>
                </div>
                <a href="<?= BASE_URL ?>admin/forgot-password" class="text-link small">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-submit w-100 mb-2">
                <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                <i class="fas fa-arrow-right-to-bracket me-2"></i>Sign In
            </button>
        </form>
    </div>

    <!-- jQuery & SweetAlert2 -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Session timeout detection
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('timeout')) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Session Expired',
                    text: 'Your security token timed out due to inactivity. Please log back in.',
                    confirmButtonColor: '#4f46e5'
                });
            }

            $('#loginForm').on('submit', function(e) {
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
                                title: 'Welcome Back!',
                                text: response.message,
                                timer: 1200,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = response.redirect;
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Login Denied',
                                text: response.message,
                                confirmButtonColor: '#ef4444'
                            });
                            btn.prop('disabled', false);
                            spinner.addClass('d-none');
                        }
                    },
                    error: function(xhr) {
                        let errMsg = 'Connection failed. Please try again.';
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
        });
    </script>
</body>
</html>
