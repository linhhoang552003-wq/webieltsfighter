<?php 
// Đổi đường dẫn nhúng file xử lý dữ liệu mới có tiền tố cauhoi_
require('cauhoi_xu_ly_du_lieu.php'); 
?>

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="container-fluid">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 bg-transparent p-0">
                <li class="breadcrumb-item"><a href="dethi_quanly.php">Quản lý Đề thi</a></li>
                <li class="breadcrumb-item"><a href="dethi_nhapchitiet.php?id=<?= $passage['dethi_id'] ?>"><?= htmlspecialchars($passage['ten_de']) ?></a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($passage['tieu_de_bai_doc']) ?></li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-5" id="khu-vuc-form-cau-hoi">
            <?php require('cauhoi_giao_dien_form.php'); ?>
        </div>

        <div class="col-lg-7">
            <?php require('cauhoi_giao_dien_danh_sach.php'); ?>
        </div>
    </div>
</div>

<script>
let trackingCount = <?= $next_order ?>;
let rowIndex = 0; // Biến định danh duy nhất cho từng hàng câu hỏi để gom cụm đáp án, tránh lệch mảng

CKEDITOR.replace('noi_dung_cau_hoi', {
    versionCheck: false,
    filebrowserUploadUrl: 'cauhoi_them.php?passage_id=<?= $passage_id ?>&sub_skill=<?= urlencode($ky_nang) ?>&upload_type=ckeditor',
    filebrowserImageUploadUrl: 'cauhoi_them.php?passage_id=<?= $passage_id ?>&sub_skill=<?= urlencode($ky_nang) ?>&upload_type=ckeditor',
    filebrowserUploadMethod: 'form',
    height: 180,
    removeButtons: 'About,Subscript,Superscript,Scayt,Anchor,Styles,SpecialChar'
});

// CẬP NHẬT: Hàm kiểm tra loại câu hỏi và xử lý lỗi chặn Required ẩn của HTML5
function toggleFormType() {
    let loai_select = document.getElementById('loai_cau_hoi');
    if (!loai_select) return;

    let loai = loai_select.value;
    let khuTuLuan = document.getElementById('khu-vuc-tu-luan');
    let khuTracNghiem = document.getElementById('khu-vuc-trac-nghiem');
    
    if (loai === 'essay' || loai === 'speaking') {
        if(khuTuLuan) khuTuLuan.style.display = 'block';
        if(khuTracNghiem) {
            khuTracNghiem.style.display = 'none';
            // Gỡ bỏ hoàn toàn thuộc tính required của các ô trắc nghiệm ẩn để không bị khóa Form khi bấm Lưu
            khuTracNghiem.querySelectorAll('input').forEach(el => {
                el.removeAttribute('required');
            });
        }
    } else {
        if(khuTuLuan) khuTuLuan.style.display = 'none';
        if(khuTracNghiem) {
            khuTracNghiem.style.display = 'block';
            // Bật lại thuộc tính required bắt buộc nhập đối với các ô đáp án trắc nghiệm
            khuTracNghiem.querySelectorAll('.input-dap-an').forEach(el => {
                el.setAttribute('required', 'required');
            });
        }
        updateAnswerPlaceholder();
    }
}

function updateAnswerPlaceholder() {
    let selectEl = document.getElementById('loai_cau_hoi');
    if(!selectEl) return;
    let loai = selectEl.value;
    let txtPlaceholder = "Đáp án...";
    if (loai === "multiple_choice") txtPlaceholder = "A, B, C hoặc D...";
    else if (loai === "true_false") txtPlaceholder = "TRUE/FALSE...";
    document.querySelectorAll('.input-dap-an').forEach(el => el.placeholder = txtPlaceholder);
}

