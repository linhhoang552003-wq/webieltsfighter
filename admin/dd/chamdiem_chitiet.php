<?php
// Nhúng tầng xử lý dữ liệu và cấu hình database đã đổi tiền tố mới
require('chamdiem_xu_ly_logic.php');
?>

<div class="container-fluid mt-3">
    <a href="chamdiem.php" class="btn btn-secondary btn-sm mb-3 shadow-sm">
        <i class="fas fa-arrow-left"></i> Quay lại danh sách
    </a>

    <div class="row">
        <div class="col-lg-3 mb-4">
            <?php require('chamdiem_giao_dien_trai.php'); ?>
        </div>

        <div class="col-lg-9 mb-4">
            <?php require('chamdiem_giao_dien_phai.php'); ?>
        </div>
    </div>
</div>

<?php require('chamdiem_ai_block.php'); ?>

<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
?>