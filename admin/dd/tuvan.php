<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

// Xử lý cập nhật trạng thái
if (isset($_GET['cap_nhat']) && isset($_GET['id'])) {
    $id         = (int)$_GET['id'];
    $trang_thai = (int)$_GET['cap_nhat'];
    mysqli_query($conn, "UPDATE tuvan SET trang_thai = $trang_thai WHERE id = $id");
    echo "<script>window.location.href='tuvan.php';</script>"; exit();
}

// Xử lý xóa
if (isset($_GET['xoa']) && is_numeric($_GET['xoa'])) {
    $id = (int)$_GET['xoa'];
    mysqli_query($conn, "DELETE FROM tuvan WHERE id = $id");
    echo "<script>window.location.href='tuvan.php';</script>"; exit();
}

// Tìm kiếm
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$where  = $search ? "WHERE fullname LIKE '%$search%' OR phone LIKE '%$search%'" : '';

$result = mysqli_query($conn, "SELECT * FROM tuvan $where ORDER BY created_at DESC");
$total  = mysqli_num_rows($result);

$r_chua = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM tuvan WHERE trang_thai = 0");
$chua   = mysqli_fetch_assoc($r_chua)['cnt'];
?>

<div class="container-fluid pb-5">

    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-2">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            <i class="fas fa-headset mr-2 text-primary"></i>Yêu cầu Tư vấn
        </h1>
        <div class="mt-2 mt-sm-0">
            <span class="badge bg-secondary text-white mr-1 px-3 py-2 shadow-sm" style="border-radius: 6px;">Tổng yêu cầu: <?= $total ?></span>
            <span class="badge bg-warning text-dark px-3 py-2 shadow-sm" style="border-radius: 6px; font-weight: bold;">Chưa tư vấn: <?= $chua ?></span>
        </div>
    </div>

    <div class="card shadow mb-3 col-12 p-0 border-0" style="border-radius: 8px;">
        <div class="card-body p-3">
            <form method="GET" action="" class="d-flex gap-2 m-0" style="max-width: 450px;">
                <input type="text" name="search" class="form-control" style="border-radius: 6px;"
                       placeholder="Tìm theo tên hoặc số điện thoại..."
                       value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary px-3 ml-1" style="border-radius: 6px; white-space: nowrap;">
                    <i class="fas fa-search mr-1"></i> Tìm
                </button>
                <?php if ($search): ?>
                    <a href="tuvan.php" class="btn btn-outline-secondary px-3 ml-1" style="border-radius: 6px; white-space: nowrap;">✕ Xóa bộ lọc</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow border-0" style="border-radius: 12px; overflow: hidden;">
        <div class="card-header bg-primary text-white py-3">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-table mr-2"></i>Danh sách khách hàng đăng ký tư vấn</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0 align-middle text-dark">
                    <thead class="bg-light text-center text-uppercase font-weight-bold small text-secondary">
                        <tr>
                            <th style="width: 50px;">STT</th>
                            <th>Họ tên</th>
                            <th>Số điện thoại</th>
                            <th>Mục tiêu học</th>
                            <th>Khóa học quan tâm</th>
                            <th>Ghi chú của khách</th>
                            <th>Trạng thái</th>
                            <th>Ngày gửi</th>
                            <th style="width: 110px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $stt = 1;
                    while ($row = mysqli_fetch_assoc($result)):
                        $da_goi = ($row['trang_thai'] == 1);
                    ?>
                        <tr>
                            <td class="text-center font-weight-bold text-muted"><?= $stt++ ?></td>
                            <td class="font-weight-bold text-primary"><?= htmlspecialchars($row['fullname']) ?></td>
                            <td>
                                <a href="tel:<?= htmlspecialchars($row['phone']) ?>" class="text-decoration-none text-dark font-weight-bold">
                                    <i class="fas fa-phone-alt text-success mr-1"></i><?= htmlspecialchars($row['phone']) ?>
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info text-white px-2 py-1" style="border-radius: 4px;">
                                    <?= htmlspecialchars($row['target']) ?>
                                </span>
                            </td>

                            <td class="text-center">
                                <?php if (!empty($row['khoa_hoc_sap_mo'])): ?>
                                    <span class="badge text-white px-2 py-1" style="background: #8e44ad; border-radius: 4px; font-size: 0.8rem;">
                                        <i class="fas fa-graduation-cap mr-1"></i><?= htmlspecialchars($row['khoa_hoc_sap_mo']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small fst-italic">—</span>
                                <?php endif; ?>
                            </td>

                            <td class="text-muted small">
                                <?= !empty($row['message']) ? htmlspecialchars($row['message']) : '<span class="text-muted fst-italic">—</span>' ?>
                            </td>

                            <td class="text-center">
                                <?php if ($da_goi): ?>
                                    <span class="badge bg-success text-white px-2 py-1" style="border-radius: 4px;"><i class="fas fa-check-circle mr-1"></i> Đã gọi tư vấn</span>
                                <?php else: ?>
                                    <span class="badge bg-danger text-white px-2 py-1" style="border-radius: 4px;"><i class="fas fa-phone-slash mr-1"></i> Chưa liên hệ</span>
                                <?php endif; ?>
                            </td>

                            <td class="text-center small text-muted">
                                <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
                            </td>

                            <td class="text-center">
                                <?php if (!$da_goi): ?>
                                    <a href="tuvan.php?cap_nhat=1&id=<?= $row['id'] ?>"
                                       class="btn btn-success btn-sm mr-1 shadow-sm" style="border-radius: 4px;"
                                       title="Đánh dấu đã liên hệ thành công"
                                       onclick="return confirm('Xác nhận đổi trạng thái sang ĐÃ GỌI TƯ VẤN cho khách hàng này?')">
                                        <i class="fas fa-phone-alt"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="tuvan.php?cap_nhat=0&id=<?= $row['id'] ?>"
                                       class="btn btn-warning text-dark btn-sm mr-1 shadow-sm" style="border-radius: 4px;"
                                       title="Khôi phục về chưa gọi"
                                       onclick="return confirm('Bạn muốn đặt lại trạng thái về CHƯA GỌI LIÊN HỆ?')">
                                        <i class="fas fa-undo"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="tuvan.php?xoa=<?= $row['id'] ?>"
                                   class="btn btn-danger btn-sm shadow-sm" style="border-radius: 4px;"
                                   title="Xóa yêu cầu tư vấn"
                                   onclick="return confirm('Cảnh báo! Bạn chắc chắn muốn xóa vĩnh viễn yêu cầu này?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                    <?php if ($total == 0): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5" style="background-color: #f8f9fc;">
                                <i class="fas fa-inbox fa-3x mb-3 text-gray-400 d-block"></i>
                                <span class="font-weight-bold text-gray-600"><?= $search ? 'Không tìm thấy kết quả phù hợp với từ khóa.' : 'Hiện chưa có bất kỳ yêu cầu tư vấn nào được gửi lên hệ thống.' ?></span>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>