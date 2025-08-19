
<h1 class="h5 mb-4"><?= htmlspecialchars($pageTitle ?? 'Thêm tour mới') ?></h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger py-2 px-3 small">
        <ul class="mb-0">
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form id="addTourForm" method="post" enctype="multipart/form-data" class="mb-3 small">

    <div id="step1">
        <div class="mb-2">
            <label for="name" class="form-label fw-medium">Tên tour</label>
            <input type="text" name="name" id="name" class="form-control form-control-sm"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="Nhập tên tour" required>
        </div>

        <div class="mb-2">
            <label for="description" class="form-label fw-medium">Mô tả</label>
            <textarea name="description" id="description" class="form-control form-control-sm" rows="3"
                      placeholder="Nhập mô tả"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>

        <div class="row g-2 mb-2">
            <div class="col-6">
                <label for="price" class="form-label fw-medium">Giá</label>
                <input type="number" name="price" id="price" class="form-control form-control-sm"
                       value="<?= htmlspecialchars($_POST['price'] ?? 0) ?>" placeholder="Giá">
            </div>
            <div class="col-6">
                <label for="quantity" class="form-label fw-medium">Số lượng</label>
                <input type="number" name="quantity" id="quantity" class="form-control form-control-sm"
                       value="<?= htmlspecialchars($_POST['quantity'] ?? 0) ?>" placeholder="Số lượng">
            </div>
        </div>

        <div class="row g-2 mb-2">
            <div class="col-6">
                <label for="departure" class="form-label fw-medium">Điểm khởi hành</label>
                <input type="text" name="departure" id="departure" class="form-control form-control-sm"
                       value="<?= htmlspecialchars($_POST['departure'] ?? '') ?>" placeholder="Điểm khởi hành">
            </div>
            <div class="col-3">
                <label for="departure_date" class="form-label fw-medium">Ngày bắt đầu</label>
                <input type="date" name="departure_date" id="start_date" class="form-control form-control-sm"
                       value="<?= htmlspecialchars($_POST['departure_date'] ?? '') ?>">
            </div>
            <div class="col-3">
                <label for="end_date" class="form-label fw-medium">Ngày kết thúc</label>
                <input type="date" name="end_date" id="end_date" class="form-control form-control-sm"
                       value="<?= htmlspecialchars($_POST['end_date'] ?? '') ?>">
            </div>
        </div>

        <div class="mb-2">
            <label class="form-label fw-medium">Điểm đến</label>
            <input type="text" id="searchDestination" class="form-control form-control-sm" placeholder="Gõ để tìm...">
            <div id="destinationList" class="border rounded bg-white mt-1 p-1" style="max-height:120px; overflow-y:auto; display:none; z-index:10;"></div>
            <div id="destinationSelected" class="d-flex flex-wrap gap-1 mt-1"></div>
            <input type="hidden" name="destinations" id="destinationsInput">
        </div>

        <div class="mb-2">
            <label class="form-label fw-medium">Danh mục</label>
            <input type="text" id="searchCategory" class="form-control form-control-sm" placeholder="Gõ để tìm...">
            <div id="categoryList" class="border rounded bg-white mt-1 p-1" style="max-height:120px; overflow-y:auto; display:none; z-index:10;"></div>
            <div id="categorySelected" class="d-flex flex-wrap gap-1 mt-1"></div>
            <input type="hidden" name="categories" id="categoriesInput">
        </div>

        <div class="mb-2">
            <label class="form-label fw-medium">Ảnh chính</label>
            <input type="file" name="main_image" accept="image/*" class="form-control form-control-sm" onchange="previewMain(this)">
            <div id="mainPreview" class="mt-1 d-flex gap-1"></div>
        </div>

        <div class="mb-2">
            <label class="form-label fw-medium">Ảnh phụ</label>
            <input type="file" name="sub_images[]" multiple accept="image/*" class="form-control form-control-sm" onchange="previewSubs(this)">
            <div id="subPreview" class="mt-1 d-flex flex-wrap gap-1"></div>
        </div>

        <div class="mb-2">
            <label class="form-label fw-medium">Trạng thái</label>
            <select name="status" class="form-select form-select-sm">
                <option value="active" <?= (($_POST['status'] ?? '') == 'active') ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= (($_POST['status'] ?? '') == 'inactive') ? 'selected' : '' ?>>Inactive</option>
                <option value="paused" <?= (($_POST['status'] ?? '') == 'paused') ? 'selected' : '' ?>>Paused</option>
            </select>
        </div>

        <button type="button" class="btn btn-primary btn-sm mt-2" onclick="goStep2()">Tiếp theo: Lịch trình</button>
    </div>
    <div id="step2" class="d-none flex-column gap-2">
        <h6 class="mb-2">Lịch trình</h6>
        <div id="timeline" class="d-flex flex-column gap-1"></div>
        <button type="submit" class="btn btn-success btn-sm mt-2">Lưu Tour</button>
    </div>

