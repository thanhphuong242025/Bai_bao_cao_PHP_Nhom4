<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Danh sách điểm đến') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .destination-card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      position: relative;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .destination-card:hover {
      transform: translateY(-5px) scale(1.02);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .destination-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }
    .destination-card:hover img {
      transform: scale(1.08);
    }
    .destination-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      padding: 12px;
      background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
      color: #fff;
      text-align: center;
    }
    .destination-overlay h5 {
      margin: 0;
      font-weight: 600;
      font-size: 1rem;
    }
  </style>
</head>
<body class="bg-light">

<div class="container py-5">
  <h1 class="mb-5 text-center fw-bold display-5">
    <?= htmlspecialchars($pageTitle ?? 'Danh sách điểm đến') ?>
  </h1>

  <div class="row g-4">
    <?php if (!empty($destinations)): ?>
      <?php foreach ($destinations as $d): ?>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="/tours/destination/<?= htmlspecialchars($d['id']) ?>" class="text-decoration-none">
            <div class="card destination-card h-100 shadow-sm">
              <div class="ratio ratio-4x3">
                <img src="/assets/uploads/destinations/<?= htmlspecialchars($d['image']) ?>" 
                     alt="<?= htmlspecialchars($d['name']) ?>">
              </div>
              <div class="destination-overlay">
                <h5><?= htmlspecialchars($d['name']) ?></h5>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-muted text-center">Chưa có điểm đến nào.</p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
