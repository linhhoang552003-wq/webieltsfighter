<?php
require_once('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require_once('C:/xampp/htdocs/Webluyenthi/db/connect.php');

$searchTerm = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$searchType = isset($_GET['search_type']) ? $_GET['search_type'] : 'both';

// SQL - ĐÃ THÊM hv.email VÀO TRUY VẤN
$sql_str = "SELECT 
                hv.id, 
                hv.name, 
                hv.sdt, 
                hv.email, 
                hv.diachi, 
                hv.ngaysinh, 
                hv.status,
                hv.avatar,
                lhv.name AS loaihocvien_name,
                hp.name AS hocphi_name
            FROM hocvien hv
            LEFT JOIN loaihocvien lhv ON hv.loaihocvien_id = lhv.id
            LEFT JOIN hocphi hp ON hv.hocphi_id = hp.id
            WHERE 1=1";

if (!empty($searchTerm)) {
    if ($searchType == 'name') {
        $sql_str .= " AND hv.name LIKE '%$searchTerm%'";
    } elseif ($searchType == 'id') {
        $sql_str .= " AND hv.id LIKE '%$searchTerm%'";
    } else {
        $sql_str .= " AND (hv.name LIKE '%$searchTerm%' OR hv.id LIKE '%$searchTerm%')";
    }
}

$sql_str .= " ORDER BY hv.id ASC";
$result = mysqli_query($conn, $sql_str);

// Hàm lấy chữ cái đầu tiên của Tên (Hỗ trợ tiếng Việt UTF-8 chính xác theo mẫu)
function getFirstLetter($name) {
    $name = trim($name);
    if (empty($name)) return '?';
    // Lấy từ cuối cùng (tên chính)
    $parts = explode(' ', $name);
    $last_word = end($parts);
    // Trích xuất kí tự đầu tiên của tên chính và viết hoa
    return mb_strtoupper(mb_substr($last_word, 0, 1, 'UTF-8'), 'UTF-8');
}
?>

<style>
.avatar-text-p {
    width: 40px; height: 40px; border-radius: 50%;
    background-color: #4e73df; color: white; font-weight: bold;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 16px; text-transform: uppercase; border: 1px solid #ddd;
}
.avatar-text-lg {
    width: 100px; height: 100px; border-radius: 50%;
    background-color: #4e73df; color: white; font-weight: bold;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 38px; text-transform: uppercase; border: 2px solid #ddd;
    box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
}
</style>

<div class="container-fluid">

    <h3 class="mb-4 text-gray-800">👥 Quản lý học viên</h3>

    <div class="card shadow mb-4 quick-view">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="cursor:pointer;" onclick="toggleQuickView(this)">
            <h6 class="mb-0 font-weight-bold text-primary">⚡ Xem nhanh (Click vào dòng bất kỳ ở bảng dưới để xem)</h6>
            <span class="toggleIcon">▶</span>
        </div>

        <div class="card-body" id="quickViewBody">
            <div class="row">
                <div class="col-md-2 text-center mb-3 d-flex flex-column align-items-center justify-content-center">
                    <label class="small font-weight-bold text-gray-600 d-block mb-2">Ảnh đại diện:</label>
                    <div id="avatar_container">
                        <img id="quick_avatar" src="/Webluyenthi/uploads/default-avatar.png" 
                             class="img-profile rounded-circle border shadow-sm" 
                             style="width: 100px; height: 100px; object-fit: cover;">
                    </div>
                </div>
                
                <div class="col-md-10 row">
                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Mã học viên:</label>
                        <input id="id" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Họ và tên:</label>
                        <input id="name" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Loại học viên:</label>
                        <input id="loai" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>

                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Số điện thoại:</label>
                        <input id="sdt" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Email:</label>
                        <input id="email" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Tình trạng học phí:</label>
                        <input id="hocphi" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>

                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Ngày sinh:</label>
                        <input id="ngaysinh" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Địa chỉ:</label>
                        <input id="diachi" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold text-gray-600">Trạng thái học:</label>
                        <input id="status" class="form-control" placeholder="Chưa chọn..." readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" class="d-flex mb-4">
        <div class="input-group shadow-sm" style="max-width: 500px;">
            <input type="text" name="search" class="form-control"
                   placeholder="🔍 Tìm theo tên hoặc mã..."
                   value="<?= htmlspecialchars($searchTerm) ?>">

            <div class="input-group-append">
                <select name="search_type" class="form-control">
                    <option value="both">Tất cả</option>
                    <option value="name" <?= $searchType=='name'?'selected':'' ?>>Tên</option>
                    <option value="id" <?= $searchType=='id'?'selected':'' ?>>Mã</option>
                </select>
            </div>

            <div class="input-group-append">
                <button class="btn btn-primary">Tìm</button>
            </div>
        </div>

        <a href="hocvien_them.php" class="btn btn-success ml-auto shadow-sm">
            <i class="fas fa-plus"></i> Thêm mới
        </a>
    </form>

    <div class="card shadow">
        <div class="card-header">
            <b><i class="fas fa-users"></i> Danh sách học viên</b>
        </div>

        <div class="card-body p-0">
            <div class="table-scroll">
                <table class="table table-hover table-bordered mb-0">
                    <thead>
                        <tr>
                            <th style="min-width:70px;">#ID</th>
                            <th style="min-width:60px;" class="text-center">Ảnh</th>
                            <th style="min-width:160px;">Tên</th>
                            <th style="min-width:140px;">Loại HV</th>
                            <th style="min-width:110px;">SĐT</th>
                            <th style="min-width:180px;">Email</th>
                            <th style="min-width:110px;">Ngày sinh</th>
                            <th style="min-width:180px;">Địa chỉ</th>
                            <th style="min-width:110px;">Học phí</th>
                            <th style="min-width:110px;">Trạng thái</th>
                            <th style="min-width:130px;">Hành động</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0):
                        while($row = mysqli_fetch_assoc($result)):

                            $display_date = (!empty($row['ngaysinh']) && $row['ngaysinh'] != '0000-00-00 00:00:00')
                                ? date('d/m/Y', strtotime($row['ngaysinh']))
                                : 'Chưa cập nhật';

                            // Kiểm tra và dọn chuỗi tên ảnh phòng hờ DB lưu cả chữ 'uploads/'
                            $clean_avatar = $row['avatar'];
                            if (!empty($clean_avatar)) {
                                $clean_avatar = str_replace('uploads/', '', $clean_avatar);
                                $clean_avatar = str_replace('uploads/avatar/', '', $clean_avatar);
                            }

                            // Đoán bẫy kiểm tra file vật lý và tạo URL ảnh chính xác theo mẫu của bạn
                            $has_avatar = false;
                            $avatar_url = "";
                            if (!empty($clean_avatar) && $clean_avatar != 'default-avatar.png') {
                                // Kiểm tra lần lượt cả 2 thư mục uploads/ hoặc uploads/avatar/ xem ảnh nằm ở đâu
                                $path1 = "C:/xampp/htdocs/Webluyenthi/uploads/avatar/" . $clean_avatar;
                                $path2 = "C:/xampp/htdocs/Webluyenthi/uploads/" . $clean_avatar;
                                
                                if (file_exists($path1)) {
                                    $has_avatar = true;
                                    $avatar_url = "/Webluyenthi/uploads/avatar/" . $clean_avatar;
                                } elseif (file_exists($path2)) {
                                    $has_avatar = true;
                                    $avatar_url = "/Webluyenthi/uploads/" . $clean_avatar;
                                }
                            }
                            
                            $first_letter = getFirstLetter($row['name']);
                    ?>

                        <tr onclick="fillForm(
                            '<?= $row['id'] ?>',
                            '<?= addslashes($row['name']) ?>',
                            '<?= addslashes($row['loaihocvien_name'] ?? 'Chưa phân loại') ?>',
                            '<?= addslashes($row['sdt'] ?? '') ?>',
                            '<?= addslashes($row['email'] ?? '') ?>',
                            '<?= addslashes($row['hocphi_name'] ?? 'Chưa rõ') ?>',
                            '<?= $display_date ?>',
                            '<?= addslashes($row['diachi'] ?? '') ?>',
                            '<?= addslashes($row['status'] ?? 'Đang học') ?>',
                            '<?= $has_avatar ? 1 : 0 ?>',
                            '<?= addslashes($avatar_url) ?>',
                            '<?= addslashes($first_letter) ?>'
                        )" style="cursor:pointer;">

                            <td class="align-middle">#<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></td>
                            
                            <td class="text-center align-middle">
                                <?php if ($has_avatar): ?>
                                    <img src="<?= $avatar_url ?>" class="rounded-circle border" 
                                         style="width: 40px; height: 40px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="avatar-text-p"><?= $first_letter ?></div>
                                <?php endif; ?>
                            </td>

                            <td class="align-middle"><b><?= htmlspecialchars($row['name']) ?></b></td>
                            <td class="align-middle">
                                <span class="badge badge-info">
                                    <?= htmlspecialchars($row['loaihocvien_name'] ?? 'Chưa phân loại') ?>
                                </span>
                            </td>
                            <td class="align-middle"><?= htmlspecialchars($row['sdt'] ?? '---') ?></td>
                            <td class="align-middle text-dark"><?= htmlspecialchars($row['email'] ?? '---') ?></td>
                            <td class="align-middle"><?= $display_date ?></td>
                            <td class="align-middle"><?= htmlspecialchars($row['diachi'] ?? '---') ?></td>

                            <td class="align-middle">
                                <?php if($row['hocphi_name'] == 'Đã đóng'): ?>
                                    <span class="badge badge-success">💰 Đã đóng</span>
                                <?php elseif($row['hocphi_name'] == 'Đóng 1 phần'): ?>
                                    <span class="badge badge-warning text-dark">💳 1 phần</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">❌ Chưa đóng</span>
                                <?php endif; ?>
                            </td>

                            <td class="align-middle">
                                <span class="badge <?= ($row['status'] == 'Đang học') ? 'badge-success' : 'badge-secondary' ?>">
                                    <?= htmlspecialchars($row['status'] ?? 'Đang học') ?>
                                </span>
                            </td>

                            <td onclick="event.stopPropagation();" class="align-middle">
                                <a class="btn btn-sm btn-outline-info" href="hocvien_trangthai_khoahoc.php?id=<?= $row['id'] ?>" title="Trạng thái khóa học">
                                    <i class="fas fa-info-circle"></i>
                                </a>
                                <a class="btn btn-sm btn-outline-warning" href="hocvien_edit.php?id=<?= $row['id'] ?>" title="Sửa thông tin">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a class="btn btn-sm btn-outline-danger" href="hocvien_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Xóa học viên này?');" title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>

                        </tr>

                    <?php endwhile; else: ?>

                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                Không có dữ liệu
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>

