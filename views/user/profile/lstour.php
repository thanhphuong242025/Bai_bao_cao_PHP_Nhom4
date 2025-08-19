<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container my-5">
    <h2 class="mb-4">Lịch sử đặt tour</h2>

    <?php if(!empty($bookings)): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tour</th>
                        <th>Hình ảnh</th>
                        <th>Số lượng</th>
                        <th>Giá tour</th>
                        <th>Tổng tiền</th>
                        <th>Ngày đặt</th>
                        <th>Trạng thái</th>
                        <th>Phương thức</th>
                        <th>Thanh toán</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($bookings as $index => $b): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($b['tour_name']) ?></td>
                            <td>
                                <?php if(!empty($b['tour_image'])): ?>
                                    <img src="/assets/uploads/tours/<?= $b['tour_image'] ?>" class="img-thumbnail" style="width:80px; height:60px; object-fit:cover;" alt="tour">
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $b['quantity'] ?? 1 ?></td>
                            <td><?= number_format($b['tour_price'] ?? 0,0,",",".") ?>₫</td>
                            <td><?= number_format($b['total_amount'] ?? 0,0,",",".") ?>₫</td>
                            <td><?= date('d/m/Y H:i', strtotime($b['created_at'])) ?></td>
                            <td>
                                <?php
                                    $status = $b['status'] ?? 'pending';
                                    $statusBadge = match($status) {
                                        'pending' => 'warning',
                                        'confirmed' => 'success',
                                        'cancelled' => 'danger',
                                        'completed' => 'primary',
                                        default => 'secondary'
                                    };
                                ?>
                                <span class="badge bg-<?= $statusBadge ?>"><?= ucfirst($status) ?></span>
                            </td>
                            <td>
                                <?php if(!empty($b['payment_method'])): ?>
                                    <span class="badge bg-info text-dark"><?= htmlspecialchars($b['payment_method']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">Chưa thanh toán</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if(!empty($b['payment_method'])): ?>
                                    <?= number_format($b['payment_amount'],0,",",".") ?>₫<br>
                                    <span class="badge <?= $b['payment_status']=='paid' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                        <?= ucfirst($b['payment_status']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">Chưa thanh toán</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Bạn chưa có lịch sử đặt tour nào.
        </div>
    <?php endif; ?>
</div>
