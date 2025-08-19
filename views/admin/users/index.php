<?php
$roles = [
    1 => 'Admin',
    2 => 'User',
];

usort($users, fn($a, $b) => $b['role_id'] <=> $a['role_id']);

$totalUsers = count($users);
$perPage = 9;
$totalPages = ceil($totalUsers / $perPage);
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$start = ($page - 1) * $perPage;
$usersPage = array_slice($users, $start, $perPage);

$success = $_SESSION['success'] ?? null;
unset($_SESSION['success']);
?>

<div class="mb-4 mt-3">
    <h5 class="fw-bold">Danh sách Người dùng (Tổng: <?= $totalUsers ?>)</h5>
</div>

<div class="d-flex flex-wrap gap-2 mb-3">
    <input type="text" id="searchInput" class="form-control form-control-sm flex-grow-1" placeholder="Tìm kiếm tên, username, email...">
    <a href="/admin/users/add" class="btn btn-success btn-sm shadow-sm">
        <i class="fas fa-plus me-1"></i> Thêm
    </a>
</div>

<div class="row row-cols-1 row-cols-md-3 g-4" id="usersContainer">
<?php if(!empty($usersPage)): ?>
    <?php foreach($usersPage as $user):
        $avatarFile = $user['avatar'] ?? '';
        $avatarPath = __DIR__ . '/../public/assets/uploads/avatars/' . $avatarFile;
        $avatarUrl = (!empty($avatarFile) && file_exists($avatarPath))
            ? '/assets/uploads/avatars/' . $avatarFile
            : '/assets/uploads/avatars/avt_macdinh.jpg';
        $avatarUrl .= '?t=' . time();
    ?>
    <div class="col user-card">
        <div class="card shadow-sm h-100 border-0 rounded-3">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="text-center mb-3">
                    <img src="<?= $avatarUrl ?>" class="rounded-circle mb-2" alt="Avatar" width="80" height="80">
                    <h5 class="card-title mb-1"><?= htmlspecialchars($user['full_name'] ?? 'Unnamed') ?></h5>
                    <p class="text-muted mb-1"><?= htmlspecialchars($user['username']) ?></p>
                    <p class="text-muted mb-2 small"><?= htmlspecialchars($user['email']) ?></p>
                </div>

                <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
                    <span class="badge text-white px-2 py-1" style="background-color: <?= $user['role_id']==1?'#0d6efd':'#6c757d' ?>">
                        <?= $roles[$user['role_id']] ?? 'Unknown' ?>
                    </span>
                    <span class="badge text-white px-2 py-1" style="background-color: <?= $user['status']=='active'?'#28a745':'#6c757d' ?>">
                        <?= ucfirst($user['status']) ?>
                    </span>
                </div>

                <p class="text-muted small text-center mb-3">Ngày tạo: <?= date('d/m/Y H:i', strtotime($user['created_at'])) ?></p>

                <?php if($user['role_id'] != 1): ?>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="/admin/users/edit/<?= $user['user_id'] ?>" class="btn btn-sm btn-primary flex-fill">
                        <i class="fas fa-edit me-1"></i> Sửa
                    </a>
                    <form method="post" action="/admin/users/delete/<?= $user['user_id'] ?>" class="flex-fill">
                        <button type="submit" class="btn btn-sm btn-danger w-100">
                            <i class="fas fa-trash me-1"></i> Xóa
                        </button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="col">
        <div class="alert alert-info text-center">Chưa có người dùng nào</div>
    </div>
<?php endif; ?>
</div>

<?php if($totalPages > 1): ?>
<nav aria-label="Page navigation">
    <ul class="pagination justify-content-center mt-4">
        <?php for($i=1; $i<=$totalPages; $i++): ?>
            <li class="page-item <?= $i==$page ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>

<style>
.card:hover { transform: translateY(-4px); transition: 0.3s; }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
const searchInput = document.getElementById('searchInput');
searchInput.addEventListener('input', () => {
    const filter = searchInput.value.toLowerCase();
    document.querySelectorAll('.user-card').forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(filter) ? '' : 'none';
    });
});

<?php if($success): ?>
if ("Notification" in window) {
    if (Notification.permission === "granted") {
        new Notification("Thông báo", { body: <?= json_encode($success) ?> });
    } else if (Notification.permission !== "denied") {
        Notification.requestPermission().then(permission => {
            if (permission === "granted") {
                new Notification("Thông báo", { body: <?= json_encode($success) ?> });
            }
        });
    }
}
<?php endif; ?>
