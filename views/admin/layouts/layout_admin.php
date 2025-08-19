<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../../helpers/functions.php';

if (!isAdminLoggedIn()) redirect('/admin');

$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? 'Admin Panel') ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; }
a { text-decoration: none; }

.sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: 240px;
    background: #1f2937; color: #f9fafb; display: flex; flex-direction: column;
    justify-content: space-between; transition: width 0.3s; z-index: 1000; }
.sidebar.collapsed { width: 70px; }
.sidebar h4 { text-align: center; margin: 1rem 0; font-weight: 600; }
.menu-items a { display: flex; align-items: center; padding: 0.75rem 1rem;
    color: #cbd5e1; border-radius: 6px; margin: 0.25rem 0; transition: all 0.2s; }
.menu-items a i { width: 25px; text-align: center; }
.menu-items a span { flex: 1; }
.menu-items a:hover, .menu-items a.active { background: #10b981; color: #fff; font-weight: 500; }
.sidebar .logout { padding: 0.75rem; text-align: center; }

.top-navbar { height: 60px; padding: 0 1.5rem; background: #fff;
    display: flex; align-items: center; justify-content: space-between;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 900; }
.user-menu { display: flex; align-items: center; gap: 1rem; }
.user-menu img { object-fit: cover; border-radius: 50%; }

.main-content { margin-left: 240px; padding: 2rem; transition: margin-left 0.3s; }
.sidebar.collapsed ~ .main-content { margin-left: 70px; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
.breadcrumb { background: transparent; padding: 0; margin-bottom: 0; }

.card { border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }

.flash-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.flash-alert {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-width: 280px;
    max-width: 360px;
    padding: 14px 18px;
    border-radius: 10px;
    color: #fff;
    font-size: 14px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.25);
    transform: translateX(120%);
    opacity: 0;
    transition: all 0.5s ease;
    position: relative;
}
.flash-alert.show { opacity: 1; transform: translateX(0); }

.flash-alert.success { background: #4CAF50; }
.flash-alert.error { background: #F44336; }
.flash-alert.warning { background: #FF9800; }


.flash-alert i { margin-right: 10px; font-size: 18px; }

.flash-alert .close-btn {
    background: transparent;
    border: none;
    color: #fff;
    font-size: 16px;
    cursor: pointer;
    margin-left: 10px;
    font-weight: bold;
}
.flash-alert .text { flex: 1; }

@media (max-width: 992px) {
    .sidebar { width: 70px; }
    .main-content { margin-left: 70px; }
}
</style>
</head>
<body>


<div class="sidebar" id="sidebar">
    <div>
        <h4 class="sidebar-title">Admin</h4>
        <div class="menu-items">
            <?php 
            $menu = [
                ['url'=>'/admin/dashboard','icon'=>'fa-tachometer-alt','label'=>'Dashboard'],
                ['url'=>'/admin/users','icon'=>'fa-users','label'=>'Users'],
                ['url'=>'/admin/destinations','icon'=>'fa-map-marker-alt','label'=>'Destinations'],
                ['url'=>'/admin/tour_categories','icon'=>'fa-list','label'=>'Tour Categories'],
                ['url'=>'/admin/tours','icon'=>'fa-plane-departure','label'=>'Tours'],
                ['url'=>'/admin/bookings','icon'=>'fa-book','label'=>'Bookings'],
                ['url'=>'/admin/contacts','icon'=>'fa-envelope','label'=>'Contacts'],
               
            ];
            foreach($menu as $item):
                $active = ($currentPath === $item['url'] || strpos($currentPath, $item['url']) === 0) ? 'active' : '';
            ?>
            <a href="<?= $item['url'] ?>" class="<?= $active ?>">
                <i class="fas <?= $item['icon'] ?>"></i><span><?= $item['label'] ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="logout">
        <a href="/admin/logout" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="top-navbar">
        <h2 class="page-title"></h2>
        <div class="user-menu">
            <span>Xin chào, <strong><?= htmlspecialchars($_SESSION['user']['username'] ?? '') ?></strong></span>
            <i class="fas fa-bell"></i>
            <img src="/assets/uploads/avatars/avt_macdinh.jpg" 
                 alt="avatar" width="35" height="35">
        </div>
    </div>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
            <?php if(!empty($pageTitle)): ?>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($pageTitle) ?></li>
            <?php endif; ?>
        </ol>
    </nav>

    <div class="flash-container" id="flash-container"></div>

    <?= $content ?? '<div class="card p-4">Welcome to Admin Panel</div>' ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() { document.getElementById('sidebar').classList.toggle('collapsed'); }


document.addEventListener("DOMContentLoaded", function() {
    const container = document.getElementById('flash-container');
    <?php if(!empty($_SESSION['flash_message'])): ?>
        <?php 
            $messages = is_array($_SESSION['flash_message'][0] ?? null) ? $_SESSION['flash_message'] : [$_SESSION['flash_message']];
            unset($_SESSION['flash_message']);
        ?>
        <?php foreach($messages as $msg): ?>
            const alertEl = document.createElement('div');
            let icon = '';
            switch('<?= $msg['type'] ?>'){
                case 'success': icon = '<i class="fas fa-check-circle"></i>'; break;
                case 'error': icon = '<i class="fas fa-times-circle"></i>'; break;
                case 'warning': icon = '<i class="fas fa-exclamation-triangle"></i>'; break;
            }
            alertEl.className = 'flash-alert <?= $msg['type'] ?>';
            alertEl.innerHTML = `<div class="text">${icon} <?= $msg['text'] ?></div>
                                 <button class="close-btn">&times;</button>`;
            container.appendChild(alertEl);

            setTimeout(() => { alertEl.classList.add('show'); }, 100);

            setTimeout(() => { alertEl.classList.remove('show'); 
                               setTimeout(()=>alertEl.remove(),500);
                             }, 4500);

            alertEl.querySelector('.close-btn').addEventListener('click', () => {
                alertEl.classList.remove('show');
                setTimeout(()=>alertEl.remove(),500);
            });
        <?php endforeach; ?>
    <?php endif; ?>
});
</script>
</body>
</html>
