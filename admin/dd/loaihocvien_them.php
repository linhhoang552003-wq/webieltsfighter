<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    if (!empty($name)) {
        if (mysqli_query($conn, "INSERT INTO loaihocvien (name) VALUES ('$name')")) {
            echo "<script>alert('Thêm thành công!'); window.location.href='loaihocvien.php';</script>";
        } else {
            echo "<script>alert('Lỗi: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>
<div class="container-fluid">
    <div class="card shadow mb-4 w-50 mx-auto mt-5">
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-plus mr-2"></i> Thêm Loại Học Viên Mới</h6>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="">
                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark">Tên loại học viên:</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <hr>
                <div class="text-right mt-3">
                    <a href="loaihocvien.php" class="btn btn-secondary px-4 mr-2"><i class="fas fa-arrow-left"></i> Trở về</a>
                    <button type="submit" class="btn btn-success px-4 font-weight-bold"><i class="fas fa-save"></i> Lưu dữ liệu</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>