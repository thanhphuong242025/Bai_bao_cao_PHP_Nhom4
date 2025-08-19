<?php
$user = $_SESSION['user'] ?? [];
$quantity = 1;
$total = $tour['price'] * $quantity;
?>

<div class="container my-5">
    <h2 class="mb-4 text-center"><?= htmlspecialchars($tour['name']) ?></h2>

    <form method="post" action="/tour/<?= $tour['tour_id'] ?>/book">
        <div class="row g-4">

            <div class="col-lg-6">
                <div class="card p-4 shadow-sm">
                    <h5 class="mb-3">Thông tin khách hàng</h5>

                    <div class="mb-3">
                        <label class="form-label">Họ và tên</label>
                        <input type="text" class="form-control" name="full_name" placeholder="Họ và tên" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" placeholder="Email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" class="form-control" name="phone" placeholder="Số điện thoại" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <input type="text" class="form-control" name="address" placeholder="Địa chỉ" value="<?= htmlspecialchars($user['address'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Số lượng người</label>
                        <input type="number" class="form-control" name="quantity" min="1" value="<?= $quantity ?>" onchange="updateTotal(this.value)" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phương thức thanh toán</label>
                        <select class="form-select" name="payment_method" required>
                            <option value="">Chọn phương thức thanh toán</option>
                            <option value="credit_card">Thẻ tín dụng</option>
                            <option value="paypal">Paypal</option>
                            <option value="bank_transfer">Chuyển khoản</option>
                            <option value="cash">Tiền mặt</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card p-4 shadow-sm sticky-top">
                    <h5 class="mb-3">Thông tin tour</h5>

                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item"><strong>Mã tour:</strong> <?= $tour['tour_id'] ?></li>
                        <li class="list-group-item"><strong>Ngày:</strong> <?= !empty($tour['departure_date']) ? date('d/m/Y', strtotime($tour['departure_date'])) : 'Chưa xác định' ?> - <?= !empty($tour['end_date']) ? date('d/m/Y', strtotime($tour['end_date'])) : 'Chưa xác định' ?></li>
                        <li class="list-group-item"><strong>Giá / người:</strong> <span id="tour-price"><?= number_format($tour['price'],0,',','.') ?></span> VNĐ</li>
                        <li class="list-group-item"><strong>Số lượng:</strong> <span id="tour-quantity"><?= $quantity ?></span></li>
                        <li class="list-group-item"><strong>Tổng tiền:</strong> <span id="tour-total"><?= number_format($total,0,',','.') ?></span> VNĐ</li>
                    </ul>

                    <input type="hidden" name="quantity_hidden" id="form-quantity" value="<?= $quantity ?>">
                    <button type="submit" class="btn btn-primary w-100 py-2">Xác nhận đặt tour</button>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
function updateTotal(qty){
    const price = parseFloat("<?= $tour['price'] ?>");
    const total = price * qty;
    document.getElementById('tour-quantity').innerText = qty;
    document.getElementById('tour-total').innerText = total.toLocaleString('vi-VN');
    document.getElementById('form-quantity').value = qty;
}
</script>
