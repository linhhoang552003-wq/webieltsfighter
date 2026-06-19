<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

// Đồng bộ biến kết nối database
if (!isset($conn) && isset($connect)) { $conn = $connect; }

if (isset($_POST['btnSave'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $lich_hoc = mysqli_real_escape_string($conn, trim($_POST['lich_hoc'])); // Nhận dữ liệu lịch học
    $khaigiang = mysqli_real_escape_string($conn, $_POST['khaigiang']);
    $hankhaigiang = mysqli_real_escape_string($conn, $_POST['hankhaigiang']);

    // --- BẮT ĐẦU BẪY LỖI LOGIC NGÀY THÁNG, TRÙNG TÊN & TRỐNG LỊCH HỌC ---
    $hom_nay = date('Y-m-d');
    
    if (empty($lich_hoc)) {
        echo "<script>
                alert('Thêm thất bại! Vui lòng nhập lịch học cho khóa học này.');
                window.history.back();
              </script>";
        exit();
    }

    if (strtotime($khaigiang) < strtotime($hom_nay)) {
        echo "<script>
                alert('Thêm thất bại! Ngày khai giảng không được chọn trước ngày hôm nay.');
                window.history.back();
              </script>";
        exit();
    }

    if (strtotime($hankhaigiang) < strtotime($khaigiang)) {
        echo "<script>
                alert('Thêm thất bại! Hạn khai giảng không được chọn trước ngày khai giảng.');
                window.history.back();
              </script>";
        exit();
    }

    $check_name_sql = "SELECT id FROM khoahoc WHERE name = '$name' LIMIT 1";
    $check_name_result = mysqli_query($conn, $check_name_sql);

    if (mysqli_num_rows($check_name_result) > 0) {
        echo "<script>
                alert('Thêm thất bại! Tên khóa học này đã tồn tại trong hệ thống. Vui lòng chọn tên khác.');
                window.history.back();
              </script>";
        exit();
    }
    // --- KẾT THÚC BẪY LỖI ---

    // Câu lệnh SQL thêm cột lich_hoc tương thích hoàn toàn với database
    $sql = "INSERT INTO khoahoc (name, lich_hoc, khaigiang, hankhaigiang) 
            VALUES ('$name', '$lich_hoc', '$khaigiang', '$hankhaigiang')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Thêm khóa học thành công!'); window.location.href = 'khoahoc.php';</script>";
        exit();
    } else {
        echo "<script>alert('Lỗi: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<div class="container-fluid pb-5">
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-2">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Quản lý Khóa học</h1>
    </div>

    <div class="card shadow mb-4" style="border-radius: 12px; border: none;">
        <div class="card-header bg-primary text-white py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-plus-circle mr-2"></i>Thêm khóa học mới vào hệ thống</h6>
        </div>
        
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="">
                
                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-book mr-1 text-muted"></i> Tên khóa học <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" style="border-radius: 6px;" placeholder="Nhập tên khóa học mới..." required>
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-clock mr-1 text-muted"></i> Lịch học <span class="text-danger">*</span></label>
                    <input type="text" name="lich_hoc" class="form-control" style="border-radius: 6px;" placeholder="Ví dụ: Thứ 2-4-6 (18h00 - 20h00)..." required>
                </div>

                <div class="form-group row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-calendar-alt mr-1 text-muted"></i> Ngày khai giảng <span class="text-danger">*</span></label>
                        <input type="date" name="khaigiang" class="form-control" style="border-radius: 6px;" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="font-weight-bold text-danger small text-uppercase"><i class="fas fa-calendar-times mr-1 text-muted"></i> Hạn khai giảng <span class="text-danger">*</span></label>
                        <input type="date" name="hankhaigiang" class="form-control" style="border-radius: 6px;" required>
                    </div>
                </div>

                <hr class="my-4">

                <div class="text-center">
                    <button type="submit" name="btnSave" class="btn btn-primary px-4 py-2 font-weight-bold shadow-sm mr-2" style="border-radius: 6px;">
                        <i class="fas fa-save mr-1"></i> Lưu khóa học
                    </button>
                    <a href="khoahoc.php" class="btn btn-secondary px-4 py-2 font-weight-bold shadow-sm" style="border-radius: 6px;">
                        <i class="fas fa-arrow-left mr-1"></i> Trở về
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>