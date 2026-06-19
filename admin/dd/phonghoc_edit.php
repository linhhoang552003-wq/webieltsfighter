<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Xử lý khi Admin nhấn Cập nhật
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten_phong = mysqli_real_escape_string($conn, trim($_POST['ten_phong']));
    
    if (!empty($ten_phong)) {
        $sql_up = "UPDATE phonghoc SET ten_phong = '$ten_phong' WHERE id = $id";
        if (mysqli_query($conn, $sql_up)) {
            echo "<script>alert('Cập nhật thông tin phòng học thành công!'); window.location.href='phonghoc.php';</script>";
        } else {
            echo "<script>alert('Lỗi: " . mysqli_error($conn) . "');</script>";
        }
    }
}

// Lấy dữ liệu cũ hiển thị lên form
$sql_get = "SELECT * FROM phonghoc WHERE id = $id";
$res_get = mysqli_query($conn, $sql_get);
$phong = mysqli_fetch_assoc($res_get);

if (!$phong) {
    die("<div class='alert alert-danger m-5 text-center'>Không tìm thấy dữ liệu phòng học này!</div>");
}
?>

<div class="container-fluid">
    <div class="card shadow mb-4 w-50 mx-auto mt-5">
        <div class="card-header py-3 bg-warning text-dark">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-edit mr-2"></i> Chỉnh Sửa Phòng Học</h6>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="phonghoc_edit.php?id=<?= $id ?>">
                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark">Mã phòng:</label>
                    <input type="text" class="form-control bg-light text-center w-25 font-weight-bold" value="#<?= $phong['id'] ?>" readonly>
                </div>
                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark">Tên phòng học:</label>
                    <input type="text" class="form-control" name="ten_phong" value="<?= htmlspecialchars($phong['ten_phong']) ?>" required>
                </div>
                <hr>
                <div class="text-right mt-3">
                    <a href="phonghoc.php" class="btn btn-secondary px-4 mr-2"><i class="fas fa-arrow-left"></i> Trở về</a>
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold"><i class="fas fa-save"></i> Cập nhật thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
?>