<script>
// ĐÃ CẬP NHẬT: Thêm tham số email vào hàm fillForm đồng bộ dữ liệu
function fillForm(id, name, loai, sdt, email, hocphi, ngaysinh, diachi, status, hasAvatar, avatarUrl, firstLetter) {
    document.getElementById('id').value = id;
    document.getElementById('name').value = name;
    document.getElementById('loai').value = loai;
    document.getElementById('sdt').value = sdt;
    document.getElementById('email').value = email; // Gán dữ liệu vào ô Email Xem nhanh
    document.getElementById('hocphi').value = hocphi;
    document.getElementById('ngaysinh').value = ngaysinh;
    document.getElementById('diachi').value = diachi;
    document.getElementById('status').value = status;
    
    // Đẩy ảnh hoặc Chữ cái đầu vào cấu trúc khu vực Xem nhanh (quick view)
    const container = document.getElementById('avatar_container');
    if(parseInt(hasAvatar) === 1 && avatarUrl) {
        container.innerHTML = `<img id="quick_avatar" src="${avatarUrl}" class="img-profile rounded-circle border shadow-sm" style="width: 100px; height: 100px; object-fit: cover;">`;
    } else {
        container.innerHTML = `<div id="quick_avatar" class="avatar-text-lg">${firstLetter}</div>`;
    }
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