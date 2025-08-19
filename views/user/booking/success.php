
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container my-5">
    <div class="text-center mb-4">
        <i class="fa-solid fa-circle-check text-success" style="font-size:4rem;"></i>
        <h2 class="mt-3">Đặt tour thành công!</h2>
        <p>Cảm ơn <?= htmlspecialchars($_SESSION['user']['full_name'] ?? '') ?> đã đặt tour.</p>
    </div>

    <div class="card p-4">
        <h5 class="mb-3">Thông tin booking</h5>
        <p><strong>Mã booking:</strong> <?= $booking['booking_id'] ?></p>
        <p><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($booking['created_at'])) ?></p>
        <p><strong>Tổng tiền:</strong> <?= number_format($booking['total_amount'], 0, ',', '.') ?> VNĐ</p>

        <hr>

        <h5 class="mb-3">Chi tiết tour</h5>
        <?php foreach($details as $d): ?>
            <div class="mb-2">
                <p><strong>Tên tour:</strong> <?= htmlspecialchars($d['tour_name']) ?></p>
                <p><strong>Số lượng:</strong> <?= $d['quantity'] ?></p>
                <p><strong>Giá /1 người:</strong> <?= number_format($d['price'],0,',','.') ?> VNĐ</p>
                <p><strong>Thành tiền:</strong> <?= number_format($d['quantity'] * $d['price'],0,',','.') ?> VNĐ</p>
            </div>
            <hr>
        <?php endforeach; ?>

        <div class="text-center mt-4">
            <a href="/" class="btn btn-primary">Quay lại danh sách tour</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
