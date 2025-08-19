
<div class="container my-5">
    <h1 class="mb-4"></h1>

    <?php if (empty($contacts)): ?>
        <div class="alert alert-info">Không có phản hồi mới.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-borderless table-hover align-middle">
                <thead class="bg-secondary text-white">
                    <tr>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Điện thoại</th>
                        <th>Nội dung</th>
                        <th>Ngày gửi</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contacts as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['name']) ?></td>
                            <td><?= htmlspecialchars($c['email']) ?></td>
                            <td><?= htmlspecialchars($c['phone']) ?></td>
                            <td><?= nl2br(htmlspecialchars(substr($c['message'],0,50))) ?>...</td>
                            <td><?= $c['created_at'] ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="/admin/contacts/view/<?= $c['contact_id'] ?>" class="btn btn-sm btn-outline-info">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="/admin/contacts/delete/<?= $c['contact_id'] ?>" class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Bạn có chắc muốn xóa?')">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
