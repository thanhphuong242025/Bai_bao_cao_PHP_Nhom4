<a href="/admin/destinations/add" class="btn btn-success btn-sm my-3">
    <i class="fa fa-plus"></i> Thêm địa điểm
</a>

<div class="table-responsive">
    <table class="table table-borderless table-hover align-middle">
        <thead class="bg-secondary text-white">
            <tr>
                <th>Tên địa điểm</th>
                <th>Ảnh</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($destinations)): ?>
                <?php foreach ($destinations as $d): ?>
                    <tr class="align-middle">
                        <td class="fw-medium"><?= htmlspecialchars($d['name']) ?></td>
                        <td>
                            <?php if (!empty($d['image'])): ?>
                                <img src="/assets/uploads/destinations/<?= htmlspecialchars($d['image']) ?>" 
                                     alt="<?= htmlspecialchars($d['name']) ?>" 
                                     class="rounded" style="max-width:70px; height:auto;">
                            <?php else: ?>
                                <span class="text-muted fst-italic">Chưa có ảnh</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted"><?= $d['created_at'] ?? '' ?></td>
                        <td>
                            <a href="/admin/destinations/edit/<?= $d['id'] ?>" 
                               class="btn btn-sm btn-outline-primary me-1">
                                <i class="fa fa-edit"></i>
                            </a>
                            <a href="/admin/destinations/delete/<?= $d['id'] ?>" 
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Bạn có chắc muốn xóa địa điểm này?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Chưa có địa điểm nào</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
