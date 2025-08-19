<h1 class="h5 mb-4"><?= $pageTitle ?? 'Thêm địa điểm mới' ?></h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger py-2 px-3 small">
        <ul class="mb-0">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="mb-3 small">
    <div class="mb-3">
        <label for="name" class="form-label fw-medium">Tên địa điểm</label>
        <input type="text" id="name" name="name" class="form-control form-control-sm" 
               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" 
               placeholder="Nhập tên địa điểm" required autocomplete="off">
    </div>

    <div class="mb-3">
        <label for="image" class="form-label fw-medium">Ảnh (tùy chọn)</label>
        <input type="file" id="image" name="image" class="form-control form-control-sm" accept="image/*">
        <div class="mt-2">
            <img id="preview" src="#" alt="Preview ảnh" class="rounded" style="max-width:120px; display:none;">
        </div>
    </div>

    <div class="d-flex align-items-center">
        <button type="submit" class="btn btn-success btn-sm me-2">
            <i class="fa fa-plus"></i> Thêm
        </button>
        <a href="/admin/destinations" class="btn btn-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Quay lại
        </a>
    </div>
</form>

<script>
document.getElementById('image').addEventListener('change', function(event) {
    const preview = document.getElementById('preview');
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'inline-block';
        }
        reader.readAsDataURL(file);
    } else {
        preview.src = '#';
        preview.style.display = 'none';
    }
});
</script>
