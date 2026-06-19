<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

// Đồng bộ biến kết nối database nếu cần
if (!isset($conn) && isset($connect)) { $conn = $connect; }

// Lấy ID từ URL
$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

// Lấy dữ liệu cũ để hiển thị lên form (Đã bao gồm cột lich_hoc nhờ dấu *)
$sql_get = "SELECT * FROM khoahoc WHERE id = '$id'";
$result = mysqli_query($conn, $sql_get);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<script>alert('Không tìm thấy khóa học!'); window.location.href='khoahoc.php';</script>";
    exit;
}

// Xử lý khi bấm nút "Cập nhật"
if (isset($_POST['btnUpdate'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $lich_hoc = mysqli_real_escape_string($conn, trim($_POST['lich_hoc'])); // Nhận dữ liệu lịch học mới
    $khaigiang = mysqli_real_escape_string($conn, $_POST['khaigiang']);
    $hankhaigiang = mysqli_real_escape_string($conn, $_POST['hankhaigiang']);

    // --- BẮT ĐẦU BẪY LỖI TRÙNG TÊN & TRỐNG LỊCH HỌC ---
    if (empty($lich_hoc)) {
        echo "<script>
                alert('Cập nhật thất bại! Vui lòng không để trống lịch học.');
                window.history.back();
              </script>";
        exit();
    }

    if (strtotime($hankhaigiang) < strtotime($khaigiang)) {
        echo "<script>
                alert('Cập nhật thất bại! Hạn khai giảng không được chọn trước ngày khai giảng.');
                window.history.back();
              </script>";
        exit();
    }

    $check_name_sql = "SELECT id FROM khoahoc WHERE name = '$name' AND id != '$id' LIMIT 1";
    $check_name_result = mysqli_query($conn, $check_name_sql);

    if (mysqli_num_rows($check_name_result) > 0) {
        echo "<script>
                alert('Cập nhật thất bại! Tên khóa học này đã tồn tại ở một khóa khác. Vui lòng chọn tên khác.');
                window.history.back();
              </script>";
        exit();
    }
    // --- KẾT THÚC BẪY LỖI ---

    // Câu lệnh SQL update khớp chính xác với việc bổ sung cột lich_hoc
    $sql_update = "UPDATE khoahoc SET 
                   name='$name', 
                   lich_hoc='$lich_hoc', 
                   khaigiang='$khaigiang',
                   hankhaigiang='$hankhaigiang'
                   WHERE id='$id'";
    
    if (mysqli_query($conn, $sql_update)) {
        echo "<script>
                alert('Cập nhật thành công!');
                window.location.href = 'khoahoc.php';
              </script>";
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
            <h6 class="m-0 font-weight-bold"><i class="fas fa-edit mr-2"></i>Sửa thông tin khóa học</h6>
        </div>
        
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="">
                
                <div class="form-group row">
                    <div class="col-md-2 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-hashtag mr-1 text-muted"></i> Mã KH</label>
                        <input type="text" class="form-control bg-light font-weight-bold text-center text-primary" value="#<?= htmlspecialchars($row['id']) ?>" style="border-radius: 6px;" readonly>
                    </div>
                    <div class="col-md-10">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-book mr-1 text-muted"></i> Tên khóa học <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($row['name']) ?>" style="border-radius: 6px;" required>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-clock mr-1 text-muted"></i> Lịch học <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="lich_hoc" value="<?= htmlspecialchars($row['lich_hoc']) ?>" style="border-radius: 6px;" placeholder="Ví dụ: Thứ 3-5-7 (19h30 - 21h00)..." required>
                </div>

                <div class="form-group row">
                    <div class="col-md-6 mb-4">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-calendar-alt mr-1 text-muted"></i> Ngày khai giảng <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="khaigiang" value="<?= htmlspecialchars($row['khaigiang']) ?>" style="border-radius: 6px;" required>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <label class="font-weight-bold text-danger small text-uppercase"><i class="fas fa-calendar-times mr-1 text-muted"></i> Hạn khai giảng <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="hankhaigiang" value="<?= htmlspecialchars($row['hankhaigiang']) ?>" style="border-radius: 6px;" required>
                    </div>
                </div>

                <hr class="my-4">

                <div class="text-center">
                    <button type="submit" name="btnUpdate" class="btn btn-primary px-4 py-2 font-weight-bold shadow-sm mr-2" style="border-radius: 6px;">
                        <i class="fas fa-save mr-1"></i> Lưu thay đổi
                    </button>
                    <a href="khoahoc.php" class="btn btn-secondary px-4 py-2 font-weight-bold shadow-sm" style="border-radius: 6px;">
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