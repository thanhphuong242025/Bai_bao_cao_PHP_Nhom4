<h1 class="mb-3"></h1>

<a href="/admin/tour_categories/add" class="btn btn-success btn-sm mb-3">
    <i class="fa fa-plus"></i> Thêm danh mục
</a>

<div class="table-responsive">
    <table class="table table-borderless table-hover align-middle">
        <thead class="bg-secondary text-white">
            <tr>
                <th>Tên danh mục</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $c): ?>
                    <tr class="align-middle">
                        <td class="fw-medium"><?= htmlspecialchars($c['name']) ?></td>
                        <td>
                            <a href="/admin/tour_categories/edit/<?= $c['category_id'] ?>" 
                               class="btn btn-sm btn-outline-primary me-1">
                                <i class="fa fa-edit"></i>
                            </a>
                            <a href="/admin/tour_categories/delete/<?= $c['category_id'] ?>" 
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Bạn có chắc muốn xóa danh mục này?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="2" class="text-center text-muted py-3">Chưa có danh mục nào</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