</form>

<script>
const destinationsData = <?= json_encode($destinations) ?>;
const categoriesData   = <?= json_encode($categories) ?>;

function setupSearch(inputId, listId, selectedId, data){
    const input = document.getElementById(inputId);
    const list  = document.getElementById(listId);
    const selected = document.getElementById(selectedId);
    const hidden = document.getElementById(inputId==='searchDestination'?'destinationsInput':'categoriesInput');
    let selectedItems = [];

    function renderSelected(){
        selected.innerHTML = '';
        selectedItems.forEach(item=>{
            const span = document.createElement('span');
            span.className = 'badge bg-primary me-1 mb-1';
            span.style.cursor='pointer';
            span.textContent = item.name + ' ×';
            span.onclick = ()=>{ selectedItems = selectedItems.filter(s=>s.id!==item.id); renderSelected(); }
            selected.appendChild(span);
        });
        hidden.value = selectedItems.map(s=>s.id).join(',');
    }

    input.addEventListener('input', ()=>{
        const val = input.value.toLowerCase();
        list.innerHTML = '';
        if(!val){ list.style.display='none'; return; }
        const matches = data.filter(d=>d.name.toLowerCase().includes(val));
        matches.forEach(m=>{
            if(!selectedItems.find(s=>s.id===m.id)){
                const div = document.createElement('div');
                div.textContent = m.name;
                div.className = 'p-1';
                div.style.cursor='pointer';
                div.onclick = ()=>{
                    selectedItems.push({id:m.id,name:m.name});
                    renderSelected();
                    input.value=''; list.style.display='none';
                }
                list.appendChild(div);
            }
        });
        list.style.display = matches.length?'block':'none';
    });
}
setupSearch('searchDestination','destinationList','destinationSelected', destinationsData.map(d=>({id:d.destination_id,name:d.name})));
setupSearch('searchCategory','categoryList','categorySelected', categoriesData.map(c=>({id:c.category_id,name:c.name})));

function previewMain(input){
    const preview = document.getElementById('mainPreview'); preview.innerHTML='';
    if(input.files && input.files[0]){
        const reader = new FileReader();
        reader.onload = e=>{
            const img = document.createElement('img');
            img.src=e.target.result; img.width=100; img.className='border';
            preview.appendChild(img);
        }
        reader.readAsDataURL(input.files[0]);
    }
}
function previewSubs(input){
    const preview = document.getElementById('subPreview'); preview.innerHTML='';
    if(input.files){
        Array.from(input.files).forEach(f=>{
            const reader = new FileReader();
            reader.onload=e=>{
                const img = document.createElement('img'); img.src=e.target.result; img.width=80; img.className='border';
                preview.appendChild(img);
            }
            reader.readAsDataURL(f);
        });
    }
}

let dayCounter=0;
const timeline = document.getElementById('timeline');
function updateTimeline(){
    const start = document.getElementById('start_date').value;
    const end = document.getElementById('end_date').value;
    if(!start || !end) return;
    const startDate = new Date(start);
    const endDate = new Date(end);
    let numDays = Math.floor((endDate-startDate)/(1000*60*60*24))+1;
    timeline.innerHTML=''; dayCounter=0;
    for(let i=1;i<=numDays;i++) addDay();
}
function addDay(title='', content=''){
    dayCounter++;
    const div = document.createElement('div');
    div.className='mb-1';
    div.innerHTML=`<div class="d-flex gap-1 align-items-center">
        <strong>Ngày ${dayCounter}</strong>
        <input type="text" name="schedules[${dayCounter}][title]" class="form-control form-control-sm flex-grow-1" placeholder="Tiêu đề" value="${title}">
        <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('div.mb-1').remove();">Xóa</button>
    </div>
    <textarea name="schedules[${dayCounter}][content]" class="form-control form-control-sm mt-1" placeholder="Nội dung" rows="2">${content}</textarea>`;
    timeline.appendChild(div);
}

document.getElementById('start_date').addEventListener('change', updateTimeline);
document.getElementById('end_date').addEventListener('change', updateTimeline);

function goStep2(){ document.getElementById('step1').classList.add('d-none'); document.getElementById('step2').classList.remove('d-none'); }
</script>
