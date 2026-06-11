<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Access Denied | <?= sanitize($settings['website_name'] ?? 'Admin Panel') ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Outfit', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-container {
            max-width: 500px;
            width: 100%;
            padding: 40px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            text-align: center;
            border: 1px solid rgba(0,0,0,0.03);
        }
        .icon-shield {
            font-size: 72px;
            color: #dc3545;
            background: rgba(220, 53, 69, 0.1);
            width: 120px;
            height: 120px;
            line-height: 120px;
            border-radius: 50%;
            margin: 0 auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-back {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            color: #fff;
            border: none;
            padding: 12px 24px;
            font-weight: 500;
            border-radius: 30px;
            transition: all 0.3s ease;
        }
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.4);
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="icon-shield">
            <i class="fas fa-shield-halved"></i>
        </div>
        <h1 class="fw-bold text-dark display-6 mb-2">Access Denied</h1>
        <p class="text-muted mb-4">You do not have the required role privileges to access this administrative resource. Please contact your manager or system administrator.</p>
        <a href="<?= BASE_URL ?>admin/dashboard" class="btn btn-back shadow">
            <i class="fas fa-house me-2"></i> Return to Dashboard
        </a>
    </div>
</body>
</html>
