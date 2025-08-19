<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Giới thiệu - Tour & Điểm đến</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
a { text-decoration: none; }

header.hero { background: url('/public/images/hero_about.jpg') center/cover no-repeat; height: 400px; position: relative; color: #fff; display:flex; align-items:center; justify-content:center; text-align:center;}
header.hero::after { content:""; position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5);}
header.hero .content { position:relative; z-index:2;}
header.hero h1 { font-size:2.8rem; font-weight:700; margin-bottom:0.5rem;}
header.hero p { font-size:1.2rem; }

.section-title { font-weight:700; margin-bottom:1.5rem; text-align:center; font-size:1.8rem; }
.section { padding:60px 0; }

.value-card, .team-card { background:#fff; border-radius:12px; padding:20px; text-align:center; box-shadow:0 4px 12px rgba(0,0,0,0.1); transition:all 0.3s; }
.value-card:hover, .team-card:hover { transform:translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,0.15);}
.value-card i { font-size:2rem; color:#198754; margin-bottom:10px;}
.team-card img { width:120px; height:120px; object-fit:cover; border-radius:50%; margin-bottom:10px; }

footer { background:#212529; color:#fff; padding:40px 0;}
footer a { color:#fff; }
</style>
</head>
<body>

<header class="hero mb-5">
  <div class="content">
    <h1>Về chúng tôi</h1>
    <p>Hành trình của niềm tin và trải nghiệm du lịch</p>
  </div>
</header>

<div class="container section">
  <h2 class="section-title">Giới thiệu công ty</h2>
  <div class="row align-items-center">
    <div class="col-md-6">
      <img src="data:image/jpeg;base64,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" alt="Giới thiệu" class="img-fluid rounded shadow-sm">
    </div>
    <div class="col-md-6">
      <p>Chúng tôi là công ty du lịch hàng đầu tại Việt Nam, cung cấp các tour trọn gói và trải nghiệm đáng nhớ cho mọi du khách. Với đội ngũ giàu kinh nghiệm và tận tâm, chúng tôi cam kết mang đến những hành trình an toàn, tiện nghi và thú vị nhất.</p>
      <p>Sứ mệnh của chúng tôi là giúp mỗi chuyến đi trở thành kỷ niệm đáng nhớ, kết nối con người với thiên nhiên, văn hóa và những trải nghiệm đặc sắc của Việt Nam.</p>
    </div>
  </div>
</div>

<div class="container section bg-light">
  <h2 class="section-title">Giá trị cốt lõi</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="value-card p-4">
        <i class="fa fa-heart"></i>
        <h5 class="mt-2">Tận tâm</h5>
        <p>Chúng tôi luôn đặt khách hàng lên hàng đầu và phục vụ bằng cả trái tim.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="value-card p-4">
        <i class="fa fa-globe"></i>
        <h5 class="mt-2">Chất lượng</h5>
        <p>Cung cấp tour du lịch chất lượng cao, trải nghiệm đáng giá cho mọi khách hàng.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="value-card p-4">
        <i class="fa fa-lightbulb"></i>
        <h5 class="mt-2">Sáng tạo</h5>
        <p>Liên tục đổi mới, thiết kế những hành trình độc đáo và khác biệt.</p>
      </div>
    </div>
  </div>
</div>

<div class="container section">
  <h2 class="section-title">Đội ngũ của chúng tôi</h2>
  <div class="row g-4 justify-content-center">
    <div class="col-md-3 col-sm-6">
      <div class="team-card">
        <h6>Nguyễn Thanh Phương</h6>
        <p>Giám đốc</p>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="team-card">
       
        <h6>Lê Quốc Khải</h6>
        <p>Nhân viên</p>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="team-card">
       
        <h6>Lâm Trần Phú Hào</h6>
        <p>Hướng dẫn viên</p>
      </div>
    </div>
  </div>
</div>

<div class="container section bg-light text-center">
  <h2 class="section-title">Hãy cùng chúng tôi khám phá thế giới</h2>
  <p>Tham gia các tour du lịch chất lượng, trải nghiệm văn hóa và thiên nhiên Việt Nam với dịch vụ chuyên nghiệp và tận tâm.</p>
  <a href="/tours" class="btn btn-success btn-lg mt-3">Xem tour ngay</a>
</div>



</body>
</html>
