<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Danh sách tour</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
    background-color: #f8f9fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.tour-list .card,
.tour-list .card-body,
.tour-list .card-title,
.tour-list p,
.tour-list .star-rating {
    color: #212529; 
}

.card {
    transition: transform 0.3s, box-shadow 0.3s;
    border: none;
    border-radius: 12px;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.card-img-top {
    height: 180px;
    object-fit: cover;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
}

.card-title {
    font-size: 1.15rem;
    font-weight: 600;
    margin-bottom: 0.3rem;
}

.text-destination {
    color: #6c757d; 
}
.text-destination i { margin-right: 4px; }
.text-destination span { font-weight: 500; }

.card-body p { margin-bottom: 0.3rem; }
.star-rating i { margin-right: 2px; font-size: 0.9rem; }

.fw-semibold {
    color: #198754;
    font-size: 1rem;
}

.btn-success {
    font-size: 0.9rem;
    padding: 0.45rem 0.9rem;
    border-radius: 8px;
    transition: all 0.3s;
}
.btn-success:hover { background-color: #157347; }

.filter-panel {
    background-color: #fff;
    padding: 1rem;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    position: sticky;
    top: 20px;
}
</style>
</head>
<body>

<div class="container my-4">
    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="filter-panel">
                <h5>Bộ lọc tìm kiếm</h5>
<form method="GET" action="/tours">

    <div class="mb-3">
        <label for="destination" class="form-label">Điểm đến</label>
        <select name="destination" id="destination" class="form-select">
            <option value="">Tất cả</option>
            <?php foreach($destinations as $dest): ?>
                <option value="<?= $dest['id'] ?>" <?= ($_GET['destination'] ?? '') == $dest['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($dest['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="price_range" class="form-label">Mức giá</label>
        <select name="price_range" id="price_range" class="form-select">
            <option value="">Tất cả</option>
            <option value="1" <?= ($_GET['price_range'] ?? '')=='1'?'selected':'' ?>>Dưới 2.500.000 VNĐ</option>
            <option value="2" <?= ($_GET['price_range'] ?? '')=='2'?'selected':'' ?>>Từ 2.500.000 – 5.000.000 VNĐ</option>
            <option value="3" <?= ($_GET['price_range'] ?? '')=='3'?'selected':'' ?>>Trên 5.000.000 VNĐ</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="rating" class="form-label">Đánh giá tối thiểu</label>
        <select name="rating" id="rating" class="form-select">
            <option value="">Tất cả</option>
            <option value="1" <?= ($_GET['rating'] ?? '')=='1'?'selected':'' ?>>1 sao</option>
            <option value="2" <?= ($_GET['rating'] ?? '')=='2'?'selected':'' ?>>2 sao</option>
            <option value="3" <?= ($_GET['rating'] ?? '')=='3'?'selected':'' ?>>3 sao</option>
            <option value="4" <?= ($_GET['rating'] ?? '')=='4'?'selected':'' ?>>4 sao</option>
            <option value="5" <?= ($_GET['rating'] ?? '')=='5'?'selected':'' ?>>5 sao</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="category" class="form-label">Danh mục</label>
        <select name="category" id="category" class="form-select">
            <option value="">Tất cả</option>
            <?php foreach($categories as $cat): ?>
                <option value="<?= $cat['category_id'] ?>" <?= ($_GET['category'] ?? '')==$cat['category_id']?'selected':'' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-success w-100">Tìm kiếm</button>
</form>

            </div>
        </div>

        <div class="col-lg-9 tour-list">
            <div class="d-flex justify-content-end mb-3">
                <form method="GET" action="/tours" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="destination" value="<?= $_GET['destination'] ?? '' ?>">
                    <input type="hidden" name="min_price" value="<?= $_GET['min_price'] ?? '' ?>">
                    <input type="hidden" name="max_price" value="<?= $_GET['max_price'] ?? '' ?>">

                    <label for="sort" class="fw-semibold mb-0">Sắp xếp:</label>
                    <select name="sort" id="sort" class="form-select" style="width:auto; min-width:160px;" onchange="this.form.submit()">
                        <option value="">Mặc định</option>
                        <option value="price_asc" <?= ($_GET['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Giá tăng dần</option>
                        <option value="price_desc" <?= ($_GET['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Giá giảm dần</option>
                        <option value="rating_desc" <?= ($_GET['sort'] ?? '') === 'rating_desc' ? 'selected' : '' ?>>Đánh giá cao nhất</option>
                        <option value="date_asc" <?= ($_GET['sort'] ?? '') === 'date_asc' ? 'selected' : '' ?>>Ngày khởi hành</option>
                    </select>
                </form>
            </div>

            <?php if(!empty($tours)): ?>
                <div class="d-flex flex-column gap-4">
                    <?php foreach($tours as $tour): ?>
                        <div class="card shadow-sm p-3 flex-row align-items-center h-auto" style="min-height: 180px;">
                            
                            <a href="/tour/<?= $tour['tour_id'] ?>" class="flex-shrink-0">
                                <img src="<?= !empty($tour['image_url']) ? '/assets/uploads/tours/' . htmlspecialchars($tour['image_url']) : '/public/images/default_tour.jpg' ?>" 
                                    alt="<?= htmlspecialchars($tour['name']) ?>" 
                                    style="width:240px; height:170px; object-fit:cover; border-radius:10px;">
                            </a>

                            <div class="card-body d-flex flex-column justify-content-between ms-3 p-0">
                                <div>
                                    <a href="/tour/<?= $tour['tour_id'] ?>" class="text-decoration-none">
                                        <h4 class="fw-bold text-dark mb-2"><?= htmlspecialchars($tour['name']) ?></h4>
                                    </a>

                                    <?php if(!empty($tour['destinations'])): ?>
                                        <?php $destList = explode(',', $tour['destinations']); ?>
                                        <p class="text-destination small mb-2">
                                            <i class="fa fa-map-marker-alt me-1"></i>
                                            <?php foreach($destList as $i => $dest): ?>
                                                <span><?= htmlspecialchars(trim($dest)) ?></span><?= $i < count($destList)-1 ? ', ' : '' ?>
                                            <?php endforeach; ?>
                                        </p>
                                    <?php endif; ?>

                                    <p class="small text-muted mb-2">
                                        <i class="fa fa-clock me-1"></i>
                                        <?php 
                                            if(!empty($tour['departure_date']) && !empty($tour['end_date'])){
                                                $start = new DateTime($tour['departure_date']);
                                                $end   = new DateTime($tour['end_date']);
                                                $diffDays = $start->diff($end)->days + 1;
                                                $nights = $diffDays - 1;
                                                echo "{$diffDays}N{$nights}D";
                                            } else {
                                                echo "Chưa xác định";
                                            }
                                        ?>
                                    </p>

                                    <p class="star-rating mb-2">
                                    <?php
                                        $rating = $tour['avg_rating'] ?? 0; 
                                        $fullStars = floor($rating);
                                        $halfStar = ($rating - $fullStars) >= 0.5 ? 1 : 0;
                                        $emptyStars = 5 - $fullStars - $halfStar;
                                    ?>
                                    <?php for($i=0; $i<$fullStars; $i++): ?>
                                        <i class="fa fa-star" style="color:#f5c518; font-size:0.9rem;"></i>
                                    <?php endfor; ?>
                                    <?php if($halfStar): ?>
                                        <i class="fa fa-star-half-alt" style="color:#f5c518; font-size:0.9rem;"></i>
                                    <?php endif; ?>
                                    <?php for($i=0; $i<$emptyStars; $i++): ?>
                                        <i class="fa fa-star" style="color:#ccc; font-size:0.9rem;"></i>
                                    <?php endfor; ?>
                                    <?php if($rating > 0): ?>
                                        <span class="small ms-1">(<?= number_format($rating,1) ?> sao)</span>
                                    <?php endif; ?>
                                </p>


                                    <p class="fw-bold fs-4 text-success mb-2">
                                        <?= number_format($tour['price'],0,',','.') ?> VNĐ
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Chưa có tour nào.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
