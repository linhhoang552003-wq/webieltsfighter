<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

// Xử lý xóa
if (isset($_GET['xoa']) && is_numeric($_GET['xoa'])) {
    $id = (int)$_GET['xoa'];
    mysqli_query($conn, "DELETE FROM chinhanh WHERE id = $id");
    echo "<script>alert('Đã xóa chi nhánh thành công!'); window.location.href='chinhanh.php';</script>"; exit();
}

// Xử lý đổi trạng thái
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    mysqli_query($conn, "UPDATE chinhanh SET trang_thai = 1 - trang_thai WHERE id = $id");
    echo "<script>window.location.href='chinhanh.php';</script>"; exit();
}
?>

<div class="container-fluid">
    <h3 class="mb-4 text-gray-800">🏢 Quản lý Chi nhánh</h3>
    
    <div class="card shadow mb-4 quick-view">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="cursor:pointer;" onclick="toggleQuickView(this)">
            <h6 class="mb-0 font-weight-bold text-primary">⚡ Xem nhanh (Click vào dòng bất kỳ ở bảng dưới để xem)</h6>
            <span class="toggleIcon">▶</span>
        </div>

        <div class="card-body" id="quickViewBody">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <label class="small font-weight-bold text-gray-600">Mã chi nhánh:</label>
                    <input id="id" class="form-control" placeholder="Chưa chọn..." readonly>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="small font-weight-bold text-gray-600">Tên chi nhánh:</label>
                    <input id="ten" class="form-control" placeholder="Chưa chọn..." readonly>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="small font-weight-bold text-gray-600">Trạng thái hoạt động:</label>
                    <input id="status" class="form-control" placeholder="Chưa chọn..." readonly>
                </div>

                <div class="col-md-4 mb-2">
                    <label class="small font-weight-bold text-gray-600">Hotline:</label>
                    <input id="hotline" class="form-control" placeholder="Chưa chọn..." readonly>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="small font-weight-bold text-gray-600">Email liên hệ:</label>
                    <input id="email" class="form-control" placeholder="Chưa chọn..." readonly>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="small font-weight-bold text-gray-600">Địa chỉ:</label>
                    <input id="diachi" class="form-control" placeholder="Chưa chọn..." readonly>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" action="" class="d-flex mb-4">
        <div class="input-group shadow-sm" style="max-width: 500px;">
            <input type="text" name="search" class="form-control" 
                   placeholder="🔍 Tìm kiếm chi nhánh..." 
                   value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
            
            <div class="input-group-append">
                <select name="search_type" class="form-control">
                    <option value="both" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'both' ? 'selected' : '' ?>>Tất cả</option>
                    <option value="name" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'name' ? 'selected' : '' ?>>Tên chi nhánh</option>
                    <option value="id" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'id' ? 'selected' : '' ?>>Mã chi nhánh</option>
                </select>
            </div>
            
            <div class="input-group-append">
                <button type="submit" class="btn btn-primary">Tìm</button>
            </div>
        </div>
        
        <a href="chinhanh_them.php" class="btn btn-success ml-auto shadow-sm">
            <i class="fas fa-plus"></i> Thêm chi nhánh mới
        </a>
    </form>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <b><i class="fas fa-list mr-2"></i> Danh sách chi nhánh</b>
        </div>
        
        <div class="card-body p-0">
            <div class="table-scroll">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="min-width: 80px;" class="text-center">Mã CN</th>
                            <th style="min-width: 200px;">Tên chi nhánh</th>
                            <th style="min-width: 280px;">Địa chỉ</th>
                            <th style="min-width: 180px;">Liên hệ</th>
                            <th style="min-width: 220px;" class="text-center">Tùy chỉnh</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $searchTerm = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                        $searchType = isset($_GET['search_type']) ? $_GET['search_type'] : 'both';

                        $sql_str = "SELECT * FROM chinhanh";
                        if ($searchTerm) {
                            if ($searchType == 'name') {
                                $sql_str .= " WHERE ten LIKE '%$searchTerm%'";
                            } elseif ($searchType == 'id') {
                                $sql_str .= " WHERE id = '$searchTerm'";
                            } else {
                                $sql_str .= " WHERE ten LIKE '%$searchTerm%' OR id = '$searchTerm'";
                            }
                        }
                        
                        // 🔥 Đã đổi từ DESC thành ASC để hiển thị mã từ bé đến lớn
                        $sql_str .= " ORDER BY id ASC"; 
                        
                        $result = mysqli_query($conn, $sql_str);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)){
                                $safe_name = addslashes($row['ten']);
                                $active = ($row['trang_thai'] == 1);
                                $status_text = $active ? 'Đang hoạt động' : 'Tạm dừng';
                        ?>
                            <tr style="cursor: pointer;" onclick="fillForm(
                                '#<?= $row['id'] ?>',
                                '<?= $safe_name ?>',        
                                '<?= addslashes($row['dia_chi']) ?>',
                                '<?= addslashes($row['hotline']) ?>',
                                '<?= addslashes($row['email']) ?>',
                                '<?= $status_text ?>'
                            )">
                                <td class="align-middle text-center font-weight-bold text-primary">#<?= $row['id'] ?></td>
                                <td class="align-middle font-weight-bold text-dark">
                                    <?= htmlspecialchars($row['ten']) ?><br>
                                    <span class="badge <?= $active ? 'badge-success' : 'badge-secondary' ?> mt-1">
                                        <?= $status_text ?>
                                    </span>
                                </td>
                                <td class="align-middle text-muted small"><?= htmlspecialchars($row['dia_chi']) ?></td>
                                <td class="align-middle text-muted small">
                                    <i class="fas fa-phone mr-1"></i> <?= htmlspecialchars($row['hotline']) ?><br>
                                    <i class="fas fa-envelope mr-1 mt-1"></i> <?= htmlspecialchars($row['email']) ?>
                                </td>
                                <td class="align-middle text-center" onclick="event.stopPropagation();">
                                    <a class="btn btn-warning btn-sm shadow-sm mb-1" href="chinhanh_sua.php?id=<?= $row['id'] ?>">
                                        <i class="fas fa-edit"></i> Sửa
                                    </a>
                                    <a href="chinhanh.php?toggle=<?= $row['id'] ?>" class="btn btn-sm <?= $active ? 'btn-secondary' : 'btn-success' ?> shadow-sm mb-1" onclick="return confirm('<?= $active ? 'Tạm dừng' : 'Kích hoạt' ?> chi nhánh này?')">
                                        <i class="fas fa-<?= $active ? 'pause' : 'play' ?>"></i> <?= $active ? 'Dừng' : 'Bật' ?>
                                    </a>
                                    <a class="btn btn-danger btn-sm shadow-sm mb-1" href="chinhanh.php?xoa=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa chi nhánh này không?');">
                                        <i class="fas fa-trash"></i> Xóa
                                    </a>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center text-muted py-4'>Không có dữ liệu chi nhánh nào khớp với tìm kiếm.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function fillForm(id, ten, diachi, hotline, email, status) { 
    document.getElementById('id').value = id; 
    document.getElementById('ten').value = ten; 
    document.getElementById('diachi').value = diachi; 
    document.getElementById('hotline').value = hotline; 
    document.getElementById('email').value = email; 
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

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>