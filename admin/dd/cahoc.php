<?php
// Cập nhật đường dẫn header cho đúng với project của bạn
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
?>

<div class="container-fluid pb-5">
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-2">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Quản lý Ca học</h1>
    </div>
    
    <div class="card shadow-sm mb-4" style="border-radius: 12px; border: none;">
        <div class="card-body p-3 bg-white" style="border-radius: 12px;">
            <form method="GET" action="">
                <div class="row align-items-center">
                    <div class="col-md-4 mb-2 mb-md-0">
                        <input type="text" name="search" class="form-control" placeholder="Tìm kiếm ca học..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" style="border-radius: 6px;">
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                        <select name="search_type" class="form-control" style="border-radius: 6px;">
                            <option value="name" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'name' ? 'selected' : '' ?>>Tên ca học</option>
                            <option value="id" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'id' ? 'selected' : '' ?>>Mã ca học</option>
                            <option value="both" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'both' ? 'selected' : '' ?>>Tìm cả mã và tên</option>
                        </select>
                    </div>
                    <div class="col-md-5 d-flex justify-content-md-end gap-2">
                        <button type="submit" class="btn btn-secondary px-4 font-weight-bold mr-2" style="border-radius: 6px;">
                            <i class="fas fa-search mr-1"></i> Tìm kiếm
                        </button>
                        <a href="cahoc_them.php" class="btn btn-primary px-4 font-weight-bold ml-auto" style="border-radius: 6px;">
                            <i class="fas fa-plus mr-1"></i> Thêm ca học mới
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4" style="border-radius: 12px; border: none;">
        <div class="p-3 border-bottom bg-light" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0 font-weight-bold text-primary" style="border-radius: 6px 0 0 6px;">
                                <i class="fas fa-eye mr-2"></i> Tên ca đang chọn:
                            </span>
                        </div>
                        <input type="text" class="form-control bg-white border-left-0 font-weight-bold text-dark" id="display_name" readonly placeholder="Click vào danh sách bên dưới để xem..." style="border-radius: 0 6px 6px 0;">
                    </div>
                </div>
            </div>
        </div>

        <div class="card-header bg-primary text-white py-3 border-0">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-list mr-2"></i>Danh sách ca học</h6>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light text-dark uppercase small font-weight-bold">
                        <tr>
                            <th width="15%" class="text-center border-0 py-3">Mã ca</th>
                            <th class="border-0 py-3">Tên ca học</th>
                            <th width="20%" class="text-center border-0 py-3">Trạng thái</th>
                            <th width="20%" class="text-center border-0 py-3">Tùy chỉnh</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        require('C:/xampp/htdocs/Webluyenthi/db/connect.php');
                        
                        $searchTerm = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                        $searchType = isset($_GET['search_type']) ? $_GET['search_type'] : 'both';

                        // Đổi truy vấn sang bảng cahoc
                        $sql_str = "SELECT id, name, status FROM cahoc";

                        if ($searchTerm) {
                            if ($searchType == 'name') {
                                $sql_str .= " WHERE name LIKE '%$searchTerm%'";
                            } elseif ($searchType == 'id') {
                                $sql_str .= " WHERE id = '$searchTerm'";
                            } else {
                                $sql_str .= " WHERE name LIKE '%$searchTerm%' OR id = '$searchTerm'";
                            }
                        }
                        
                        $sql_str .= " ORDER BY id ASC";
                        $result = mysqli_query($conn, $sql_str);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)){
                                $safe_name = addslashes($row['name']);
                        ?>
                            <tr style="cursor: pointer;" onclick="fillForm('<?= $safe_name ?>')">
                                <td class="align-middle text-center font-weight-bold text-primary">#<?= $row['id'] ?></td>
                                <td class="align-middle font-weight-bold text-dark"><?= htmlspecialchars($row['name']) ?></td>
                                <td class="align-middle text-center">
                                    <?php if($row['status'] == 1 || strtolower($row['status']) == 'active' || $row['status'] == 'Hiện'): ?>
                                        <span class="badge bg-success text-white px-3 py-2">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary text-white px-3 py-2">Khóa</span>
                                    <?php endif; ?>
                                </td>
                                
                                <td class="align-middle text-center" onclick="event.stopPropagation();">
                                    <a class="btn btn-warning btn-sm font-weight-bold px-3 mr-1 shadow-sm" href="cahoc_edit.php?id=<?= $row['id'] ?>" style="border-radius: 4px;">
                                        <i class="fas fa-edit mr-1"></i> Sửa
                                    </a>
                                    <a class="btn btn-danger btn-sm font-weight-bold px-3 shadow-sm" href="cahoc_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa ca học này không?');" style="border-radius: 4px;">
                                        <i class="fas fa-trash mr-1"></i> Xóa
                                    </a>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center text-muted py-5'><i class='fas fa-folder-open mr-2 h4 d-block text-gray-400'></i>Không có dữ liệu ca học nào khớp với tìm kiếm.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function fillForm(name) {
        document.getElementById('display_name').value = name;
    }
</script>

<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
?>