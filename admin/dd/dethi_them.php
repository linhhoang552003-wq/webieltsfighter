<?php 
// 1. Kết nối database và include header
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');

if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

// 2. Xử lý khi Admin nhấn nút Lưu
if(isset($_POST['btnSave'])) {
    $tieu_de = mysqli_real_escape_string($conn, $_POST['tieu_de']);
    $ky_nang = mysqli_real_escape_string($conn, $_POST['ky_nang']);
    $thoi_gian = mysqli_real_escape_string($conn, $_POST['thoi_gian']);
    $loai_de_thi = mysqli_real_escape_string($conn, $_POST['loai_de_thi']);
    
    $ngay_thi = ($loai_de_thi == 'Luyện tập' || empty($_POST['ngay_thi'])) ? "NULL" : "'" . mysqli_real_escape_string($conn, $_POST['ngay_thi']) . "'";
    $danhmuc_chitiet_id = isset($_POST['danhmuc_chitiet_id']) && intval($_POST['danhmuc_chitiet_id']) > 0 ? intval($_POST['danhmuc_chitiet_id']) : "NULL";

    $sql = "INSERT INTO dethi (tieu_de, ky_nang, thoi_gian, loai_de_thi, ngay_thi, danhmuc_chitiet_id) 
            VALUES ('$tieu_de', '$ky_nang', '$thoi_gian', '$loai_de_thi', $ngay_thi, $danhmuc_chitiet_id)";
    
    if(mysqli_query($conn, $sql)) {
        $last_id = mysqli_insert_id($conn);
        echo "<div class='alert alert-success m-4 shadow-sm border-0' style='border-radius: 6px; border-left: 5px solid #1cc88a !important; padding: 15px;'>
                <i class='fas fa-check-circle mr-2'></i> Thêm đề thi thành công! Đang chuyển hướng sang trang nhập nội dung chi tiết...
              </div>";
        echo "<script>
                setTimeout(function(){
                    window.location.href = 'dethi_nhapchitiet.php?id=$last_id';
                }, 1500);
              </script>";
    } else {
        echo "<div class='alert alert-danger m-4 shadow-sm border-0' style='border-radius: 6px; padding: 15px;'>
                <i class='fas fa-exclamation-triangle mr-2'></i> Lỗi SQL: " . mysqli_error($conn) . "
              </div>";
    }
}
?>

