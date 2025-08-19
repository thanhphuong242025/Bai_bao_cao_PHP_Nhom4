<h1 class="h5 mb-4">Chi tiết Tour: <?= htmlspecialchars($tour['name']) ?></h1>

<div class="tour-detail">

    <div class="tour-images">
        <div class="main-image">
            <?php 
            $mainImg = array_filter($images, fn($img)=>$img['show']==1);
            if($mainImg):
                $mainImg = reset($mainImg); 
            ?>
                <img src="/assets/uploads/tours/<?= htmlspecialchars($mainImg['image_url']) ?>" alt="Ảnh chính">
            <?php else: ?>
                <div class="no-img">Chưa có ảnh chính</div>
            <?php endif; ?>
        </div>

        <div class="sub-images">
            <?php 
            $subImgs = array_filter($images, fn($img)=>$img['show']==0);
            if($subImgs):
                foreach($subImgs as $sub): ?>
                    <img src="/assets/uploads/tours/<?= htmlspecialchars($sub['image_url']) ?>" alt="Ảnh phụ">
                <?php endforeach;
            else: ?>
                <div class="no-img">Chưa có ảnh phụ</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="tour-info-schedule">
        <div class="tour-info">
            <p><strong>Mô tả:</strong> <?= nl2br(htmlspecialchars($tour['description'] ?? 'Chưa có mô tả')) ?></p>
            <p><strong>Giá:</strong> <span class="price"><?= isset($tour['price']) ? number_format($tour['price'],0,',','.') . '₫' : 'Chưa có' ?></span></p>
            <p><strong>Ngày khởi hành:</strong> <?= htmlspecialchars($tour['departure_date'] ?? 'Chưa xác định') ?></p>
            <p><strong>Ngày kết thúc:</strong> <?= htmlspecialchars($tour['end_date'] ?? 'Chưa xác định') ?></p>
            <p><strong>Điểm khởi hành:</strong> <?= htmlspecialchars($tour['departure'] ?? 'Chưa xác định') ?></p>
            <p><strong>Số lượng:</strong> <?= isset($tour['quantity']) ? (int)$tour['quantity'] : 'Chưa có' ?></p>
            <p><strong>Điểm đến:</strong> <?= !empty($destinations) ? implode(', ', array_column($destinations,'name')) : 'Chưa có' ?></p>
            <p><strong>Danh mục:</strong> <?= !empty($categories) ? implode(', ', array_column($categories,'name')) : 'Chưa có' ?></p>
            <p><strong>Trạng thái:</strong> <?= htmlspecialchars($tour['status'] ?? 'Chưa xác định') ?></p>
        </div>

        <div class="tour-schedule">
            <h6 class="mb-2">Lịch trình</h6>
            <?php if(!empty($schedules)): ?>
                <ul class="schedule-list">
                <?php foreach($schedules as $s): ?>
                    <li>
                        <strong>Ngày <?= htmlspecialchars($s['day_number']) ?>: <?= htmlspecialchars($s['title'] ?? 'Chưa có tiêu đề') ?></strong><br>
                        <?= nl2br(htmlspecialchars($s['content'] ?? 'Chưa có nội dung')) ?>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Chưa có lịch trình</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.tour-detail { 
    display:flex; flex-direction:column; gap:25px; font-family:'Segoe UI', Tahoma, sans-serif; 
}

.tour-images { display:flex; gap:20px; flex-wrap:wrap; }
.main-image { flex:2; }
.main-image img { 
    width:100%; max-width:500px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.15); object-fit:cover; 
}
.sub-images { flex:1; display:grid; grid-template-columns:repeat(2,1fr); gap:10px; }
.sub-images img { 
    width:100%; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; cursor:pointer; 
}
.sub-images img:hover { transform: scale(1.05); box-shadow:0 4px 12px rgba(0,0,0,0.2); }
.no-img { color:#999; font-style:italic; text-align:center; padding:10px; }

.tour-info-schedule { display:flex; gap:20px; flex-wrap:wrap; }
.tour-info, .tour-schedule { 
    flex:1; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05); background:#fff; 
}
.tour-info p { margin:8px 0; font-size:14px; line-height:1.6; }
.price { color:#28a745; font-weight:600; }
.tour-schedule ul.schedule-list { padding-left:20px; }
.tour-schedule ul.schedule-list li { margin:8px 0; line-height:1.5; }

@media screen and (max-width:1024px){
    .tour-images { flex-direction:column; }
    .sub-images { grid-template-columns:repeat(3,1fr); }
    .main-image img { max-width:100%; }
}
@media screen and (max-width:768px){
    .tour-info-schedule { flex-direction:column; }
    .sub-images { grid-template-columns:repeat(2,1fr); }
}
</style>