// Thay thế hàm tạo hàng câu hỏi mới
function themODapAn() {
    trackingCount++;
    rowIndex++; // Tăng số định danh hàng câu hỏi
    
    let selectEl = document.getElementById('loai_cau_hoi');
    let loai = selectEl ? selectEl.value : '';
    let txtPlaceholder = "Đáp án...";
    if (loai === "multiple_choice") txtPlaceholder = "A, B, C hoặc D...";
    else if (loai === "true_false") txtPlaceholder = "TRUE/FALSE...";

    const container = document.getElementById('danh-sach-dap-an');
    if(!container) return;
    
    // Nếu đang ở chế độ tự luận/writing, ô tạo mới này sẽ không cần thuộc tính 'required'
    let isRequired = (loai === 'essay' || loai === 'speaking') ? '' : 'required';
    
    const template = `
        <div class="row mb-2 mt-2 align-items-start border-bottom pb-3 hang-cau-hoi">
            <div class="col-2 px-1">
                <input type="number" name="thu_tu_arr[]" class="form-control px-1 text-center font-weight-bold text-danger" value="${trackingCount}">
            </div>
            <div class="col-5 px-1">
                <input type="text" name="tieu_de_cau_hoi_arr[]" class="form-control" placeholder="Ví dụ: The emphasis is on...">
            </div>
            <div class="col-5 px-1">
                <div id="vung_chua_dap_an_${rowIndex}">
                    <div class="d-flex align-items-center mb-1 group-input-dap-an">
                        <input type="text" name="dap_an_dung_arr[${rowIndex}][]" class="form-control input-dap-an form-control-sm" placeholder="${txtPlaceholder}" ${isRequired}>
                        <button type="button" class="btn btn-sm btn-success ml-1 px-2" onclick="themOAnPhu(${rowIndex}, '${txtPlaceholder}')" title="Thêm đáp án đúng thay thế">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', template);
}

// Hàm bổ sung ô đáp án đúng thay thế cho hàng câu hỏi cụ thể
function themOAnPhu(idHang, placeholderText) {
    const vungChua = document.getElementById(`vung_chua_dap_an_${idHang}`);
    if(!vungChua) return;
    
    let selectEl = document.getElementById('loai_cau_hoi');
    let loai = selectEl ? selectEl.value : '';
    let isRequired = (loai === 'essay' || loai === 'speaking') ? '' : 'required';
    
    const templateOPhu = `
        <div class="d-flex align-items-center mb-1 mt-1 group-input-dap-an">
            <input type="text" name="dap_an_dung_arr[${idHang}][]" class="form-control input-dap-an form-control-sm border-info" placeholder="Hoặc: ${placeholderText}" ${isRequired}>
            <button type="button" class="btn btn-sm btn-danger ml-1 px-2" onclick="xoaOAnPhu(this)" title="Xóa ô này">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    `;
    vungChua.insertAdjacentHTML('beforeend', templateOPhu);
}

// Hàm xóa bớt ô đáp án đúng thay thế nếu tạo thừa
function xoaOAnPhu(buttonElement) {
    const groupInput = buttonElement.closest('.group-input-dap-an');
    if(groupInput) {
        groupInput.remove();
    }
}

// =================================================================
// ĐOẠN CODE ĐỔ DỮ LIỆU TỪ BẢNG VÀO FORM KHI BẤM NÚT SỬA
// =================================================================
function kíchHoạtSửaCâuHỏi(btn) {
    // 1. Lấy dữ liệu ẩn từ nút sửa được nhấn
    let parentId   = btn.getAttribute('data-id');
    let loai       = btn.getAttribute('data-loai');
    let thuTu      = btn.getAttribute('data-thutu');
    let noiDung    = btn.getAttribute('data-noidung');
    let JSONDapAn  = btn.getAttribute('data-dapan'); 

    // 2. Chuyển đổi trạng thái giao diện Form sang Chế độ sửa
    let formCardTitle = document.querySelector('#khu-vuc-form-cau-hoi .card-title, #khu-vuc-form-cau-hoi h4, #khu-vuc-form-cau-hoi h5');
    if(formCardTitle) formCardTitle.innerHTML = `<i class="bi bi-pencil-square text-warning"></i> ĐANG SỬA CÂU HỎI (Mã: #${parentId})`;

    let formElement = document.querySelector('#khu-vuc-form-cau-hoi form');
    if(formElement) {
        // Gắn tín hiệu gửi dữ liệu cho file PHP xử lý cập nhật
        let inputAction = formElement.querySelector('input[name="action"]');
        if(!inputAction) {
            formElement.insertAdjacentHTML('beforeend', `<input type="hidden" name="action" value="update_question">`);
        } else {
            inputAction.value = "update_question";
        }

        let inputEditId = formElement.querySelector('input[name="edit_question_id"]');
        if(!inputEditId) {
            formElement.insertAdjacentHTML('beforeend', `<input type="hidden" name="edit_question_id" value="${parentId}">`);
        } else {
            inputEditId.value = parentId;
        }

        // Biến đổi nút "Thêm câu hỏi" thành nút "Cập nhật" màu cam
        let btnSubmit = formElement.querySelector('button[type="submit"]');
        if(btnSubmit) {
            btnSubmit.className = "btn btn-warning fw-bold shadow-sm px-4";
            btnSubmit.innerHTML = `<i class="bi bi-check-all"></i> Cập nhật câu hỏi`;
        }

        // Thêm nút "Hủy chế độ sửa" để quay lại trạng thái thêm mới ban đầu
        let btnCancel = document.getElementById('btn-huy-sua');
        if(!btnCancel) {
            let containerNut = btnSubmit.parentElement;
            containerNut.insertAdjacentHTML('beforeend', `<button type="button" id="btn-huy-sua" class="btn btn-secondary ms-2" onclick="huyCheDoSuaForm()">Hủy</button>`);
        }
    }

    // 3. Đổ dữ liệu text thô vào các Input tương ứng
    let selectLoai = document.getElementById('loai_cau_hoi');
    if(selectLoai) {
        selectLoai.value = loai;
        toggleFormType(); // Kích hoạt ẩn/hiển thị & cập nhật lại required hợp lý
    }

    let inputThuTuSingle = document.getElementById('thu_tu_single');
    if(inputThuTuSingle) inputThuTuSingle.value = thuTu;

    // Đổ nội dung văn bản vào khung soạn thảo CKEditor
    if(CKEDITOR.instances['noi_dung_cau_hoi']) {
        CKEDITOR.instances['noi_dung_cau_hoi'].setData(noiDung);
    }

    // 4. Tái cấu trúc và đổ lại toàn bộ danh sách các đáp án con / đáp án phụ thay thế
    const container = document.getElementById('danh-sach-dap-an');
    if(container) {
        container.innerHTML = ''; // Làm sạch các ô nhập liệu cũ đang hiển thị rải rác
        if (JSONDapAn) {
            try {
                let listSubQuestions = JSON.parse(JSONDapAn);
                let currentPlaceholder = "Đáp án...";
                if (loai === "multiple_choice") currentPlaceholder = "A, B, C hoặc D...";
                else if (loai === "true_false") currentPlaceholder = "TRUE/FALSE...";
                
                let isRequired = (loai === 'essay' || loai === 'speaking') ? '' : 'required';

                listSubQuestions.forEach(function(item) {
                    rowIndex++;
                    let answerGroupHtml = '';

                    if(Array.isArray(item.answers)) {
                        item.answers.forEach(function(ansText, idx) {
                            if(idx === 0) {
                                answerGroupHtml += `
                                    <div class="d-flex align-items-center mb-1 group-input-dap-an">
                                        <input type="text" name="dap_an_dung_arr[${rowIndex}][]" class="form-control input-dap-an form-control-sm" value="${ansText.replace(/"/g, '&quot;')}" placeholder="${currentPlaceholder}" ${isRequired}>
                                        <button type="button" class="btn btn-sm btn-success ml-1 px-2" onclick="themOAnPhu(${rowIndex}, '${currentPlaceholder}')">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </div>`;
                            } else {
                                answerGroupHtml += `
                                    <div class="d-flex align-items-center mb-1 mt-1 group-input-dap-an">
                                        <input type="text" name="dap_an_dung_arr[${rowIndex}][]" class="form-control input-dap-an form-control-sm border-info" value="${ansText.replace(/"/g, '&quot;')}" placeholder="Hoặc: ${currentPlaceholder}" ${isRequired}>
                                        <button type="button" class="btn btn-sm btn-danger ml-1 px-2" onclick="xoaOAnPhu(this)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>`;
                            }
                        });
                    }

                    let rowTemplate = `
                        <div class="row mb-2 mt-2 align-items-start border-bottom pb-3 hang-cau-hoi">
                            <div class="col-2 px-1">
                                <input type="number" name="thu_tu_arr[]" class="form-control px-1 text-center font-weight-bold text-danger" value="${item.order}">
                            </div>
                            <div class="col-5 px-1">
                                <input type="text" name="tieu_de_cau_hoi_arr[]" class="form-control" value="${item.title ? item.title.replace(/"/g, '&quot;') : ''}" placeholder="Tiêu đề...">
                            </div>
                            <div class="col-5 px-1">
                                <div id="vung_chua_dap_an_${rowIndex}">
                                    ${answerGroupHtml}
                                </div>
                            </div>
                        </div>`;
                    container.insertAdjacentHTML('beforeend', rowTemplate);
                });
            } catch (e) {
                console.error("Lỗi biên dịch cấu trúc chuỗi đáp án JSON: ", e);
            }
        }
    }

    // Cuộn màn hình nhẹ nhàng về phía góc form bên trái để tiến hành chỉnh sửa
    document.getElementById('khu-vuc-form-cau-hoi').scrollIntoView({ behavior: 'smooth' });
}

// Hàm giải phóng form, quay lại trạng thái Thêm câu hỏi thông thường
function huyCheDoSuaForm() {
    let formCardTitle = document.querySelector('#khu-vuc-form-cau-hoi .card-title, #khu-vuc-form-cau-hoi h4, #khu-vuc-form-cau-hoi h5');
    if(formCardTitle) formCardTitle.innerHTML = `<i class="bi bi-plus-circle text-primary"></i> THÊM CÂU HỎI MỚI`;

    let formElement = document.querySelector('#khu-vuc-form-cau-hoi form');
    if(formElement) {
        let inputAction = formElement.querySelector('input[name="action"]');
        if(inputAction) inputAction.value = "add_question";
        let inputEditId = formElement.querySelector('input[name="edit_question_id"]');
        if(inputEditId) inputEditId.remove();

        let btnSubmit = formElement.querySelector('button[type="submit"]');
        if(btnSubmit) {
            btnSubmit.className = "btn btn-primary fw-bold shadow-sm px-4";
            btnSubmit.innerHTML = `<i class="bi bi-plus-lg"></i> Thêm câu hỏi`;
        }
        let btnCancel = document.getElementById('btn-huy-sua');
        if(btnCancel) btnCancel.remove();

        formElement.reset();
        if(CKEDITOR.instances['noi_dung_cau_hoi']) CKEDITOR.instances['noi_dung_cau_hoi'].setData('');
        const container = document.getElementById('danh-sach-dap-an');
        if(container) container.innerHTML = '';
        trackingCount = <?= $next_order ?>;
        toggleFormType();
    }
}

window.onload = function() {
    let listInputs = document.querySelectorAll('input[name="thu_tu_arr[]"]');
    if (listInputs.length > 0) { 
        trackingCount = parseInt(listInputs[listInputs.length - 1].value); 
    } else {
        let singleInput = document.getElementById('thu_tu_single');
        if (singleInput) trackingCount = parseInt(singleInput.value);
    }
    toggleFormType(); 
};
</script>

<?php 
require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); 
?>