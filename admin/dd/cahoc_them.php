<?php
// Cập nhật đường dẫn header cho đúng với project của bạn
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
?>

<div class="container-fluid pb-5">
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-2">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Quản lý Ca Học</h1>
    </div>

    <div class="card shadow mb-4 col-md-8 col-lg-6 mx-auto p-0" style="border-radius: 12px; border: none;">
        <div class="card-header bg-primary text-white py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-plus-circle mr-2"></i>Thêm ca học mới</h6>
        </div>
        
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="cahoc_add.php">
                
                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-clock mr-1 text-muted"></i> Tên ca học <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="name" placeholder="Ví dụ: Ca 1 (7h30 - 9h30), Ca tối..." style="border-radius: 6px;" required>
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-toggle-on mr-1 text-muted"></i> Trạng thái <span class="text-danger">*</span></label>
                    <select class="form-control" name="status" style="border-radius: 6px;" required>
                        <option value="1">Hoạt động</option>
                        <option value="0">Khóa</option>
                    </select>
                </div>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold shadow-sm mr-2" style="border-radius: 6px;">
                        <i class="fas fa-save mr-1"></i> Lưu ca học
                    </button>
                    <a href="cahoc.php" class="btn btn-secondary px-4 py-2 font-weight-bold shadow-sm" style="border-radius: 6px;">
                        <i class="fas fa-arrow-left mr-1"></i> Trở về
                    </a>
                </div>
                
            </form>
        </div>
    </div>
</div>

<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
?>