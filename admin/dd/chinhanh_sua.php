<?php 
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten       = mysqli_real_escape_string($conn, trim($_POST['ten']));
    $dia_chi   = mysqli_real_escape_string($conn, trim($_POST['dia_chi']));
    $hotline   = mysqli_real_escape_string($conn, trim($_POST['hotline']));
    $email     = mysqli_real_escape_string($conn, trim($_POST['email']));
    $trang_thai= isset($_POST['trang_thai']) ? 1 : 0;

    if (!empty($ten) && !empty($dia_chi)) {
        $sql = "UPDATE chinhanh SET ten='$ten', dia_chi='$dia_chi', hotline='$hotline', email='$email', trang_thai=$trang_thai WHERE id=$id";
        if(mysqli_query($conn, $sql)) {
            echo "<script>alert('Cập nhật chi nhánh thành công!'); window.location.href='chinhanh.php';</script>"; exit();
        } else {
            echo "<script>alert('Lỗi: " . mysqli_error($conn) . "');</script>";
        }
    }
}

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM chinhanh WHERE id = $id"));
if (!$row) die("<div class='alert alert-danger m-5'>Không tìm thấy dữ liệu!</div>");
?>

<div class="container-fluid">
    <div class="card shadow mb-4 w-50 mx-auto mt-5">
        <div class="card-header py-3 bg-warning text-dark">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-edit mr-2"></i> Chỉnh Sửa Chi Nhánh</h6>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="">
                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark">Mã chi nhánh:</label>
                    <input type="text" class="form-control bg-light text-center w-25 font-weight-bold" value="#<?= $row['id'] ?>" readonly>
                </div>
                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark">Tên chi nhánh <span class="text-danger">*</span></label>
                    <input type="text" name="ten" class="form-control" value="<?= htmlspecialchars($row['ten']) ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark">Địa chỉ <span class="text-danger">*</span></label>
                    <textarea name="dia_chi" class="form-control" rows="2" required><?= htmlspecialchars($row['dia_chi']) ?></textarea>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6 form-group">
                        <label class="font-weight-bold text-dark">Hotline</label>
                        <input type="text" name="hotline" class="form-control" value="<?= htmlspecialchars($row['hotline']) ?>">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="font-weight-bold text-dark">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email']) ?>">
                    </div>
                </div>
                <div class="form-group mb-4">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="trang_thai" name="trang_thai" <?= $row['trang_thai'] ? 'checked' : '' ?>>
                        <label class="custom-control-label font-weight-bold text-dark" for="trang_thai">Đang hoạt động</label>
                    </div>
                </div>
                <hr>
                <div class="text-right mt-3">
                    <a href="chinhanh.php" class="btn btn-secondary px-4 mr-2"><i class="fas fa-arrow-left"></i> Trở về</a>
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold"><i class="fas fa-save"></i> Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>