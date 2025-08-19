<h1 class="h5 mb-4">Sửa tour: <?= htmlspecialchars($tour['name']) ?></h1>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger py-2 px-3 small">
    <ul class="mb-0">
        <?php foreach ($errors as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form id="editTourForm" method="post" enctype="multipart/form-data" class="mb-3 small">

    <div id="step1">
        <div class="mb-3">
            <label for="name" class="form-label fw-medium">Tên tour</label>
            <input type="text" id="name" name="name" class="form-control form-control-sm" 
                value="<?= htmlspecialchars($tour['name']) ?>" required autocomplete="off">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-medium">Mô tả</label>
            <textarea id="description" name="description" class="form-control form-control-sm" rows="4"><?= htmlspecialchars($tour['description']) ?></textarea>
        </div>

        <div class="row mb-3">
            <div class="col">
                <label for="price" class="form-label fw-medium">Giá</label>
                <input type="number" id="price" name="price" class="form-control form-control-sm" value="<?= htmlspecialchars($tour['price']) ?>">
            </div>
            <div class="col">
                <label for="quantity" class="form-label fw-medium">Số lượng</label>
                <input type="number" id="quantity" name="quantity" class="form-control form-control-sm" value="<?= htmlspecialchars($tour['quantity']) ?>">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <label for="departure" class="form-label fw-medium">Điểm khởi hành</label>
                <input type="text" id="departure" name="departure" class="form-control form-control-sm" value="<?= htmlspecialchars($tour['departure']) ?>">
            </div>
            <div class="col">
                <label for="start_date" class="form-label fw-medium">Ngày khởi hành</label>
                <input type="date" id="start_date" name="departure_date" class="form-control form-control-sm" value="<?= htmlspecialchars($tour['departure_date']) ?>">
            </div>
            <div class="col">
                <label for="end_date" class="form-label fw-medium">Ngày kết thúc</label>
                <input type="date" id="end_date" name="end_date" class="form-control form-control-sm" value="<?= htmlspecialchars($tour['end_date']) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-medium">Điểm đến</label>
            <input type="text" id="searchDestination" class="form-control form-control-sm" placeholder="Gõ để tìm điểm đến...">
            <div id="destinationList" class="border p-1 mt-1 small" style="max-height:150px; overflow-y:auto; display:none;"></div>
            <div id="destinationSelected" class="mt-1 d-flex flex-wrap gap-1"></div>
            <input type="hidden" id="destinationsInput" name="destinations">
        </div>

        <div class="mb-3">
            <label class="form-label fw-medium">Danh mục</label>
            <input type="text" id="searchCategory" class="form-control form-control-sm" placeholder="Gõ để tìm danh mục...">
            <div id="categoryList" class="border p-1 mt-1 small" style="max-height:150px; overflow-y:auto; display:none;"></div>
            <div id="categorySelected" class="mt-1 d-flex flex-wrap gap-1"></div>
            <input type="hidden" id="categoriesInput" name="categories">
        </div>

        <div class="mb-3">
            <label class="form-label fw-medium">Ảnh chính hiện tại</label><br>
            <?php $main = array_filter($images, fn($img)=>$img['show']==1); ?>
            <?php if($main): ?>
                <img src="/assets/uploads/tours/<?= htmlspecialchars(reset($main)['image_url']) ?>" width="200" class="border p-1 mb-2"><br>
            <?php endif; ?>
            <label class="form-label fw-medium">Upload ảnh chính mới</label>
            <input type="file" id="main_image" name="main_image" class="form-control form-control-sm" accept="image/*" onchange="previewMain(this)">
            <div id="mainPreview" class="mt-1"></div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-medium">Ảnh phụ hiện tại</label><br>
            <div class="d-flex flex-wrap gap-1 mb-2">
                <?php foreach(array_filter($images, fn($img)=>$img['show']==0) as $sub): ?>
                    <img src="/assets/uploads/tours/<?= htmlspecialchars($sub['image_url']) ?>" width="100" class="border p-1">
                <?php endforeach; ?>
            </div>
            <label class="form-label fw-medium">Upload ảnh phụ mới</label>
            <input type="file" id="sub_images" name="sub_images[]" class="form-control form-control-sm" multiple accept="image/*" onchange="previewSubs(this)">
            <div id="subPreview" class="mt-1 d-flex flex-wrap gap-1"></div>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label fw-medium">Trạng thái</label>
            <select id="status" name="status" class="form-select form-select-sm" style="width:200px;">
                <option value="active" <?= $tour['status']=='active'?'selected':'' ?>>Active</option>
                <option value="inactive" <?= $tour['status']=='inactive'?'selected':'' ?>>Inactive</option>
                <option value="paused" <?= $tour['status']=='paused'?'selected':'' ?>>Paused</option>
            </select>
        </div>

        <div class="mb-3 d-flex gap-2">
            <button type="button" class="btn btn-primary btn-sm" onclick="goStep2()">Tiếp theo: Lịch trình</button>
            <button type="submit" class="btn btn-success btn-sm">Lưu Tour</button>
            <a href="/admin/tours" class="btn btn-secondary btn-sm">Quay lại</a>
        </div>
    </div>

    <div id="step2" style="display:none; flex-direction:column; gap:10px; margin-top:15px;">
        <h5>Lịch trình</h5>
        <div id="timeline" style="display:flex; flex-direction:column; gap:8px;"></div>
        <button type="button" class="btn btn-success btn-sm mt-2" onclick="submitForm()">Lưu Tour</button>
    </div>
</form>

<script>
const destinationsData = <?= json_encode($destinations) ?>;
const categoriesData   = <?= json_encode($categories) ?>;
const selectedDest     = <?= json_encode($selectedDest) ?>;
const selectedCate     = <?= json_encode($selectedCate) ?>;
const schedulesData    = <?= json_encode($schedules) ?>;

const timeline = document.getElementById('timeline');
let dayCounter = 0;

function setupSearch(inputId, listId, selectedId, data, preSelected=[]){
    const input = document.getElementById(inputId);
    const list  = document.getElementById(listId);
    const selected = document.getElementById(selectedId);
    const hidden   = document.getElementById(inputId==='searchDestination'?'destinationsInput':'categoriesInput');
    let selectedItems = [...preSelected];

    function renderSelected(){
        selected.innerHTML='';
        selectedItems.forEach(item=>{
            const span = document.createElement('span');
            span.textContent = item.name+' ×';
            span.style.cssText='padding:3px 8px;background:#007bff;color:white;border-radius:15px;cursor:pointer;';
            span.addEventListener('click', ()=>{ 
                selectedItems = selectedItems.filter(s=>s.id!==item.id);
                renderSelected();
            });
            selected.appendChild(span);
        });
        hidden.value = selectedItems.map(s=>s.id).join(',');
    }
    renderSelected();

    input.addEventListener('input', ()=>{
        const val = input.value.toLowerCase();
        list.innerHTML='';
        if(!val){ list.style.display='none'; return; }
        const matches = data.filter(d=>d.name.toLowerCase().includes(val));
        matches.forEach(m=>{
            if(!selectedItems.find(s=>s.id===m.id)){
                const div = document.createElement('div');
                div.textContent = m.name;
                div.style.cssText='padding:5px;cursor:pointer;';
                div.addEventListener('click', ()=>{
                    selectedItems.push({id:m.id,name:m.name});
                    renderSelected();
                    input.value=''; list.style.display='none';
                });
                list.appendChild(div);
            }
        });
        list.style.display = matches.length?'block':'none';
    });
}

setupSearch('searchDestination','destinationList','destinationSelected',
    destinationsData.map(d=>({id:d.destination_id,name:d.name})),
    selectedDest.map(d=>({id:d.destination_id,name:d.name}))
);
setupSearch('searchCategory','categoryList','categorySelected',
    categoriesData.map(c=>({id:c.category_id,name:c.name})),
    selectedCate.map(c=>({id:c.category_id,name:c.name}))
);

function previewMain(input){
    const preview = document.getElementById('mainPreview'); preview.innerHTML='';
    if(input.files && input.files[0]){
        const reader = new FileReader();
        reader.onload = e=>{
            const img = document.createElement('img');
            img.src = e.target.result; img.style.width='200px'; img.style.border='1px solid #ccc'; img.style.padding='2px';
            preview.appendChild(img);
        }
        reader.readAsDataURL(input.files[0]);
    }
}
function previewSubs(input){
    const preview = document.getElementById('subPreview'); preview.innerHTML='';
    if(input.files){
        Array.from(input.files).forEach(file=>{
            const reader = new FileReader();
            reader.onload = e=>{
                const img = document.createElement('img');
                img.src = e.target.result; img.style.width='120px'; img.style.border='1px solid #ccc'; img.style.padding='2px';
                preview.appendChild(img);
            }
            reader.readAsDataURL(file);
        });
    }
}

function updateTimeline(){
    const start = document.getElementById('start_date').value;
    const end   = document.getElementById('end_date').value;
    if(!start || !end) return;

    const startDate = new Date(start);
    const endDate   = new Date(end);
    let numDays = Math.floor((endDate - startDate)/(1000*60*60*24)) + 1;
    if(numDays < 1) numDays = 1;

    const oldSchedules = {};
    timeline.querySelectorAll('div.day').forEach((div, idx)=>{
        const title = div.querySelector('input')?.value || '';
        const content = div.querySelector('textarea')?.value || '';
        oldSchedules[idx+1] = {title, content};
    });

    timeline.innerHTML=''; dayCounter=0;
    for(let i=1;i<=numDays;i++){
        const s = oldSchedules[i] || {title:'', content:''};
        addDay(s.title, s.content);
    }
}

function addDay(title='', content=''){
    dayCounter++;
    const div = document.createElement('div');
    div.className='day';
    div.style.display='flex'; div.style.flexDirection='column'; div.style.gap='5px';
    div.innerHTML = `
        <div style="display:flex; gap:10px; align-items:center;">
            <strong>Ngày ${dayCounter}:</strong>
            <input type="text" name="schedules[${dayCounter}][title]" placeholder="Tiêu đề" value="${title}" style="flex:1; padding:6px;">
            <button type="button" onclick="this.closest('.day').remove();" style="padding:4px 8px;background:#dc3545;color:white;border:none;cursor:pointer;">Xóa</button>
        </div>
        <textarea name="schedules[${dayCounter}][content]" placeholder="Nội dung" style="padding:6px; min-height:60px;">${content}</textarea>
    `;
    timeline.appendChild(div);
}

document.getElementById('start_date').addEventListener('change', updateTimeline);
document.getElementById('end_date').addEventListener('change', updateTimeline);

schedulesData.forEach(s=>addDay(s.title, s.content));

function goStep2(){
    document.getElementById('step1').style.display='none';
    document.getElementById('step2').style.display='flex';
}

function submitForm(){ document.getElementById('editTourForm').submit(); }
</script>
