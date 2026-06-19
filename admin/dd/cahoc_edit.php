<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Xử lý khi Admin nhấn Cập nhật
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $status = mysqli_real_escape_string($conn, trim($_POST['status']));
    
    if (!empty($name)) {
        // Cập nhật cả trường name và status vào bảng cahoc
        $sql_up = "UPDATE cahoc SET name = '$name', status = '$status' WHERE id = $id";
        if (mysqli_query($conn, $sql_up)) {
            echo "<script>alert('Cập nhật thông tin ca học thành công!'); window.location.href='cahoc.php';</script>";
        } else {
            echo "<script>alert('Lỗi: " . mysqli_error($conn) . "');</script>";
        }
    }
}

// Lấy dữ liệu cũ hiển thị lên form từ bảng cahoc
$sql_get = "SELECT * FROM cahoc WHERE id = $id";
$res_get = mysqli_query($conn, $sql_get);
$cahoc = mysqli_fetch_assoc($res_get);

if (!$cahoc) {
    die("<div class='alert alert-danger m-5 text-center'>Không tìm thấy dữ liệu ca học này!</div>");
}
?>

<div class="container-fluid pb-5">
    <div class="card shadow mb-4 col-md-8 col-lg-6 mx-auto mt-5 p-0" style="border-radius: 12px; border: none;">
        <div class="card-header py-3 bg-warning text-dark" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-edit mr-2"></i> Chỉnh Sửa Ca Học</h6>
        </div>
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="cahoc_edit.php?id=<?= $id ?>">
                
                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-hashtag mr-1 text-muted"></i> Mã ca học:</label>
                    <input type="text" class="form-control bg-light text-center font-weight-bold text-primary w-25" value="#<?= $cahoc['id'] ?>" readonly style="border-radius: 6px;">
                </div>
                
                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-clock mr-1 text-muted"></i> Tên ca học:</label>
                    <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($cahoc['name']) ?>" required style="border-radius: 6px;">
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-toggle-on mr-1 text-muted"></i> Trạng thái:</label>
                    <select class="form-control" name="status" style="border-radius: 6px;" required>
                        <option value="1" <?= $cahoc['status'] == 1 ? 'selected' : '' ?>>Hoạt động</option>
                        <option value="0" <?= $cahoc['status'] == 0 ? 'selected' : '' ?>>Khóa</option>
                    </select>
                </div>
                
                <hr class="my-4">
                
                <div class="text-right mt-3">
                    <a href="cahoc.php" class="btn btn-secondary px-4 py-2 font-weight-bold mr-2" style="border-radius: 6px;">
                        <i class="fas fa-arrow-left mr-1"></i> Trở về
                    </a>
                    <button type="submit" class="btn btn-warning px-4 py-2 font-weight-bold text-dark shadow-sm" style="border-radius: 6px;">
                        <i class="fas fa-save mr-1"></i> Cập nhật thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
?>