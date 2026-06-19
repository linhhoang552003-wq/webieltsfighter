<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $mota = mysqli_real_escape_string($conn, trim($_POST['mota']));
    
    if (!empty($name)) {
        // Tự động kiểm tra cấu trúc bảng để biết đang dùng cột 'name' hay 'ten'
        $column_name = 'name';
        $check_column = mysqli_query($conn, "SHOW COLUMNS FROM loaide LIKE 'name'");
        if (mysqli_num_rows($check_column) == 0) {
            $column_name = 'ten'; // Nếu không có cột 'name', chuyển sang dùng cột 'ten'
        }

        // 🛑 BẪY LỖI TRÙNG TÊN LOẠI ĐỀ THI
        $check_duplicate_sql = "SELECT id FROM loaide WHERE $column_name = '$name' LIMIT 1";
        $check_duplicate_result = mysqli_query($conn, $check_duplicate_sql);

        if (mysqli_num_rows($check_duplicate_result) > 0) {
            echo "<script>
                    alert('Thêm thất bại! Tên loại đề thi này đã tồn tại trong hệ thống. Vui lòng chọn tên khác.');
                    window.history.back();
                  </script>";
            exit();
        }

        // Thực hiện chèn dữ liệu theo cột chính xác
        $sql = "INSERT INTO loaide ($column_name, mota) VALUES ('$name', '$mota')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Thêm loại đề thi thành công!'); window.location.href='loaide.php';</script>";
            exit();
        } else {
            echo "<script>alert('Lỗi hệ thống: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>

<div class="container-fluid pb-5">
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-2">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Cấu hình Đề thi</h1>
    </div>

    <div class="card shadow mb-4 col-lg-8 mx-auto p-0" style="border-radius: 12px; border: none;">
        <div class="card-header bg-primary text-white py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-folder-plus mr-2"></i>Thêm loại hình đề thi mới</h6>
        </div>
        
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="">
                
                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-tags mr-1 text-muted"></i> Tên loại đề thi <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="name" placeholder="Ví dụ: Luyện tập tự do, Kiểm tra giữa kỳ, Thi thử THPT..." style="border-radius: 6px;" required>
                </div>
                
                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-comment-alt mr-1 text-muted"></i> Mô tả mục đích / hình thức</label>
                    <textarea name="mota" class="form-control" rows="5" placeholder="Nhập tóm tắt mô tả ngắn gọn về loại hình đề thi này..." style="border-radius: 6px; resize: none;"></textarea>
                </div>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold shadow-sm mr-2" style="border-radius: 6px;">
                        <i class="fas fa-save mr-1"></i> Lưu dữ liệu
                    </button>
                    <a href="loaide.php" class="btn btn-secondary px-4 py-2 font-weight-bold shadow-sm" style="border-radius: 6px;">
                        <i class="fas fa-arrow-left mr-1"></i> Trở về
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>