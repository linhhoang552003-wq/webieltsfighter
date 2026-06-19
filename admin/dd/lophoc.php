<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');
?>
    <div class="container-fluid">
        <h3 class="mb-4 text-gray-800">🏫 Quản lý Lớp học</h3>
        
        <div class="card shadow mb-4 quick-view">
            <div class="card-header d-flex justify-content-between align-items-center"
                 style="cursor:pointer;" onclick="toggleQuickView(this)">
                <h6 class="mb-0 font-weight-bold text-primary">⚡ Xem nhanh (Click vào dòng bất kỳ ở bảng dưới để xem)</h6>
                <span class="toggleIcon">▶</span>
            </div>

            <div class="card-body" id="quickViewBody">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Mã lớp học:</label>
                        <input id="id" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Tên lớp học:</label>
                        <input id="name" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Khóa học trực thuộc:</label>
                        <input id="khoahoc" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>

                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Giảng viên phụ trách:</label>
                        <input id="giangvien" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Số lượng học viên:</label>
                        <input id="soluong" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Trạng thái lớp:</label>
                        <input id="status" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>
                </div>
            </div>
        </div>

        <form method="GET" action="" class="d-flex mb-4">
            <div class="input-group shadow-sm" style="max-width: 500px;">
                <input type="text" name="search" class="form-control" 
                       placeholder="🔍 Tìm kiếm lớp học..." 
                       value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                
                <div class="input-group-append">
                    <select name="search_type" class="form-control">
                        <option value="both" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'both' ? 'selected' : '' ?>>Tất cả</option>
                        <option value="name" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'name' ? 'selected' : '' ?>>Tên lớp học</option>
                        <option value="id" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'id' ? 'selected' : '' ?>>Mã lớp học</option>
                    </select>
                </div>
                
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary">Tìm</button>
                </div>
            </div>
            
            <a href="lophoc_them.php" class="btn btn-success ml-auto shadow-sm">
                <i class="fas fa-plus"></i> Thêm lớp học mới
            </a>
        </form>

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <b><i class="fas fa-list mr-2"></i> Danh sách lớp học</b>
            </div>
            
            <div class="card-body p-0">
                <div class="table-scroll">
                    <table class="table table-bordered table-hover mb-0" id="dataTable">
                        <thead>
                            <tr>
                                <th style="min-width: 80px;" class="text-center">Mã lớp</th>
                                <th style="min-width: 220px;">Tên lớp học</th>
                                <th style="min-width: 220px;">Khóa học</th>
                                <th style="min-width: 180px;">Giảng viên</th>
                                <th style="min-width: 150px;" class="text-center">Số lượng học viên</th>
                                <th style="min-width: 140px;" class="text-center">Trạng thái</th>
                                <th style="min-width: 150px;" class="text-center">Tùy chỉnh</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $searchTerm = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                            $searchType = isset($_GET['search_type']) ? $_GET['search_type'] : 'both';

                            $sql_str = "SELECT 
                                            lh.id, 
                                            lh.name, 
                                            lh.status, 
                                            lh.gioihan,
                                            kh.name AS ten_khoahoc,
                                            u.name AS ten_giangvien,
                                            (SELECT COUNT(*) FROM lophoc_hocvien WHERE lophoc_id = lh.id) AS tong_hs
                                        FROM lophoc lh
                                        LEFT JOIN khoahoc kh ON lh.khoahoc_id = kh.id
                                        LEFT JOIN users u ON lh.giangvien_id = u.id";

                            if ($searchTerm) {
                                if ($searchType == 'name') {
                                    $sql_str .= " WHERE lh.name LIKE '%$searchTerm%'";
                                } elseif ($searchType == 'id') {
                                    $sql_str .= " WHERE lh.id LIKE '%$searchTerm%'";
                                } else {
                                    $sql_str .= " WHERE (lh.name LIKE '%$searchTerm%' OR lh.id LIKE '%$searchTerm%')";
                                }
                            }

                            // 🔥 Sắp xếp mã lớp từ bé đến lớn theo yêu cầu
                            $sql_str .= " ORDER BY lh.id ASC";

                            $result = mysqli_query($conn, $sql_str);

                            if (!$result) {
                                echo "<tr><td colspan='7' class='alert alert-danger'>Lỗi SQL: " . mysqli_error($conn) . "</td></tr>";
                            } elseif (mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)){
                                    $safe_name = addslashes($row['name']);
                                    $safe_khoahoc = addslashes($row['ten_khoahoc'] ?? 'Chưa có khóa học');
                                    $safe_giangvien = addslashes($row['ten_giangvien'] ?? 'Chưa phân công');
                                    
                                    $limit_hs = isset($row['gioihan']) ? $row['gioihan'] : '0';
                                    $soluong_text = $row['tong_hs'] . ' / ' . $limit_hs;
                                    
                                    $is_active = ($row['status'] == 'Active' || $row['status'] == '1');
                                    $status_text = $is_active ? 'Đang hoạt động' : 'Tạm dừng';
                            ?>
                                <tr style="cursor: pointer;" onclick="fillForm(
                                    '#<?= $row['id'] ?>',
                                    '<?= $safe_name ?>',
                                    '<?= $safe_khoahoc ?>',
                                    '<?= $safe_giangvien ?>',
                                    '<?= $soluong_text ?>',
                                    '<?= $status_text ?>'
                                )">
                                    <td class="align-middle text-center font-weight-bold text-primary">#<?= $row['id'] ?></td>
                                    <td class="align-middle font-weight-bold text-dark"><?= htmlspecialchars($row['name']) ?></td>
                                    <td class="align-middle text-muted small"><?= $row['ten_khoahoc'] ? htmlspecialchars($row['ten_khoahoc']) : '<i class="text-muted">Chưa có khóa học</i>' ?></td>
                                    <td class="align-middle"><?= $row['ten_giangvien'] ? htmlspecialchars($row['ten_giangvien']) : '<span class="text-danger font-weight-bold">Chưa phân công</span>' ?></td>
                                    
                                    <td class="align-middle text-center">
                                        <a href="lophoc_danhsachhocvien.php?lophoc_id=<?= $row['id'] ?>" class="badge badge-info p-2 shadow-sm" title="Xem danh sách chi tiết học viên" onclick="event.stopPropagation();">
                                            <i class="fas fa-users mr-1"></i> <?= $soluong_text ?>
                                        </a>
                                    </td>
                                    
                                    <td class="align-middle text-center">
                                        <span class="badge <?= $is_active ? 'badge-success' : 'badge-danger' ?> p-2">
                                            <?= $status_text ?>
                                        </span>
                                    </td>
                                    <td class="align-middle text-center" onclick="event.stopPropagation();">
                                        <a class="btn btn-warning btn-sm shadow-sm mb-1" href="lophoc_edit.php?id=<?= $row['id'] ?>"><i class="fas fa-edit"></i> Sửa</a>
                                        <a class="btn btn-danger btn-sm shadow-sm mb-1" href="lophoc_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa lớp học này không? Mọi dữ liệu liên kết sẽ bị ảnh hưởng!');"><i class="fas fa-trash"></i> Xóa</a>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center text-muted py-4'>Không tìm thấy dữ liệu lớp học nào.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<script>
function fillForm(id, name, khoahoc, giangvien, soluong, status) {
    document.getElementById('id').value = id;
    document.getElementById('name').value = name;
    document.getElementById('khoahoc').value = khoahoc;
    document.getElementById('giangvien').value = giangvien;
    document.getElementById('soluong').value = soluong;
    document.getElementById('status').value = status;
}

function toggleQuickView(el) {
    const box = el.closest('.quick-view');
    const icon = box.querySelector('.toggleIcon');

    box.classList.toggle('active');

    if (box.classList.contains('active')) {
        icon.innerHTML = "🔽";
    } else {
        icon.innerHTML = "▶";
    }
}
</script>

<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
?>