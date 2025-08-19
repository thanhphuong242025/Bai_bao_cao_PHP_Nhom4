<?php
function redirect($url) {
    header("Location: $url");
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['user']);
}
function isAdminLoggedIn() {
    return isset($_SESSION['user']) && ($_SESSION['user']['role_id'] ?? 0) == 1;
}

if (!function_exists('getUserAvatar')) {
    function getUserAvatar($user)
    {
        $default = 'avt_macdinh.jpg';
        $file = !empty($user['avatar']) ? $user['avatar'] : $default;
        // Thêm timestamp để tránh cache khi đổi ảnh
        return '/assets/uploads/avatars/' . $file . '?t=' . time();
    }
}
