<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

// Xử lý Xóa
if (isset($_GET['xoa']) && is_numeric($_GET['xoa'])) {
    $id = intval($_GET['xoa']);
    if (mysqli_query($conn, "DELETE FROM loaihocvien WHERE id = $id")) {
        echo "<script>alert('Đã xóa loại học viên thành công!'); window.location.href='loaihocvien.php';</script>";
    } else {
        echo "<script>alert('Lỗi xóa dữ liệu!'); window.location.href='loaihocvien.php';</script>";
    }
    exit();
}
?>
<div class="container-fluid">
    <h3 class="mb-4 text-gray-800">Quản lý Loại Học Viên</h3>
    
    <form method="GET" action="" class="form-inline mb-4">
        <input type="text" name="search" class="form-control mr-2" placeholder="Tìm kiếm loại học viên..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        
        <select name="search_type" class="form-control mr-2">
            <option value="name" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'name' ? 'selected' : '' ?>>Tên loại</option>
            <option value="id" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'id' ? 'selected' : '' ?>>Mã loại</option>
            <option value="both" <?= isset($_GET['search_type']) && $_GET['search_type'] == 'both' ? 'selected' : '' ?>>Tìm cả mã và tên</option>
        </select>
        
        <button type="submit" class="btn btn-primary mr-2"><i class="fas fa-search"></i> Tìm kiếm</button>
        
        <a href="loaihocvien_them.php" class="btn btn-success ml-auto shadow-sm">
            <i class="fas fa-plus"></i> Thêm loại học viên
        </a>
    </form>

    <div class="card shadow mb-4">
        <div class="p-4 border-bottom bg-light">
            <div class="form-group row mb-0">
                <div class="col-sm-12">
                    <label class="form-label font-weight-bold text-primary"><i class="fas fa-eye mr-2"></i>Loại đang chọn:</label>
                    <input type="text" class="form-control bg-white" id="display_name" readonly placeholder="Click vào danh sách bên dưới để xem...">
                </div>
            </div>
        </div>

        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-list mr-2"></i>Danh sách loại học viên</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th width="15%" class="text-center">Mã loại</th>
                            <th>Tên loại học viên</th>
                            <th width="20%" class="text-center">Tùy chỉnh</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $searchTerm = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                        $searchType = isset($_GET['search_type']) ? $_GET['search_type'] : 'both';

                        $sql_str = "SELECT * FROM loaihocvien";
                        if ($searchTerm) {
                            if ($searchType == 'name') {
                                $sql_str .= " WHERE name LIKE '%$searchTerm%'";
                            } elseif ($searchType == 'id') {
                                $sql_str .= " WHERE id = '$searchTerm'";
                            } else {
                                $sql_str .= " WHERE name LIKE '%$searchTerm%' OR id = '$searchTerm'";
                            }
                        }
                        $sql_str .= " ORDER BY id DESC";
                        $result = mysqli_query($conn, $sql_str);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)){
                                $safe_name = addslashes($row['name']);
                        ?>
                            <tr style="cursor: pointer;" onclick="fillForm('<?= $safe_name ?>')">
                                <td class="align-middle text-center font-weight-bold text-primary">#<?= $row['id'] ?></td>
                                <td class="align-middle font-weight-bold text-dark"><?= htmlspecialchars($row['name']) ?></td>
                                <td class="align-middle text-center" onclick="event.stopPropagation();">
                                    <a class="btn btn-warning btn-sm shadow-sm" href="loaihocvien_sua.php?id=<?= $row['id'] ?>">
                                        <i class="fas fa-edit"></i> Sửa
                                    </a>
                                    <a class="btn btn-danger btn-sm shadow-sm" href="loaihocvien.php?xoa=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa không?');">
                                        <i class="fas fa-trash"></i> Xóa
                                    </a>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center text-muted py-4'>Không có dữ liệu nào khớp với tìm kiếm.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function fillForm(name) { document.getElementById('display_name').value = name; }
</script>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>