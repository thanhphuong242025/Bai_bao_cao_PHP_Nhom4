
<div class="container my-5">
    <h1 class="mb-4"><?= $pageTitle ?></h1>

    <form method="post" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label for="status" class="form-label">Trạng thái</label>
            <select name="status" id="status" class="form-select">
                <?php foreach(['pending','confirmed','cancelled','completed'] as $s): ?>
                    <option value="<?= $s ?>" <?= $booking['status']==$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="payment_method" class="form-label">Phương thức thanh toán</label>
            <select name="payment_method" id="payment_method" class="form-select">
                <?php foreach(['credit_card','paypal','bank_transfer','cash'] as $method): ?>
                    <option value="<?= $method ?>" <?= ($booking['payment_method'] ?? '')==$method?'selected':'' ?>>
                        <?= ucwords(str_replace('_',' ',$method)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="payment_status" class="form-label">Thanh toán</label>
            <select name="payment_status" id="payment_status" class="form-select">
                <?php foreach(['unpaid','paid','refunded'] as $s): ?>
                    <option value="<?= $s ?>" <?= $booking['payment_status']==$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="note" class="form-label">Ghi chú</label>
            <textarea name="note" id="note" rows="4" class="form-control"><?= htmlspecialchars($booking['note']) ?></textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i> Cập nhật</button>
            <a href="/admin/bookings" class="btn btn-outline-secondary"><i class="fa fa-times me-1"></i> Hủy</a>
        </div>
    </form>
</div>
