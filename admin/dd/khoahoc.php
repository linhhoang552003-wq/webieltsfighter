<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

// Đồng bộ biến kết nối database
if (!isset($conn) && isset($connect)) { $conn = $connect; }
?>

<div class="container-fluid">
    <h3 class="mb-4 text-gray-800">📚 Quản lý Khóa học</h3>

    <div class="card shadow mb-4 quick-view">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="cursor:pointer;" onclick="toggleQuickView(this)">
            <h6 class="mb-0 font-weight-bold text-primary">⚡ Xem nhanh (Click vào dòng bất kỳ ở bảng dưới để xem)</h6>
            <span class="toggleIcon">▶</span>
        </div>

        <div class="card-body" id="quickViewBody">
            <div class="row">
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold text-gray-600">Mã KH:</label>
                    <input id="id" class="form-control" placeholder="Chưa chọn..." readonly>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold text-gray-600">Tên khóa học:</label>
                    <input id="name" class="form-control" placeholder="Chưa chọn..." readonly>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold text-gray-600">Lịch học:</label>
                    <input id="lich_hoc" class="form-control text-primary font-weight-bold" placeholder="Chưa chọn..." readonly>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold text-gray-600">Ngày khai giảng:</label>
                    <input id="khaigiang" class="form-control" placeholder="Chưa chọn..." readonly>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold text-gray-600">Hạn khai giảng:</label>
                    <input id="hankhaigiang" class="form-control font-weight-bold text-danger" placeholder="Chưa chọn..." readonly>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" action="khoahoc.php" class="d-flex mb-4">
        <div class="input-group shadow-sm" style="max-width: 500px;">
            <input type="text" name="search" class="form-control" 
                   placeholder="🔍 Tìm kiếm khóa học..." 
                   value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
            
            <div class="input-group-append">
                <select name="search_type" class="form-control">
                    <option value="both" <?= (isset($_GET['search_type']) && $_GET['search_type'] == 'both') ? 'selected' : '' ?>>Tất cả</option>
                    <option value="name" <?= (isset($_GET['search_type']) && $_GET['search_type'] == 'name') ? 'selected' : '' ?>>Tên khóa học</option>
                    <option value="id" <?= (isset($_GET['search_type']) && $_GET['search_type'] == 'id') ? 'selected' : '' ?>>Mã khóa học</option>
                </select>
            </div>
            
            <div class="input-group-append">
                <button type="submit" class="btn btn-primary">Tìm</button>
            </div>
        </div>
        
        <a href="khoahoc_them.php" class="btn btn-success ml-auto shadow-sm">
            <i class="fas fa-plus"></i> Thêm khóa học mới
        </a>
    </form>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <b><i class="fas fa-book mr-2"></i> Danh sách khóa học</b>
        </div>
        
        <div class="card-body p-0">
            <div class="table-scroll">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;" class="text-center">Mã KH</th>
                            <th style="min-width: 200px;">Tên khóa học</th>
                            <th style="width: 150px;" class="text-center">Lịch học</th>
                            <th style="width: 150px;" class="text-center">Ngày khai giảng</th>
                            <th style="width: 150px;" class="text-center">Hạn khai giảng</th>
                            <th style="width: 160px;" class="text-center">Tùy chỉnh</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $searchTerm = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                        $searchType = isset($_GET['search_type']) ? $_GET['search_type'] : 'both';
                        
                        // 2. THÊM CỘT lich_hoc VÀO TRUY VẤN SQL
                        $sql = "SELECT id, name, lich_hoc, khaigiang, hankhaigiang FROM khoahoc";
                                
                        if ($searchTerm) {
                            if ($searchType == 'name') $sql .= " WHERE name LIKE '%$searchTerm%'";
                            elseif ($searchType == 'id') $sql .= " WHERE id = '$searchTerm'";
                            else $sql .= " WHERE name LIKE '%$searchTerm%' OR id = '$searchTerm'";
                        }
                        
                        $sql .= " ORDER BY id ASC";
                        
                        $result = mysqli_query($conn, $sql);
                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                $display_kg = !empty($row['khaigiang']) ? date('d/m/Y', strtotime($row['khaigiang'])) : 'Chưa cập nhật';
                                $display_hkg = !empty($row['hankhaigiang']) ? date('d/m/Y', strtotime($row['hankhaigiang'])) : 'Chưa cập nhật';
                                $display_lh = !empty($row['lich_hoc']) ? htmlspecialchars($row['lich_hoc']) : 'Chưa xếp lịch';
                        ?>
                            <tr style="cursor: pointer;" onclick="fillForm(
                                '#<?= $row['id'] ?>',
                                '<?= addslashes($row['name']) ?>',
                                '<?= addslashes($display_lh) ?>',
                                '<?= $display_kg ?>',
                                '<?= $display_hkg ?>'
                            )">
                                <td class="align-middle text-center font-weight-bold text-primary">#<?= $row['id'] ?></td>
                                <td class="align-middle font-weight-bold text-dark"><?= htmlspecialchars($row['name']) ?></td>
                                
                                <td class="align-middle text-center font-weight-bold text-info"><?= $display_lh ?></td>
                                
                                <td class="align-middle text-center"><?= $display_kg ?></td>
                                <td class="align-middle text-center font-weight-bold text-danger"><?= $display_hkg ?></td>
                                <td class="align-middle text-center" onclick="event.stopPropagation();">
                                    <a href="khoahoc_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm shadow-sm mb-1">
                                        <i class="fas fa-edit"></i> Sửa
                                    </a>
                                    <a href="khoahoc_delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm shadow-sm mb-1" onclick="return confirm('Xóa khóa học này?');">
                                        <i class="fas fa-trash"></i> Xóa
                                    </a>
                                </td>
                            </tr>
                        <?php 
                            }
                        } else {
                            // Tăng colspan lên 6 vì bảng đã có 6 cột
                            echo "<tr><td colspan='6' class='text-center text-muted py-4'>Không có dữ liệu khóa học nào khớp với tìm kiếm.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// 4. CẬP NHẬT HÀM fillForm JAVASCRIPT NHẬN THÊM THAM SỐ lich_hoc
function fillForm(id, name, lich_hoc, khaigiang, hankhaigiang) {
    document.getElementById('id').value = id;
    document.getElementById('name').value = name;
    document.getElementById('lich_hoc').value = lich_hoc; // Đổ dữ liệu lịch học vào ô input tương ứng
    document.getElementById('khaigiang').value = khaigiang;
    document.getElementById('hankhaigiang').value = hankhaigiang;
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

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>