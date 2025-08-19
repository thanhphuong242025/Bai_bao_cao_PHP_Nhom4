
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
.tour-card { border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.2s, box-shadow 0.2s; }
.tour-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
.sticky-booking { top: 20px; }
.tab-content p, .tab-content ul { margin-bottom: 1rem; }
.review-card { border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
.review-stars i { margin-right: 2px; }
</style>

<div class="container mt-4 tour-detail">

    <div class="tour-card mb-4 p-0">
        <img src="<?= !empty($tour['image_url']) ? '/assets/uploads/tours/' . htmlspecialchars($tour['image_url']) : '/public/images/default_tour.jpg' ?>" 
             alt="<?= htmlspecialchars($tour['name']) ?>" class="img-fluid rounded-top" style="width:100%; height:350px; object-fit:cover;">
        <div class="p-3">
            <h1 class="mb-3" style="font-size:2.5rem; font-weight:bold; line-height:1.2;">
                <?= htmlspecialchars($tour['name']) ?>
            </h1>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="tour-card p-3">
                <ul class="nav nav-tabs mb-3" id="tourTab" role="tablist">
                    <?php foreach(['info'=>'Thông tin','schedule'=>'Lịch trình','images'=>'Hình ảnh','reviews'=>'Đánh giá'] as $key=>$label): ?>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $key==='info'?'active':'' ?>" id="<?= $key ?>-tab" data-bs-toggle="tab" data-bs-target="#<?= $key ?>" type="button" role="tab"><?= $label ?></button>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane fade show active p-3 border-top" id="info" role="tabpanel">
                        <p class="mb-1"><strong>Giá:</strong> <?= isset($tour['price']) ? number_format($tour['price'],0,',','.') . ' VNĐ' : 'Chưa xác định' ?></p>
                        <p class="mb-1"><strong>Số ngày:</strong> 
                            <?php 
                                if(!empty($tour['departure_date']) && !empty($tour['end_date'])){
                                    $start = new DateTime($tour['departure_date']);
                                    $end   = new DateTime($tour['end_date']);
                                    $diffDays = $start->diff($end)->days + 1;
                                    $nights = $diffDays - 1;
                                    echo "{$diffDays}N{$nights}D";
                                } else { echo "Chưa xác định"; }
                            ?>
                        </p>
                        <p class="mb-1"><strong>Nơi khởi hành:</strong> <?= htmlspecialchars($tour['departure'] ?? 'Chưa xác định') ?></p>
                        <p class="mb-1"><strong>Điểm đến:</strong> <?= !empty($tour['destinations']) ? htmlspecialchars($tour['destinations']) : 'Chưa có' ?></p>
                        <p class="mb-1"><strong>Mô tả:</strong><br><?= nl2br(htmlspecialchars($tour['description'] ?? 'Chưa có mô tả')) ?></p>
                    </div>

                    <div class="tab-pane fade p-3 border-top" id="schedule" role="tabpanel">
                        <h3>Lịch trình tour</h3>
                            <?php if(!empty($schedules)): ?>
                                <ul>
                                <?php foreach($schedules as $schedule): ?>
                                    <li>
                                        <strong>Ngày <?= htmlspecialchars($schedule['day_number']) ?>:</strong>
                                        <?= nl2br(htmlspecialchars($schedule['content'])) ?>
                                    </li>
                                <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p>Chưa có lịch trình.</p>
                            <?php endif; ?>

                    </div>

                    <div class="tab-pane fade p-3 border-top" id="images" role="tabpanel">
                        <?php if(!empty($images)): ?>
                            <div class="row g-2">
                                <?php foreach($images as $img): ?>
                                    <div class="col-4 col-md-3 col-lg-2">
                                        <img src="<?= '/assets/uploads/tours/' . htmlspecialchars($img['image_url']) ?>" 
                                            alt="Ảnh phụ tour" 
                                            class="img-fluid rounded tour-card"
                                            style="width:100%; height:100px; object-fit:cover;">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p>Chưa có ảnh phụ.</p>
                        <?php endif; ?>

                    </div>

                    <div class="tab-pane fade p-3 border-top" id="reviews" role="tabpanel">
                        <p><strong>Đánh giá trung bình:</strong>
                            <?php if($avg_rating): ?>
                                <span class="review-stars">
                                <?php for($i=1;$i<=5;$i++): ?>
                                    <i class="fa fa-star <?= $i <= round($avg_rating) ? 'text-warning' : 'text-secondary' ?>"></i>
                                <?php endfor; ?>
                                </span>
                                (<?= count($reviews) ?> đánh giá)
                            <?php else: ?>
                                Chưa có đánh giá
                            <?php endif; ?>
                        </p>

                        <?php if(isset($_SESSION['user'])): ?>
                            <div class="card review-card mb-3 p-3">
                                <h5><?= $userReview ? 'Đánh giá của bạn' : 'Viết đánh giá của bạn' ?></h5>
                                <?php if(!$userReview): ?>
                                    <form method="post" action="/tour/<?= $tour['tour_id'] ?>">
                                        <div class="mb-2">
                                            <label class="form-label">Đánh giá:</label>
                                            <select name="rating" class="form-select" required>
                                                <?php for($i=5;$i>=1;$i--): ?>
                                                    <option value="<?= $i ?>"><?= $i ?> sao</option>
                                                <?php endfor; ?>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <textarea name="comment" rows="3" class="form-control" required placeholder="Bình luận của bạn"></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-success">Gửi đánh giá</button>
                                    </form>
                                <?php else: ?>
                                    <p><strong>Rating:</strong> <?= $userReview['rating'] ?> sao</p>
                                    <p><strong>Bình luận:</strong> <?= nl2br(htmlspecialchars($userReview['comment'])) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <p>Vui lòng <a href="/login">đăng nhập</a> để viết đánh giá.</p>
                        <?php endif; ?>

                        <?php if(!empty($reviews)): ?>
                            <?php foreach($reviews as $r): ?>
                                <div class="card review-card mb-2 p-2">
                                    <strong><?= htmlspecialchars($r['full_name']) ?></strong>
                                    <div class="mb-1 review-stars">
                                        <?php for($i=1;$i<=5;$i++): ?>
                                            <i class="fa fa-star <?= $i <= $r['rating'] ? 'text-warning' : 'text-secondary' ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <p><?= nl2br(htmlspecialchars($r['comment'])) ?></p>
                                    <small class="text-muted"><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></small>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>Chưa có đánh giá nào.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-4 sticky-top sticky-booking tour-card">
                <h4 class="mb-3 text-center">Đặt tour ngay</h4>

                <form method="get" action="/tour/<?= $tour['tour_id'] ?>/book">
                    <div class="mb-2">
                        <label class="form-label">Ngày bắt đầu</label>
                        <input type="text" class="form-control" 
                            value="<?= !empty($tour['departure_date']) ? date('d/m/Y', strtotime($tour['departure_date'])) : 'Chưa xác định' ?>" 
                            readonly>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Ngày kết thúc</label>
                        <input type="text" class="form-control" 
                            value="<?= !empty($tour['end_date']) ? date('d/m/Y', strtotime($tour['end_date'])) : 'Chưa xác định' ?>" 
                            readonly>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Số ngày</label>
                        <input type="text" class="form-control" 
                            value="<?php 
                                        if(!empty($tour['departure_date']) && !empty($tour['end_date'])){
                                            $start = new DateTime($tour['departure_date']);
                                            $end   = new DateTime($tour['end_date']);
                                            $diffDays = $start->diff($end)->days + 1;
                                            $nights = $diffDays - 1;
                                            echo "{$diffDays}N{$nights}D";
                                        } else { echo 'Chưa xác định'; }
                                    ?>" 
                            readonly>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Giá vé /1 người</label>
                        <input type="text" class="form-control" 
                            value="<?= isset($tour['price']) ? number_format($tour['price'],0,',','.') . ' VNĐ' : 'Chưa xác định' ?>" 
                            readonly>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">Đặt ngay</button>
                </form>
            </div>
        </div>


    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
