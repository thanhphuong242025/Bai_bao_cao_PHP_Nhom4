
<h1 class="my-3"></h1>

<?php if(!empty($_SESSION['flash_message'])): ?>
<div id="flashMessage" class="alert alert-<?= $_SESSION['flash_message']['type'] ?> alert-dismissible fade show" role="alert" style="position:fixed; top:20px; right:20px; z-index:9999;">
    <?= $_SESSION['flash_message']['msg'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php unset($_SESSION['flash_message']); endif; ?>

<div class="table-responsive">
    <table class="table table-borderless table-hover align-middle">
        <thead class="bg-secondary text-white">
            <tr>
                <th>Họ và tên</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Phương thức</th>
                <th>Thanh toán</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php if(!empty($bookings)): ?>
            <?php foreach($bookings as $b): ?>
                <tr>
                    <td class="fw-medium"><?= htmlspecialchars($b['full_name']) ?></td>
                    <td><?= htmlspecialchars($b['email']) ?></td>
                    <td><?= htmlspecialchars($b['phone']) ?></td>
                    <td class="text-muted"><?= $b['created_at'] ?></td>
                    <td><?= number_format($b['total_amount'],0,',','.') ?> VNĐ</td>
                    <td><?= htmlspecialchars($b['payment_method'] ?? '-') ?></td>
                    <td>
                        <?php if($b['payment_status']=='paid'): ?>
                            <span class="badge bg-success">Paid</span>
                        <?php elseif($b['payment_status']=='unpaid'): ?>
                            <span class="badge bg-warning text-dark">Unpaid</span>
                        <?php else: ?>
                            <span class="badge bg-secondary"><?= htmlspecialchars($b['payment_status']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($b['status']=='confirmed'): ?>
                            <span class="badge bg-success">Confirmed</span>
                        <?php elseif($b['status']=='pending'): ?>
                            <span class="badge bg-warning text-dark">Pending</span>
                        <?php elseif($b['status']=='cancelled'): ?>
                            <span class="badge bg-danger">Cancelled</span>
                        <?php else: ?>
                            <span class="badge bg-secondary"><?= htmlspecialchars($b['status']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="/admin/bookings/view/<?= $b['booking_id'] ?>" class="btn btn-sm btn-outline-info">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="/admin/bookings/edit/<?= $b['booking_id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-edit"></i>
                            </a>
                            <a href="/admin/bookings/delete/<?= $b['booking_id'] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Bạn có chắc muốn xóa booking này?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" class="text-center text-muted py-3">Chưa có booking nào</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
