<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    if (!empty($name)) {
        if (mysqli_query($conn, "UPDATE loaihocvien SET name = '$name' WHERE id = $id")) {
            echo "<script>alert('Cập nhật thành công!'); window.location.href='loaihocvien.php';</script>";
        }
    }
}

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM loaihocvien WHERE id = $id"));
if (!$row) die("<div class='alert alert-danger m-5'>Không tìm thấy dữ liệu!</div>");
?>
<div class="container-fluid">
    <div class="card shadow mb-4 w-50 mx-auto mt-5">
        <div class="card-header py-3 bg-warning text-dark">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-edit mr-2"></i> Chỉnh Sửa Loại Học Viên</h6>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="">
                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark">Mã loại:</label>
                    <input type="text" class="form-control bg-light text-center w-25 font-weight-bold" value="#<?= $row['id'] ?>" readonly>
                </div>
                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark">Tên loại học viên:</label>
                    <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
                </div>
                <hr>
                <div class="text-right mt-3">
                    <a href="loaihocvien.php" class="btn btn-secondary px-4 mr-2"><i class="fas fa-arrow-left"></i> Trở về</a>
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold"><i class="fas fa-save"></i> Cập nhật thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>