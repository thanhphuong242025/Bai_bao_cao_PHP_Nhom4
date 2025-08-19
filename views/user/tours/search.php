<div class="container my-5">
    <h2 class="section-title mb-4"><?= htmlspecialchars($pageTitle) ?></h2>

    <?php if (!empty($tours)): ?>
        <div class="row g-4">
            <?php foreach ($tours as $tour): 
                $tourLink = "/tour/" . $tour['tour_id'];
                $imageUrl = !empty($tour['image_url']) 
                            ? '/assets/uploads/tours/' . htmlspecialchars($tour['image_url']) 
                            : '/public/images/default_tour.jpg';
                
                $rating = $tour['avg_rating'] ?? 0;

                // Tính ngày đi & đêm
                if (!empty($tour['departure_date']) && !empty($tour['end_date'])) {
                    $start = new DateTime($tour['departure_date']);
                    $end   = new DateTime($tour['end_date']);
                    $diffDays = $start->diff($end)->days + 1;
                    $nights = $diffDays - 1;
                    $duration = "{$diffDays}N{$nights}D";
                } else {
                    $duration = "Chưa xác định";
                }
            ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm">
                        <a href="<?= $tourLink ?>">
                            <img src="<?= $imageUrl ?>" class="card-img-top" alt="<?= htmlspecialchars($tour['name']) ?>">
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($tour['name']) ?></h5>
                            <p class="text-primary small mb-1">
                                <i class="fa fa-map-marker-alt"></i> <?= htmlspecialchars($tour['destinations']) ?>
                            </p>
                            <p class="small text-muted mb-2">
                                <i class="fa fa-clock me-1"></i> <?= $duration ?>
                            </p>
                            <p class="mb-1">
                                <?php for ($i = 1; $i <= 5; $i++): 
                                    $color = $i <= round($rating) ? '#f5c518' : '#ccc'; ?>
                                    <i class="fa fa-star" style="color:<?= $color ?>"></i>
                                <?php endfor; ?>
                                <span class="small">(<?= $rating ?>)</span>
                            </p>
                            <p class="fw-semibold mb-2"><?= number_format($tour['price'], 0, ',', '.') ?> VNĐ</p>
                            <a href="<?= $tourLink ?>" class="btn btn-success mt-auto">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-center text-muted">Không tìm thấy tour nào.</p>
    <?php endif; ?>
</div>
