
<div class="container my-5">
    <h1 class="mb-4"><?= $pageTitle ?></h1>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Thông tin booking</h5>
            <div class="row mb-2">
                <div class="col-md-6"><strong>ID Booking:</strong> <?= $booking['booking_id'] ?></div>
                <div class="col-md-6"><strong>Họ và tên:</strong> <?= htmlspecialchars($booking['full_name']) ?></div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6"><strong>Email:</strong> <?= htmlspecialchars($booking['email']) ?></div>
                <div class="col-md-6"><strong>Phone:</strong> <?= htmlspecialchars($booking['phone']) ?></div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6"><strong>Địa chỉ:</strong> <?= htmlspecialchars($booking['address']) ?></div>
                <div class="col-md-6"><strong>Tổng tiền:</strong> <?= number_format($booking['total_amount'],0,',','.') ?> VNĐ</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6"><strong>Trạng thái:</strong> 
                    <span class="badge <?= $booking['status']=='confirmed'?'bg-success':($booking['status']=='pending'?'bg-warning text-dark':'bg-danger') ?>">
                        <?= htmlspecialchars($booking['status']) ?>
                    </span>
                </div>
                <div class="col-md-6"><strong>Thanh toán:</strong> 
                    <span class="badge <?= $booking['payment_status']=='paid'?'bg-success':($booking['payment_status']=='unpaid'?'bg-warning text-dark':'bg-secondary') ?>">
                        <?= htmlspecialchars($booking['payment_status']) ?>
                    </span>
                </div>
            </div>
            <?php if(!empty($booking['note'])): ?>
            <div class="mb-2"><strong>Ghi chú:</strong> <br><?= nl2br(htmlspecialchars($booking['note'])) ?></div>
            <?php endif; ?>
            <div class="mb-2"><strong>Ngày tạo:</strong> <?= $booking['created_at'] ?></div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Chi tiết tour</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th>Tên tour</th>
                            <th>Số lượng</th>
                            <th>Giá</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($details as $d): ?>
                        <tr>
                            <td><?= htmlspecialchars($d['tour_name']) ?></td>
                            <td><?= $d['quantity'] ?></td>
                            <td><?= number_format($d['price'],0,',','.') ?> VNĐ</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="/admin/bookings" class="btn btn-outline-secondary"><i class="fa fa-arrow-left me-1"></i> Quay lại danh sách</a>
    </div>
</div>
