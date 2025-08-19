
<div class="container my-5">
    <h1 class="mb-4"><?= $pageTitle ?></h1>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Thông tin phản hồi</h5>
            <div class="mb-2"><strong>ID:</strong> <?= $contact['contact_id'] ?></div>
            <div class="mb-2"><strong>Tên:</strong> <?= htmlspecialchars($contact['name']) ?></div>
            <div class="mb-2"><strong>Email:</strong> <?= htmlspecialchars($contact['email']) ?></div>
            <div class="mb-2"><strong>Điện thoại:</strong> <?= htmlspecialchars($contact['phone']) ?></div>
            <div class="mb-2"><strong>Nội dung phản hồi:</strong><br><?= nl2br(htmlspecialchars($contact['message'])) ?></div>
            <div class="mb-2"><strong>Ngày gửi:</strong> <?= $contact['created_at'] ?></div>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $err) echo "<p class='mb-1'>$err</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <p class="mb-0"><?= $success ?></p>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Gửi trả lời</h5>
            <form method="post">
                <div class="mb-3">
                    <label for="subject" class="form-label">Tiêu đề</label>
                    <input type="text" name="subject" id="subject" class="form-control" value="<?= $_POST['subject'] ?? '' ?>">
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Nội dung</label>
                    <textarea name="message" id="message" rows="8" class="form-control"><?= $_POST['message'] ?? '' ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane me-1"></i> Gửi Mail</button>
                    <a href="/admin/contacts" class="btn btn-outline-secondary"><i class="fa fa-arrow-left me-1"></i> Quay lại danh sách</a>
                </div>
            </form>
        </div>
    </div>
</div>
