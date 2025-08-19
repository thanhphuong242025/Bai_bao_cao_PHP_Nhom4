<?php
$avatarFile = $user['avatar'] ?? '';
$projectRoot = dirname(__DIR__, 3);
$avatarPath = $projectRoot . '/public/assets/uploads/avatars/' . $avatarFile;

if (!empty($avatarFile) && file_exists($avatarPath)) {
    $avatarUrl = '/assets/uploads/avatars/' . $avatarFile;
} else {
    $avatarUrl = '/assets/uploads/avatars/avt_macdinh.jpg';
}

$avatarUrl .= '?t=' . time();

?>

<div class="container my-4" style="max-width: 900px;">
  <div class="card shadow rounded-3">
    <div class="row g-0">
      
      <div class="col-md-4 border-end p-4 text-center">
        <h5 class="mb-3 text-primary small">Ảnh đại diện</h5>

        <img 
          id="avatarPreview"
          src="<?= htmlspecialchars($avatarUrl) ?>" 
          alt="Avatar" 
          class="rounded-circle img-fluid mb-3"
          style="max-width: 130px; height: 130px; object-fit: cover;"
        >

        <form id="avatarForm" method="POST" action="/profile/view" enctype="multipart/form-data" class="mb-3">
          <input type="hidden" name="action" value="upload_avatar">
          <input 
            type="file" 
            id="avatarInput" 
            name="avatar" 
            accept="image/*" 
            style="display:none;"
          >
          <button type="button" id="btnUpload" class="btn btn-primary btn-sm w-100 py-1">
            <i class="fas fa-upload me-1"></i> Tải lên
          </button>
        </form>

        <script>
          const avatarInput = document.getElementById('avatarInput');
          const avatarForm = document.getElementById('avatarForm');
          const btnUpload = document.getElementById('btnUpload');

          btnUpload.addEventListener('click', () => avatarInput.click());

          avatarInput.addEventListener('change', () => {
            if (avatarInput.files.length > 0) {
              avatarForm.submit();
            }
          });
        </script>
        
        <?php if (!empty($user['avatar']) && $user['avatar'] !== 'avt_macdinh.jpg'): ?>
        <form method="POST" action="" onsubmit="return confirm('Bạn chắc chắn muốn xóa ảnh đại diện?');">
            <input type="hidden" name="action" value="delete_avatar">
            <button type="submit" class="btn btn-danger btn-sm my-2 w-100">
                <i class="fas fa-trash-alt me-1"></i> Xóa avatar
            </button>
        </form>
        <?php endif; ?>


        <button type="button" class="btn btn-outline-secondary btn-sm my-3 w-100 py-1 small" id="btnChangePassword">
          <i class="fas fa-key me-1"></i> Đổi mật khẩu
        </button>
      </div>

      <div class="col-md-8 p-4">
        <h5 class="mb-3 text-primary small">Thông tin cá nhân</h5>

        <form method="POST" action="/profile/view" novalidate>
          <input type="hidden" name="action" value="update_info">

          <div class="mb-2">
            <label for="username" class="form-label fw-semibold small">Tên đăng nhập</label>
            <div class="input-group input-group-sm">
              <span class="input-group-text"><i class="fas fa-user"></i></span>
              <input type="text" id="username" class="form-control form-control-sm" 
                     value="<?= htmlspecialchars($user['username'] ?? '') ?>" disabled>
            </div>
          </div>

          <div class="mb-2">
            <label for="full_name" class="form-label fw-semibold small">Họ và tên <span class="text-danger">*</span></label>
            <div class="input-group input-group-sm">
              <span class="input-group-text"><i class="fas fa-id-card"></i></span>
              <input type="text" id="full_name" name="full_name" class="form-control form-control-sm" 
                     required placeholder="Nhập họ và tên" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>">
            </div>
          </div>

          <div class="mb-2">
            <label for="email" class="form-label fw-semibold small">Email <span class="text-danger">*</span></label>
            <div class="input-group input-group-sm">
              <span class="input-group-text"><i class="fas fa-envelope"></i></span>
              <input type="email" id="email" name="email" class="form-control form-control-sm" 
                     required placeholder="example@mail.com" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
            </div>
          </div>

          <div class="mb-2">
            <label for="phone" class="form-label fw-semibold small">Số điện thoại</label>
            <div class="input-group input-group-sm">
              <span class="input-group-text"><i class="fas fa-phone"></i></span>
              <input type="tel" id="phone" name="phone" class="form-control form-control-sm" 
                     placeholder="+84901234567" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
            </div>
            <small class="text-muted" style="font-size: 0.7rem;">Ví dụ: +0901234567</small>
          </div>

          <div class="mb-3">
            <label for="address" class="form-label fw-semibold small">Địa chỉ</label>
            <textarea id="address" name="address" rows="2" class="form-control form-control-sm" 
                      placeholder="Nhập địa chỉ"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
          </div>

          <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold py-1">
              <i class="fas fa-save me-1"></i> Lưu
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="/profile/view" class="modal-content" novalidate>
      <input type="hidden" name="action" value="change_password">
      <div class="modal-header">
        <h5 class="modal-title" id="changePasswordModalLabel">Đổi mật khẩu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="old_password" class="form-label">Mật khẩu cũ</label>
          <input type="password" name="old_password" id="old_password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="new_password" class="form-label">Mật khẩu mới</label>
          <input type="password" name="new_password" id="new_password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="confirm_password" class="form-label">Xác nhận mật khẩu mới</label>
          <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        <button type="submit" class="btn btn-primary">Đổi mật khẩu</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.getElementById('btnChangePassword').addEventListener('click', function() {
    new bootstrap.Modal(document.getElementById('changePasswordModal')).show();
  });
</script>
