<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

// Đồng bộ biến kết nối nếu file connect.php đặt tên khác
if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h3 class="text-gray-800">📝 Quản lý Đề thi IELTS</h3>
        <a href="dethi_them.php" class="btn btn-success shadow-sm">
            <i class="fas fa-plus"></i> Thêm đề thi mới
        </a>
    </div>

    <div class="card shadow mb-4 quick-view">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="cursor:pointer;" onclick="toggleQuickView(this)">
            <h6 class="mb-0 font-weight-bold text-primary">⚡ Xem nhanh (Click vào dòng bất kỳ ở bảng dưới để xem)</h6>
            <span class="toggleIcon">▶</span>
        </div>

        <div class="card-body" id="quickViewBody">
            <div class="row">
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold text-gray-600">Tên đề thi:</label>
                    <input id="display_name" class="form-control" placeholder="Chưa chọn..." readonly>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold text-gray-600">Kỹ năng / Phân loại:</label>
                    <input id="display_skill" class="form-control text-info font-weight-bold" placeholder="Chưa chọn..." readonly>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold text-gray-600">Loại đề thi:</label>
                    <input id="display_loaide" class="form-control text-danger font-weight-bold" placeholder="Chưa chọn..." readonly>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold text-gray-600">Thời gian thi:</label>
                    <input id="display_time" class="form-control" placeholder="Chưa chọn..." readonly>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" action="" class="d-flex mb-4">
        <div class="input-group shadow-sm" style="max-width: 600px;">
            <input type="text" name="search" class="form-control" 
                   placeholder="🔍 Nhập từ khóa tìm kiếm..." 
                   value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
            
            <div class="input-group-append">
                <select name="search_type" class="form-control">
                    <option value="both" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'both' ? 'selected' : '' ?>>Tất cả</option>
                    <option value="name" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'name' ? 'selected' : '' ?>>Tên đề thi</option>
                    <option value="id" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'id' ? 'selected' : '' ?>>Mã đề thi</option>
                    <option value="kynang" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'kynang' ? 'selected' : '' ?>>Tên kỹ năng</option>
                </select>
            </div>
            
            <div class="input-group-append">
                <button type="submit" class="btn btn-primary">Lọc kết quả</button>
            </div>
            </div>
            <div class="input-group-append">
                <button type="submit" class="btn btn-primary">Lọc theo kỹ năng</button>
            </div>
        </div>
    </form>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <b><i class="fas fa-list mr-2"></i> Danh sách đề thi ielts</b>
        </div>
        
        <div class="card-body p-0">
            <div class="table-scroll">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="min-width: 80px;" class="text-center">ID</th>
                            <th style="min-width: 250px;">Tên đề thi</th>
                            <th style="min-width: 150px;">Mục đích thi</th> 
                            <th style="min-width: 120px;" class="text-center">Kỹ năng</th>
                            <th style="min-width: 150px;" class="text-center">Phân loại</th> 
                            <th style="min-width: 110px;" class="text-center">Thời lượng</th>
                            <th style="min-width: 130px;" class="text-center">Ngày thi</th> 
                            <th style="min-width: 160px;" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $searchTerm = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                        $searchType = isset($_GET['search_type']) ? $_GET['search_type'] : 'both';

                        $sql_str = "SELECT d.*, dct.ten_chitiet 
                                    FROM dethi d 
                                    LEFT JOIN danhmuc_chitiet dct ON d.danhmuc_chitiet_id = dct.id";

                        if ($searchTerm) {
                            if ($searchType == 'name') {
                                $sql_str .= " WHERE d.tieu_de LIKE '%$searchTerm%'";
                            } elseif ($searchType == 'id') {
                                $sql_str .= " WHERE d.id = '$searchTerm'";
                            } elseif ($searchType == 'both') {
                                $sql_str .= " WHERE d.tieu_de LIKE '%$searchTerm%' OR d.id = '$searchTerm'";
                            }
                        }
                        
                        // 🔥 Đã cấu hình đổi từ DESC thành ASC để hiển thị mã từ bé đến lớn
                        $sql_str .= " ORDER BY d.id ASC";
                        $result = mysqli_query($conn, $sql_str);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)){
                                $sub_cat_name = !empty($row['ten_chitiet']) ? $row['ten_chitiet'] : 'Full Test';
                                $loai_de_thi = !empty($row['loai_de_thi']) ? $row['loai_de_thi'] : 'Luyện tập';

                                $js_tieu_de = addslashes($row['tieu_de']);
                                $js_ky_nang = addslashes($row['ky_nang']);
                                $js_sub_cat = addslashes($sub_cat_name);
                                $js_loai_de = addslashes($loai_de_thi);

                                // Xử lý đếm số học viên đã làm bài nếu là bài kiểm tra
                                $so_luong_nop_bai = 0;
                                if ($loai_de_thi == 'Kiểm tra giữa kỳ' || $loai_de_thi == 'Kiểm tra cuối kỳ' || strpos(strtolower($loai_de_thi), 'kiểm tra') !== false || strpos(strtolower($loai_de_thi), 'kỳ') !== false) {
                                    $dethi_id = $row['id'];
                                    
                                    try {
                                        $sql_count = "SELECT COUNT(id) as total FROM ket_qua WHERE dethi_id = $dethi_id";
                                        $res_count = @mysqli_query($conn, $sql_count);
                                        
                                        if ($res_count) {
                                            $count_row = mysqli_fetch_assoc($res_count);
                                            $so_luong_nop_bai = $count_row['total'];
                                        }
                                    } catch (mysqli_sql_exception $e) {
                                        $so_luong_nop_bai = "?";
                                    }
                                }
                        ?>
                            <tr style="cursor:pointer" onclick="fillForm('<?= $js_tieu_de ?>', '<?= $js_ky_nang ?> - <?= $js_sub_cat ?>', '<?= $js_loai_de ?>', '<?= $row['thoi_gian'] ?> phút')">
                                <td class="align-middle text-center font-weight-bold text-primary">#<?= $row['id'] ?></td>
                                <td class="align-middle font-weight-bold text-dark text-left"><?= htmlspecialchars($row['tieu_de']) ?></td>
                                
                                <td class="align-middle text-left">
                                    <?php if ($loai_de_thi == 'Kiểm tra giữa kỳ' || $loai_de_thi == 'Kiểm tra cuối kỳ' || strpos(strtolower($loai_de_thi), 'kiểm tra') !== false || strpos(strtolower($loai_de_thi), 'kỳ') !== false): ?>
                                        <span class="badge badge-danger text-uppercase px-2 py-1"><i class="fas fa-file-alt mr-1"></i> <?= htmlspecialchars($loai_de_thi) ?></span>
                                        <div class="mt-1 small font-weight-bold text-secondary text-left">
                                            <i class="fas fa-user-check text-success"></i> Đã nộp: <span class="text-dark"><?= $so_luong_nop_bai ?> bài</span>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge badge-success text-uppercase px-2 py-1"><i class="fas fa-laptop-code mr-1"></i> <?= htmlspecialchars($loai_de_thi) ?></span>
                                    <?php endif; ?>
                                </td>

                                <td class="align-middle text-center"><span class="badge badge-info px-2 py-1"><?= htmlspecialchars($row['ky_nang']) ?></span></td>
                                <td class="align-middle text-center"><span class="badge badge-secondary px-2 py-1"><?= htmlspecialchars($sub_cat_name) ?></span></td>
                                <td class="align-middle text-center font-weight-bold"><?= htmlspecialchars($row['thoi_gian']) ?>'</td>
                                
                                <td class="align-middle text-center">
                                    <?php if (!empty($row['ngay_thi']) && $row['ngay_thi'] != '0000-00-00'): ?>
                                        <span class="badge badge-light border text-dark font-weight-bold p-2">
                                            <?= date('d/m/Y', strtotime($row['ngay_thi'])) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted small"><i>Tự do</i></span>
                                    <?php endif; ?>
                                </td>

                                <td class="align-middle text-center" onclick="event.stopPropagation();">
                                    <div class="btn-group shadow-sm" role="group">
                                        <a class="btn btn-warning btn-sm" href="dethi_edit.php?id=<?= $row['id'] ?>" title="Sửa thông tin">
                                            <i class="fas fa-edit text-dark"></i>
                                        </a>

                                        <?php if ($loai_de_thi == 'Kiểm tra giữa kỳ' || $loai_de_thi == 'Kiểm tra cuối kỳ'): ?>
                                            <a class="btn btn-info btn-sm text-white" href="dethi_giaode.php?id=<?= $row['id'] ?>" title="Giao đề cho lớp học">
                                                <i class="fas fa-share-square"></i>
                                            </a>
                                        <?php endif; ?>

                                        <a class="btn btn-danger btn-sm" href="dethi_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('CẢNH BÁO: Xóa đề thi này sẽ xóa toàn bộ bài đọc và câu hỏi bên trong. Bạn chắc chắn muốn xóa?');" title="Xóa đề">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center text-muted py-5'>Không tìm thấy đề thi nào khớp với từ khóa tìm kiếm.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function fillForm(name, skill, loaide, time) {
    document.getElementById('display_name').value = name;
    document.getElementById('display_skill').value = skill;
    document.getElementById('display_loaide').value = loaide;
    document.getElementById('display_time').value = time;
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