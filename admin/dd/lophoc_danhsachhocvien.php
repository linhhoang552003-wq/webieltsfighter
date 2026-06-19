<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

// Lấy mã lớp từ URL
$lophoc_id = isset($_GET['lophoc_id']) ? intval($_GET['lophoc_id']) : 0;

// Lấy thông tin cơ bản của lớp
$sql_lop = "SELECT lh.name AS ten_lop, gv.name AS ten_gv 
            FROM lophoc lh 
            LEFT JOIN users gv ON lh.giangvien_id = gv.id 
            WHERE lh.id = $lophoc_id";
$res_lop = mysqli_query($conn, $sql_lop);
$info_lop = mysqli_fetch_assoc($res_lop);

if (!$info_lop) {
    echo "<div class='container mt-5 alert alert-danger text-center'>Lớp học không tồn tại! <a href='lophoc.php'>Quay lại danh sách lớp</a></div>";
    require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
    exit();
}
?>

<div>
    <div class="d-flex align-items-center mb-3">
        <a href="lophoc.php" class="btn btn-secondary mr-3"><i class="fas fa-arrow-left"></i> Quay lại</a>
        <h3>Học viên lớp: <span class="text-primary"><?= htmlspecialchars($info_lop['ten_lop']) ?></span></h3>
    </div>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-light">
            <h6 class="m-0 font-weight-bold text-dark">
                <i class="fas fa-graduation-cap mr-2"></i>Giảng viên phụ trách: 
                <span class="text-danger"><?= $info_lop['ten_gv'] ? htmlspecialchars($info_lop['ten_gv']) : 'Chưa phân công' ?></span>
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr class="bg-primary text-white">
                            <th width="10%" class="text-center">Mã HV</th>
                            <th>Tên học viên</th>
                            <th>Số điện thoại</th>
                            <th>Ngày sinh</th>
                            <th>Địa chỉ</th>
                            <th width="15%" class="text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Câu SQL sạch, chỉ lấy sdt, ngaysinh, diachi theo đúng ảnh DB học viên bà gửi
                        $sql_hv = "SELECT hv.id, hv.name, hv.sdt, hv.ngaysinh, hv.diachi
                                   FROM lophoc_hocvien lhv
                                   JOIN hocvien hv ON lhv.hocvien_id = hv.id
                                   WHERE lhv.lophoc_id = $lophoc_id
                                   ORDER BY hv.id ASC";

                        $result_hv = mysqli_query($conn, $sql_hv);

                        if (!$result_hv) {
                            echo "<tr><td colspan='6' class='alert alert-danger'>Lỗi truy vấn dữ liệu: " . mysqli_error($conn) . "</td></tr>";
                        } elseif (mysqli_num_rows($result_hv) > 0) {
                            while ($row_hv = mysqli_fetch_assoc($result_hv)) {
                        ?>
                            <tr>
                                <td class="text-center"><strong><?= $row_hv['id'] ?></strong></td>
                                <td><?= htmlspecialchars($row_hv['name']) ?></td>
                                <td><?= htmlspecialchars($row_hv['sdt'] ? $row_hv['sdt'] : 'Chưa cập nhật') ?></td>
                                <td>
                                    <?= ($row_hv['ngaysinh'] && $row_hv['ngaysinh'] != '0000-00-00 00:00:00') ? date('d/m/Y', strtotime($row_hv['ngaysinh'])) : 'Chưa cập nhật' ?>
                                </td>
                                <td><?= htmlspecialchars($row_hv['diachi'] ? $row_hv['diachi'] : 'Chưa cập nhật') ?></td>
                                <td class="text-center">
                                    <span class="badge badge-success"><i class="fas fa-check mr-1"></i> Đang học</span>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center p-4 text-muted'>Lớp học này hiện tại chưa có học viên nào đăng ký học.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
?>