<div class="container-fluid pb-5">
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-2">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Quản lý Đề Thi IELTS</h1>
        <a href="dethi_quanly.php" class="btn btn-white shadow-sm text-primary font-weight-bold border" style="border-radius: 6px; padding: 0.5rem 1.2rem;">
            <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách
        </a>
    </div>

    <div class="card shadow border-0 mb-4" style="border-radius: 12px; overflow: hidden;">
        <div class="card-header bg-primary text-white py-3">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-sliders-h mr-2"></i>Thiết lập cấu trúc đề thi mới</h6>
        </div>
        
        <div class="card-body p-4 p-md-5 text-dark"> 
            <form method="POST" action="">
                
                <div class="form-group row">
                    <div class="col-md-8 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-heading mr-1 text-primary"></i> Tên đề thi <span class="text-danger">*</span></label>
                        <input type="text" name="tieu_de" class="form-control py-4" style="border-radius: 6px;" placeholder="Ví dụ: Đề thi thử IELTS Tháng 5 - Cơ sở Trần Nguyên Hãn" required>
                    </div>
                    <div class="col-md-4">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-layer-group mr-1 text-success"></i> Kỹ năng chính <span class="text-danger">*</span></label>
                        <select name="ky_nang" id="ky_nang" class="form-control h-auto" style="border-radius: 6px; padding: 0.6rem 1rem;" onchange="updateSubCategory()" required>
                            <option value="">-- Chọn kỹ năng --</option>
                            <option value="Listening">Listening</option>
                            <option value="Reading">Reading</option>
                            <option value="Writing">Writing</option>
                            <option value="Speaking">Speaking</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-tags mr-1 text-info"></i> Phân loại chi tiết <span class="text-danger">*</span></label>
                        <select name="danhmuc_chitiet_id" id="danhmuc_chitiet_id" class="form-control h-auto" style="border-radius: 6px; padding: 0.6rem 1rem;" required>
                            <option value="">-- Vui lòng chọn Kỹ năng trước --</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-bookmark mr-1 text-warning"></i> Mục đích thi <span class="text-danger">*</span></label>
                        <select name="loai_de_thi" id="loai_de_thi" class="form-control h-auto" style="border-radius: 6px; padding: 0.6rem 1rem;" onchange="toggleNgayThi()" required>
                            <option value="Luyện tập">Luyện tập tự do</option>
                            <option value="Kiểm tra giữa kỳ" selected>Thi giữa kỳ</option>
                            <option value="Kiểm tra cuối kỳ">Thi cuối kỳ</option>
                        </select>
                    </div>

                    <div class="col-md-4" id="ngay_thi_container">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-calendar-alt mr-1 text-danger"></i> Ngày thi dự kiến<span class="text-danger">*</span></label>
                        <input type="date" name="ngay_thi" id="ngay_thi" class="form-control py-4" style="border-radius: 6px;" required>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-4">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-stopwatch mr-1 text-secondary"></i> Thời gian làm bài <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="thoi_gian" class="form-control py-4" value="60" min="1" style="border-top-left-radius: 6px; border-bottom-left-radius: 6px;">
                            <div class="input-group-append">
                                <span class="input-group-text bg-light border text-dark font-weight-bold px-3" style="border-top-right-radius: 6px; border-bottom-right-radius: 6px;">Phút</span>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4" style="border-top: 2px dashed #e3e6f0;">
                
                <div class="d-flex justify-content-end">
                    <button type="reset" class="btn btn-light px-4 py-2 font-weight-bold text-muted border mr-2" style="border-radius: 6px;">Làm mới</button>
                    <button type="submit" name="btnSave" class="btn btn-primary px-4 py-2 font-weight-bold shadow-sm">
                        Khởi tạo đề thi <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleNgayThi() {
    const loaiDeThi = document.getElementById('loai_de_thi').value;
    const ngayThiInput = document.getElementById('ngay_thi');
    const ngayThiContainer = document.getElementById('ngay_thi_container');
    
    if (loaiDeThi === 'Luyện tập') {
        ngayThiContainer.style.display = 'none';
        ngayThiInput.removeAttribute('required');
        ngayThiInput.value = '';
    } else {
        ngayThiContainer.style.display = 'block';
        ngayThiInput.setAttribute('required', 'required');
        if (!ngayThiInput.value) {
            const today = new Date().toISOString().split('T')[0];
            ngayThiInput.value = today; 
        }
    }
}

document.addEventListener("DOMContentLoaded", function() {
    toggleNgayThi();
});

function updateSubCategory() {
    const skill = document.getElementById('ky_nang').value;
    const subCatSelect = document.getElementById('danhmuc_chitiet_id');
    
    subCatSelect.innerHTML = '<option value="">-- Chọn phân loại --</option>';
    
    const data = {
        'FullTest': [
            { id: 1, name: 'Đề Reading & Listening' },
            { id: 2, name: 'Đề 4 kỹ năng' }
        ],
        'Reading': [
            { id: 3, name: 'Full đề Reading' },
            { id: 4, name: 'Passage 1' },
            { id: 5, name: 'Passage 2' },
            { id: 6, name: 'Passage 3' }
        ],
        'Listening': [
            { id: 7, name: 'Full đề Listening' },
            { id: 8, name: 'Part 1' },
            { id: 9, name: 'Part 2' },
            { id: 10, name: 'Part 3' },
            { id: 11, name: 'Part 4' }
        ],
        'Writing': [
            { id: 12, name: 'Full đề Writing' },
            { id: 13, name: 'Task 1' },
            { id: 14, name: 'Task 2' }
        ],
        'Speaking': [
            { id: 15, name: 'Full đề Speaking' },
            { id: 16, name: 'Part 1' },
            { id: 17, name: 'Part 2' },
            { id: 18, name: 'Part 3' }
        ]
    };

    if (skill && data[skill]) {
        data[skill].forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name;
            subCatSelect.appendChild(option);
        });
    } else {
        subCatSelect.innerHTML = '<option value="">-- Không cần phân loại --</option>';
    }
}
</script>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>