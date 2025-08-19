<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Trang chủ - Tour & Điểm đến</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
a { text-decoration: none; }

header.hero { background: url('/public/images/hero.jpg') center/cover no-repeat; height: 450px; position: relative; color: #fff; display: flex; align-items: center; justify-content: center; text-align: center;}
header.hero::after { content:""; position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4);}
header.hero .content { position:relative; z-index:2;}
header.hero h1 { font-size: 2.8rem; font-weight:700; margin-bottom:0.5rem;}
header.hero p { font-size: 1.2rem; margin-bottom:1rem;}
header.hero .btn { border-radius: 50px; padding:0.6rem 1.5rem; font-weight:600; }

.card, .destination-card { border:none; border-radius:12px; overflow:hidden; transition: transform 0.3s, box-shadow 0.3s;}
.card:hover, .destination-card:hover { transform:translateY(-5px) scale(1.03); box-shadow:0 10px 25px rgba(0,0,0,0.15);}
.card-img-top, .destination-card img { width:100%; height:200px; object-fit:cover; transition: transform 0.4s;}
.card:hover .card-img-top, .destination-card:hover img { transform: scale(1.08);}
.card-body { display:flex; flex-direction:column; padding:15px;}
.card-title { font-size:1.2rem; font-weight:600; margin-bottom:0.3rem;}
.text-primary i { margin-right:5px; }
.fw-semibold { color:#198754; font-size:1rem; }
.btn-success { font-size:0.9rem; padding:0.45rem 0.9rem; border-radius:8px; transition: all 0.3s; }
.btn-success:hover { background-color:#157347; }

.destination-overlay { position:absolute; bottom:0; left:0; width:100%; padding:12px; background:linear-gradient(to top, rgba(0,0,0,0.6), transparent); color:#fff; text-align:center;}
.destination-overlay h5 { margin:0; font-weight:600; font-size:1rem; }


.section-title { font-weight:700; margin-bottom:1.5rem; text-align:center; font-size:1.8rem; }

.promo-banner { background:#198754; color:#fff; padding:30px; text-align:center; border-radius:12px; margin-bottom:2rem;}
.promo-banner h3 { margin-bottom:10px; font-weight:700; }

.testimonial-card { background:#fff; border-radius:12px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,0.1); transition:all 0.3s;}
.testimonial-card:hover { transform:translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,0.15);}
.testimonial-card p { font-style:italic; margin-bottom:10px; }
.testimonial-card h6 { font-weight:600; }

footer { background:#212529; color:#fff; padding:40px 0;}
footer a { color:#fff; }
</style>
</head>
<body>

<header class="hero mb-5 position-relative">
  <video autoplay muted loop playsinline class="w-100" style="height:450px; object-fit:cover;">
    <source src="/assets/videos/background.mp4" type="video/mp4">
  </video>
  <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.2);"></div>
  <div class="content position-absolute top-50 start-50 translate-middle text-center text-white">
    <h1>Khám phá những tour du lịch tuyệt vời</h1>
    <p>Hành trình trọn vẹn – Trải nghiệm đáng nhớ</p>
    <a href="#tours" class="btn btn-success">Xem Tour</a>
  </div>
</header>

<form class="row g-3 justify-content-center mb-5 py-3 bg-white shadow-sm rounded" action="/tours/search" method="GET" style="margin-top:-60px; z-index:3; position:relative;">
    <div class="col-md-3">
        <select name="destination" class="form-select">
            <option value="">Tất cả điểm đến</option>
            <?php foreach($destinations as $d): ?>
                <option value="<?= $d['destination_id'] ?>" <?= (($_GET['destination'] ?? '') == $d['destination_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($d['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <input type="date" name="departure_date" class="form-control" value="<?= $_GET['departure_date'] ?? '' ?>">
    </div>
    <div class="col-md-2">
        <select name="price_range" class="form-select">
            <option value="">Mức giá</option>
            <option value="1" <?= (($_GET['price_range'] ?? '') == '1') ? 'selected' : '' ?>>Dưới 2 triệu</option>
            <option value="2" <?= (($_GET['price_range'] ?? '') == '2') ? 'selected' : '' ?>>2-5 triệu</option>
            <option value="3" <?= (($_GET['price_range'] ?? '') == '3') ? 'selected' : '' ?>>Trên 5 triệu</option>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-success w-100">Tìm kiếm</button>
    </div>
</form>

<div class="container mb-5" id="top-booked">
  <h2 class="section-title">Tour nổi bật</h2>
  <div class="row g-4">
    <?php if(!empty($topBookedTours)): ?>
      <?php foreach($topBookedTours as $tour): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-sm">
            <a href="/tour/<?= $tour['tour_id'] ?>">
              <img src="<?= !empty($tour['image_url']) ? '/assets/uploads/tours/' . htmlspecialchars($tour['image_url']) : '/public/images/default_tour.jpg' ?>" alt="<?= htmlspecialchars($tour['name']) ?>" class="card-img-top">
            </a>
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($tour['name']) ?></h5>
              <?php if(!empty($tour['destinations'])): ?>
              <p class="text-primary small mb-1"><i class="fa fa-map-marker-alt"></i><?= htmlspecialchars($tour['destinations']) ?></p>
              <?php endif; ?>
              
              <p class="mb-1">
                <?php
                  $rating = !empty($tour['avg_rating']) ? $tour['avg_rating'] : 0;
                  $fullStars = floor($rating);
                  $halfStar = ($rating - $fullStars) >= 0.5 ? 1 : 0;
                  $emptyStars = 5 - $fullStars - $halfStar;
                ?>
                <?php for($i=0; $i<$fullStars; $i++): ?><i class="fa fa-star text-warning"></i><?php endfor; ?>
                <?php if($halfStar): ?><i class="fa fa-star-half-alt text-warning"></i><?php endif; ?>
                <?php for($i=0; $i<$emptyStars; $i++): ?><i class="fa fa-star text-secondary"></i><?php endfor; ?>
                <span class="small">(<?= $rating ?>)</span>
              </p>
              <p class="fw-semibold mb-2"><?= number_format($tour['price'],0,',','.') ?> VNĐ</p>
              <a href="/tour/<?= $tour['tour_id'] ?>" class="btn btn-success mt-auto">Xem chi tiết</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-center text-muted">Chưa có tour nào được đặt.</p>
    <?php endif; ?>
  </div>
</div>

<div class="container mb-5" id="tours">
  <h2 class="section-title">Tour mới nhất</h2>
  <div class="row g-4">
    <?php if(!empty($tours)): ?>
      <?php foreach(array_slice($tours, 0, 8) as $tour): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-sm">
            <a href="/tour/<?= $tour['tour_id'] ?>">
              <img src="<?= !empty($tour['image_url']) ? '/assets/uploads/tours/' . htmlspecialchars($tour['image_url']) : '/public/images/default_tour.jpg' ?>" alt="<?= htmlspecialchars($tour['name']) ?>" class="card-img-top">
            </a>
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($tour['name']) ?></h5>
              <?php if(!empty($tour['destinations'])): ?>
              <p class="text-primary small mb-1"><i class="fa fa-map-marker-alt"></i><?= htmlspecialchars($tour['destinations']) ?></p>
              <?php endif; ?>

              <p class="mb-1">
                <?php
                  $rating = !empty($tour['avg_rating']) ? $tour['avg_rating'] : 0;
                  $fullStars = floor($rating);
                  $halfStar = ($rating - $fullStars) >= 0.5 ? 1 : 0;
                  $emptyStars = 5 - $fullStars - $halfStar;
                ?>
                <?php for($i=0; $i<$fullStars; $i++): ?><i class="fa fa-star text-warning"></i><?php endfor; ?>
                <?php if($halfStar): ?><i class="fa fa-star-half-alt text-warning"></i><?php endif; ?>
                <?php for($i=0; $i<$emptyStars; $i++): ?><i class="fa fa-star text-secondary"></i><?php endfor; ?>
                <span class="small">(<?= $rating ?>)</span>
              </p>
              <p class="fw-semibold mb-2"><?= number_format($tour['price'],0,',','.') ?> VNĐ</p>
              <a href="/tour/<?= $tour['tour_id'] ?>" class="btn btn-success mt-auto">Xem chi tiết</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-center text-muted">Chưa có tour nào.</p>
    <?php endif; ?>
  </div>
</div>

<div class="container mb-5">
  <div class="promo-banner">
    <h3>Ưu đãi đặc biệt tháng 8</h3>
    <p>Đặt tour ngay để nhận ưu đãi lên đến 20%</p>
  </div>
</div>

<div class="container mb-5">
  <h2 class="section-title">Điểm đến được yêu thích</h2>
  <div class="row g-4">
    <?php if (!empty($destinations)): ?>
      <?php foreach (array_slice($destinations,0,9) as $index=>$d): ?>
        <div class="<?= $index<3 ? 'col-12 col-md-4':'col-6 col-md-2' ?>">
          <a href="/tours/destination/<?= htmlspecialchars($d['destination_id']) ?>" class="text-decoration-none">
            <div class="destination-card h-100 shadow-sm position-relative" style="height:<?= $index<3?'180px':'280px' ?>;">
              <img src="/assets/uploads/destinations/<?= htmlspecialchars($d['image']) ?>" alt="<?= htmlspecialchars($d['name']) ?>">
              <div class="destination-overlay"><h5><?= htmlspecialchars($d['name']) ?></h5></div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-center text-muted">Chưa có điểm đến nào.</p>
    <?php endif; ?>
  </div>
</div>

<div class="container my-5" id="testimonials">
    <h2 class="section-title text-center mb-4">Khách hàng nói về chúng tôi</h2>
    <div class="row g-4">
        <?php if(!empty($fiveStarReviews)): ?>
            <?php foreach($fiveStarReviews as $review): ?>
                <div class="col-md-4">
                    <div class="testimonial-card p-3 border rounded shadow-sm bg-white">
                        <h6 class="fw-bold mb-2"><?= htmlspecialchars($review['customer_name']) ?></h6>
                        <p class="mb-0 fst-italic">"<?= htmlspecialchars($review['comment']) ?>"</p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-muted">Chưa có đánh giá 5 sao nào.</p>
        <?php endif; ?>
    </div>
</div>

<div class="container mb-5">
  <div class="row justify-content-center">
    <div class="col-md-6 text-center">
      <h3>Đăng ký nhận tin</h3>
      <p>Nhận thông tin tour và ưu đãi sớm nhất</p>
      <form class="row g-2">
        <div class="col-8"><input type="email" class="form-control" placeholder="Nhập email"></div>
        <div class="col-4"><button class="btn btn-success w-100">Đăng ký</button></div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
