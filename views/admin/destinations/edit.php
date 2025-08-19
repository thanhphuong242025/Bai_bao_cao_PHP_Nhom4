<h1 class="h5 mb-4"><?= $pageTitle ?? 'Sửa địa điểm' ?></h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger py-2 px-3 small">
        <ul class="mb-0">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="mb-3 small" autocomplete="off">
    <div class="mb-3">
        <label for="name" class="form-label fw-medium">Tên địa điểm</label>
        <input type="text" id="name" name="name" class="form-control form-control-sm" 
               value="<?= htmlspecialchars($destination['name'] ?? '') ?>" 
               placeholder="Nhập tên địa điểm" required autocomplete="off">
    </div>

    <div class="mb-3">
        <label class="form-label fw-medium">Ảnh hiện tại</label><br>
        <?php if (!empty($destination['image'])): ?>
            <img src="/assets/uploads/destinations/<?= htmlspecialchars($destination['image']) ?>" 
                 alt="<?= htmlspecialchars($destination['name']) ?>" 
                 class="rounded mb-2" style="max-width:120px; height:auto;">
        <?php else: ?>
            <span class="text-muted fst-italic">Chưa có ảnh</span>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="image" class="form-label fw-medium">Đổi ảnh mới (tùy chọn)</label>
        <input type="file" id="image" name="image" class="form-control form-control-sm" accept="image/*">
        <div class="mt-2">
            <img id="preview" src="#" alt="Preview ảnh" class="rounded" style="max-width:120px; display:none;">
        </div>
    </div>

    <div class="d-flex align-items-center">
        <button type="submit" class="btn btn-primary btn-sm me-2">
            <i class="fa fa-save"></i> Cập nhật
        </button>
        <a href="/admin/destinations" class="btn btn-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Quay lại
        </a>
    </div>
</form>

<script>
    document.getElementById('image').addEventListener('change', function(e){
        const preview = document.getElementById('preview');
        const file = e.target.files[0];
        if(file){
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'inline-block';
        } else {
            preview.style.display = 'none';
        }
    });
</script>
