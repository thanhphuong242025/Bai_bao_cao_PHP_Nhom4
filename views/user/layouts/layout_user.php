<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../../helpers/functions.php';

$user = $_SESSION['user'] ?? null;
$avatarUrl = getUserAvatar($user);
$requestUri = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

function isActive($path, $currentUri) {
    $path = rtrim($path, '/');
    if ($path === '') {
        return ($currentUri === '' || $currentUri === '/') ? 'active' : '';
    }
    return strpos($currentUri, $path) === 0 ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Website Đặt Tour Du Lịch' ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    :root {
        --primary: #009688; 
        --secondary: #ffffff; 
        --accent: #FFC107; 
        --dark: #000000; 
        --light: #ffffff;
    }
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f8f9fa;
        color: var(--dark);
    }

    .topbar {
        background-color: var(--secondary);
        color: var(--dark);
        font-size: 0.9rem;
        border-bottom: 1px solid #ddd;
    }
    .topbar a {
        color: var(--dark);
        text-decoration: none;
    }
    .topbar a:hover {
        color: var(--primary);
    }

    .navbar-main {
        background-color: var(--primary);
    }
    .navbar-main .nav-link {
        color: var(--light);
        transition: 0.3s;
    }

    .navbar-main .nav-link:hover {
        color: var(--accent);
    }
    .navbar-main .navbar-nav .nav-link.active {
        color: var(--accent) !important;
        font-weight: bold;
    }

    .dropdown-menu {
        background-color: #ffffff !important;
        transition: none !important;
    }
    .dropdown-menu .dropdown-item {
        color: var(--dark);
    }
    .dropdown-menu .dropdown-item:hover,
    .dropdown-menu .dropdown-item:focus,
    .dropdown-menu .dropdown-item:active {
        background-color: #f8f9fa !important;
        color: var(--primary) !important;
    }

    footer {
        background-color: var(--primary);
        color: var(--light);
    }
    footer small {
        color: #e0e0e0;
    }
    </style>
</head>
<body>

<div class="topbar py-1">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-phone-alt me-1"></i> 0123 456 789
            <span class="mx-2">|</span>
            <i class="fas fa-envelope me-1"></i> <a href="mailto:support@tourtravel.com">support@tourtravel.com</a>
        </div>
        <div class="d-flex align-items-center">
            <button class="btn btn-link text-dark me-3 p-0">
                <i class="fas fa-search fs-6"></i>
            </button>
            <div class="dropdown">
                <a href="#" class="dropdown-toggle d-flex align-items-center text-dark" id="userMenu" data-bs-toggle="dropdown">
                    <img src="<?= htmlspecialchars($avatarUrl) ?>" alt="Avatar"
                         class="rounded-circle me-2" style="width:30px;height:30px;object-fit:cover;">
                    <span><?= $user ? htmlspecialchars($user['username'] ?? $user['full_name'] ?? 'User') : 'Tài khoản' ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <?php if ($user): ?>
                        <li><a class="dropdown-item" href="/profile/view">Tài khoản</a></li>
                        <li><a class="dropdown-item" href="/profile/lstour">Lịch sử đặt Tour</a></li>
                        <li><a class="dropdown-item text-danger" href="/logout">Đăng xuất</a></li>
                    <?php else: ?>
                        <li><a class="dropdown-item" href="/login">Đăng nhập</a></li>
                        <li><a class="dropdown-item" href="/register">Đăng ký</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-main">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="/">
            <i class="fas fa-plane-departure me-2"></i>Travel
        </a>
        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto fw-semibold">
                <li class="nav-item mx-3"><a class="nav-link <?= isActive('', $requestUri) ?>" href="/">Trang chủ</a></li>
                <li class="nav-item mx-3"><a class="nav-link <?= isActive('/gioi-thieu', $requestUri) ?>" href="/gioi-thieu">Giới thiệu</a></li>
                <li class="nav-item mx-3"><a class="nav-link <?= isActive('/tours', $requestUri) ?>" href="/tours">Tours</a></li>
                <li class="nav-item mx-3"><a class="nav-link <?= isActive('/diem-den', $requestUri) ?>" href="/diem-den">Điểm đến</a></li>
                <li class="nav-item mx-3"><a class="nav-link <?= isActive('/contacts', $requestUri) ?>" href="/contacts">Liên hệ</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-1">
    <?= $content ?? '' ?>
</main>

<footer class="py-4 text-center">
    <div class="container">
        <p class="mb-1">&copy; <?= date('Y') ?> TourTravel. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
