<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container my-5" style="max-width:900px;">
    <h1 class="mb-4 text-center" style="font-size:1.8rem; font-weight:500;"><?= htmlspecialchars($pageTitle) ?></h1>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <?php if(!empty($errors)): ?>
                <div class="alert alert-danger p-2">
                    <ul class="mb-0" style="padding-left:15px;">
                        <?php foreach($errors as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if(!empty($success)): ?>
                <div class="alert alert-success p-2"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form action="" method="post" class="p-3 border rounded" style="font-size:0.9rem;">
                <div class="mb-2">
                    <label for="name" class="form-label">Tên</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label for="phone" class="form-label">Số điện thoại</label>
                    <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" class="form-control form-control-sm">
                </div>
                <div class="mb-2">
                    <label for="message" class="form-label">Nội dung</label>
                    <textarea id="message" name="message" rows="4" class="form-control form-control-sm" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-outline-primary w-100 btn-sm">Gửi liên hệ</button>
            </form>
        </div>

        <div class="col-lg-6">
            <div class="p-3 border rounded mb-3" style="font-size:0.9rem;">
                <h6>Địa chỉ</h6>
                <p class="mb-2">123 Đường ABC, Quận XYZ, Thành phố HCM</p>
                <h6>Điện thoại</h6>
                <p class="mb-2">+84 912 345 678</p>
                <h6>Email</h6>
                <p>contact@example.com</p>
            </div>

            <div class="border rounded overflow-hidden">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.123456789!2d106.123456!3d10.123456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317529123456789%3A0xabcdef123456!2zVGhpcyBpcyBhIHRlc3QgbWFw!5e0!3m2!1sen!2s!4v1234567890123!5m2!1sen!2s" 
                    width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</div>
