<?php
session_start();
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../config/Database.php';

if (isAdminLoggedIn()) {
    redirect('/admin/dashboard');
}

require_once __DIR__ . '/../views/admin/auth/login.php';
