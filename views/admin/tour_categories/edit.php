<h1 class="h5 mb-4"><?= $pageTitle ?? 'Sửa danh mục tour' ?></h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger py-2 px-3 small">
        <ul class="mb-0">
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" class="mb-3 small">
    <div class="mb-3">
        <label for="name" class="form-label fw-medium">Tên danh mục</label>
        <input type="text" id="name" name="name" class="form-control form-control-sm" 
               value="<?= htmlspecialchars($_POST['name'] ?? $category['name'] ?? '') ?>" 
               placeholder="Nhập tên danh mục" required autocomplete="off">
    </div>

    <div class="d-flex align-items-center">
        <button type="submit" class="btn btn-primary btn-sm me-2">
            <i class="fa fa-save"></i> Cập nhật
        </button>
        <a href="/admin/tour_categories" class="btn btn-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Quay lại
        </a>
    </div>
</form>
