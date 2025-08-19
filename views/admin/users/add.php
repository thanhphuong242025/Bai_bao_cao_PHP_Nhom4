<div class="container my-4" style="max-width: 500px;">
    <div class="card shadow rounded-3 p-4">
        <h2 class="mb-4 text-center text-primary fw-bold">Thêm người dùng mới</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $err): ?>
                    <div><?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form id="addUserForm" method="post" novalidate autocomplete="off">
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">Tên đăng nhập <span class="text-danger">*</span></label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Nhập tên đăng nhập" required autocomplete="off">
                <div class="invalid-feedback">Vui lòng nhập tên đăng nhập.</div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                <input type="email" id="email" name="email" class="form-control" placeholder="example@mail.com" required autocomplete="off">
                <div class="invalid-feedback">Vui lòng nhập email hợp lệ.</div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Mật khẩu <span class="text-danger">*</span></label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Nhập mật khẩu" required autocomplete="new-password">
                <div class="invalid-feedback">Vui lòng nhập mật khẩu.</div>
            </div>

            <div class="mb-4">
                <label for="role_id" class="form-label fw-semibold">Vai trò</label>
                <select id="role_id" name="role_id" class="form-select">
                    <option value="2" selected>Người dùng</option>
                    <option value="1">Admin</option>
                </select>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-success px-4"><i class="fas fa-save me-1"></i> Thêm</button>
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
                Người dùng đã được thêm thành công!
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

    const form = document.getElementById('addUserForm');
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

        form.reset();
        form.classList.remove('was-validated');
    }
})();
</script>
