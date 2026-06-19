<?php 
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten       = mysqli_real_escape_string($conn, trim($_POST['ten']));
    $dia_chi   = mysqli_real_escape_string($conn, trim($_POST['dia_chi']));
    $hotline   = mysqli_real_escape_string($conn, trim($_POST['hotline']));
    $email     = mysqli_real_escape_string($conn, trim($_POST['email']));
    $trang_thai= isset($_POST['trang_thai']) ? 1 : 0;

    if (!empty($ten) && !empty($dia_chi)) {
        $sql = "INSERT INTO chinhanh (ten, dia_chi, hotline, email, trang_thai) VALUES ('$ten', '$dia_chi', '$hotline', '$email', $trang_thai)";
        if(mysqli_query($conn, $sql)) {
            echo "<script>alert('Thêm chi nhánh thành công!'); window.location.href='chinhanh.php';</script>"; exit();
        } else {
            echo "<script>alert('Lỗi: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Vui lòng nhập đủ Tên và Địa chỉ!');</script>";
    }
}
?>

<div class="container-fluid">
    <div class="card shadow mb-4 w-50 mx-auto mt-5">
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-plus mr-2"></i> Thêm Chi Nhánh Mới</h6>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="">
                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark">Tên chi nhánh <span class="text-danger">*</span></label>
                    <input type="text" name="ten" class="form-control" placeholder="VD: Cơ sở Hải Phòng" required>
                </div>
                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark">Địa chỉ <span class="text-danger">*</span></label>
                    <textarea name="dia_chi" class="form-control" rows="2" placeholder="VD: 129 Trần Nguyên Hãn..." required></textarea>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6 form-group">
                        <label class="font-weight-bold text-dark">Hotline</label>
                        <input type="text" name="hotline" class="form-control" placeholder="VD: 0225 629 1888">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="font-weight-bold text-dark">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="VD: hp@ielts-fighter.com">
                    </div>
                </div>
                <div class="form-group mb-4">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="trang_thai" name="trang_thai" checked>
                        <label class="custom-control-label font-weight-bold text-dark" for="trang_thai">Đang hoạt động</label>
                    </div>
                </div>
                <hr>
                <div class="text-right mt-3">
                    <a href="chinhanh.php" class="btn btn-secondary px-4 mr-2"><i class="fas fa-arrow-left"></i> Trở về</a>
                    <button type="submit" class="btn btn-success px-4 font-weight-bold"><i class="fas fa-save"></i> Lưu dữ liệu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>