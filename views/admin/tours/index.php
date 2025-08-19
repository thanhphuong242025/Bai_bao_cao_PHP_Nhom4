<h1 class="mb-3"></h1>

<a href="/admin/tours/add" class="btn btn-success btn-sm mb-3">
    <i class="fa fa-plus"></i> Thêm tour
</a>

<div class="d-flex flex-wrap gap-2 mb-3">
    <input type="text" id="searchInput" class="form-control flex-grow-1" placeholder="Tìm kiếm tên tour...">
    <button onclick="printTable()" class="btn btn-info">Print / PDF</button>
</div>

<div class="table-responsive">
    <table class="table table-borderless table-hover align-middle" id="tourTable">
        <thead class="bg-secondary text-white">
            <tr>
                <th>Ảnh</th>
                <th>Tên tour</th>
                <th>Khởi hành</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Ngày bắt đầu</th>
                <th>Ngày kết thúc</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php if(!empty($tours)): ?>
            <?php foreach($tours as $tour): ?>
                <tr class="align-middle">
                    <td>
                        <?php if(!empty($tour['image_url'])): ?>
                            <img src="/assets/uploads/tours/<?= htmlspecialchars($tour['image_url']) ?>" class="img-thumbnail" style="width:50px;height:50px;object-fit:cover;">
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="fw-medium"><?= htmlspecialchars($tour['name']) ?></td>
                    <td><?= htmlspecialchars($tour['departure'] ?? '-') ?></td>
                    <td class="<?= ((int)$tour['quantity']==0?'text-danger fw-bold':'') ?>"><?= (int)$tour['quantity'] ?></td>
                    <td><?= number_format($tour['price'],0,',','.') ?>₫</td>
                    <td><?= !empty($tour['departure_date']) ? date('d/m/Y', strtotime($tour['departure_date'])) : '-' ?></td>
                    <td><?= !empty($tour['end_date']) ? date('d/m/Y', strtotime($tour['end_date'])) : '-' ?></td>
                    <td>
                        <span class="badge 
                            <?= $tour['status']=='active'?'bg-success':'' ?>
                            <?= $tour['status']=='inactive'?'bg-secondary':'' ?>
                            <?= $tour['status']=='paused'?'bg-warning text-dark':'' ?>
                        "><?= ucfirst($tour['status']) ?></span>
                    </td>
                    <td>
                        <a href="/admin/tours/view/<?= (int)$tour['tour_id'] ?>" class="btn btn-sm btn-outline-info me-1">
                            <i class="fa fa-eye"></i>
                        </a>
                        <a href="/admin/tours/edit/<?= (int)$tour['tour_id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                            <i class="fa fa-edit"></i>
                        </a>
                        <a href="/admin/tours/delete/<?= (int)$tour['tour_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xác nhận xóa?')">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" class="text-center text-muted py-3">Chưa có tour nào</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div id="pagination" class="text-center mt-3"></div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<iframe id="printFrame" style="display:none;"></iframe>

<script>
const searchInput = document.getElementById('searchInput');
const table = document.getElementById('tourTable');
const tbodyRows = Array.from(table.tBodies[0].rows);
const rowsPerPage = 10;
let currentPage = 1;

searchInput.addEventListener('input', ()=>paginate(1));

function paginate(page){
    currentPage = page;
    const filter = searchInput.value.toLowerCase();
    const filteredRows = tbodyRows.filter(r=>{
        const name = r.cells[1].textContent.toLowerCase();
        return name.includes(filter);
    });
    tbodyRows.forEach(r=>r.style.display='none');
    const start = (page-1)*rowsPerPage;
    const end = start+rowsPerPage;
    filteredRows.slice(start,end).forEach(r=>r.style.display='');

    const paginationDiv = document.getElementById('pagination');
    paginationDiv.innerHTML='';
    if(filteredRows.length <= rowsPerPage) return; 

    const pageCount = Math.ceil(filteredRows.length/rowsPerPage);
    for(let i=1;i<=pageCount;i++){
        const btn = document.createElement('button');
        btn.textContent=i;
        btn.className = 'btn btn-sm btn-outline-primary mx-1';
        if(i===page){ btn.classList.add('active'); }
        btn.addEventListener('click', ()=>paginate(i));
        paginationDiv.appendChild(btn);
    }
}
paginate(1);

function printTable(){
    const tableClone = table.cloneNode(true);
    tableClone.querySelectorAll('img').forEach(img=>{
        img.style.width='50px';
        img.style.height='50px';
    });
    const iframe = document.getElementById('printFrame');
    const doc = iframe.contentDocument || iframe.contentWindow.document;
    doc.open();
    doc.write('<html><head><title>Danh sách tour</title>');
    doc.write('<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">');
    doc.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">');
    doc.write('<style>table{width:100%;border-collapse:collapse;}th,td{border:1px solid #999;padding:6px;text-align:left;}th{background:#f9f9f9;} img{width:50px;height:50px;object-fit:cover;border-radius:6px;}</style>');
    doc.write('</head><body>');
    doc.write(tableClone.outerHTML);
    doc.write('</body></html>');
    doc.close();
    iframe.contentWindow.focus();
    iframe.contentWindow.print();
}
</script>
