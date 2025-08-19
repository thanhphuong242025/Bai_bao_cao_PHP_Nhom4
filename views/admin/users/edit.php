<div class="container my-4" style="max-width: 500px;">
    <div class="card shadow rounded-3 p-4">
        <h2 class="mb-4 text-center text-primary fw-bold">Sửa thông tin người dùng</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $err): ?>
                    <div><?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form id="editUserForm" method="post" novalidate>
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">Tên đăng nhập</label>
                <input type="text" id="username" class="form-control" 
                       value="<?= htmlspecialchars($user['username'] ?? '') ?>" disabled>
            </div>

            <div class="mb-3">
                <label for="full_name" class="form-label fw-semibold">Họ tên</label>
                <input type="text" id="full_name" name="full_name" class="form-control" 
                       placeholder="Nhập họ tên" value="<?= htmlspecialchars($_POST['full_name'] ?? $user['full_name'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                <input type="email" id="email" name="email" class="form-control" 
                       placeholder="example@mail.com" value="<?= htmlspecialchars($_POST['email'] ?? $user['email'] ?? '') ?>" required>
                <div class="invalid-feedback">Vui lòng nhập email hợp lệ.</div>
            </div>

            <div class="mb-3">
                <label for="role_id" class="form-label fw-semibold">Vai trò</label>
                <select id="role_id" name="role_id" class="form-select">
                    <option value="2" <?= (($_POST['role_id'] ?? $user['role_id'] ?? '') == 2 ? 'selected':'') ?>>Người dùng</option>
                    <option value="1" <?= (($_POST['role_id'] ?? $user['role_id'] ?? '') == 1 ? 'selected':'') ?>>Admin</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="status" class="form-label fw-semibold">Trạng thái</label>
                <select id="status" name="status" class="form-select">
                    <option value="active" <?= (($_POST['status'] ?? $user['status'] ?? '')=='active'?'selected':'') ?>>Active</option>
                    <option value="inactive" <?= (($_POST['status'] ?? $user['status'] ?? '')=='inactive'?'selected':'') ?>>Inactive</option>
                    <option value="disabled" <?= (($_POST['status'] ?? $user['status'] ?? '')=='disabled'?'selected':'') ?>>Disabled</option>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-1"></i> Lưu</button>
                <a href="/admin/users" class="btn btn-secondary px-4"><i class="fas fa-times me-1"></i> Hủy</a>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($success)): ?>
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1100;">
    <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                Thông tin người dùng đã được cập nhật thành công!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
(() => {
    'use strict';

    const form = document.getElementById('editUserForm');
    form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });

    const toastEl = document.getElementById('successToast');
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();
    }
})();
</script>
