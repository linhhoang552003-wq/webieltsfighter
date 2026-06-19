<?php
require_once('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require_once('C:/xampp/htdocs/Webluyenthi/db/connect.php');

$searchTerm = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$searchType = isset($_GET['search_type']) ? $_GET['search_type'] : 'both';

// SQL - Thêm cột users.avatar để xử lý ảnh đại diện
$sql_str = "SELECT 
                users.id, 
                users.name, 
                users.email,
                users.phone, 
                users.diachi, 
                users.ngaysinh, 
                users.status,
                users.avatar,
                loaigiangvien.name AS loaigiangvien_name
            FROM users
            LEFT JOIN loaigiangvien ON users.loaigiangvien_id = loaigiangvien.id
            WHERE users.role = 2";

if (!empty($searchTerm)) {
    if ($searchType == 'name') {
        $sql_str .= " AND users.name LIKE '%$searchTerm%'";
    } elseif ($searchType == 'id') {
        $sql_str .= " AND users.id LIKE '%$searchTerm%'";
    } else {
        $sql_str .= " AND (users.name LIKE '%$searchTerm%' OR users.id LIKE '%$searchTerm%')";
    }
}

$sql_str .= " ORDER BY users.id ASC";
$result = mysqli_query($conn, $sql_str);
?>

<style>
.avatar-text-sm {
    width: 38px; height: 38px; border-radius: 50%;
    background-color: #4e73df; color: white; font-weight: bold;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 15px; text-transform: uppercase;
}
.avatar-text-md {
    width: 100px; height: 100px; border-radius: 50%;
    background-color: #4e73df; color: white; font-weight: bold;
    display: flex; align-items: center; justify-content: center;
    font-size: 40px; text-transform: uppercase; border: 2px solid #ddd;
}
</style>

<div class="container-fluid">

    <h3 class="mb-4 text-gray-800">👨‍🏫 Quản lý giảng viên</h3>

    <div class="card shadow mb-4 quick-view">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="cursor:pointer;" onclick="toggleQuickView(this)">
            <h6 class="mb-0 font-weight-bold text-primary">⚡ Xem nhanh (Click vào dòng bất kỳ ở bảng dưới để xem)</h6>
            <span class="toggleIcon">▶</span>
        </div>

        <div class="card-body" id="quickViewBody">
            <div class="row align-items-center">
                <div class="col-md-2 text-center mb-3 mb-md-0">
                    <label class="small font-weight-bold text-gray-600 d-block">Ảnh đại diện</label>
                    <div id="quick_avatar_container" class="d-inline-block mt-2">
                        <div class="avatar-text-md">?</div>
                    </div>
                </div>
                
                <div class="col-md-10">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="small font-weight-bold text-gray-600">Mã giảng viên:</label>
                            <input id="id" class="form-control" placeholder="Chưa chọn..." readonly>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="small font-weight-bold text-gray-600">Họ và tên:</label>
                            <input id="name" class="form-control" placeholder="Chưa chọn..." readonly>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="small font-weight-bold text-gray-600">Loại giảng viên:</label>
                            <input id="loai" class="form-control" placeholder="Chưa chọn..." readonly>
                        </div>

                        <div class="col-md-4 mb-2">
                            <label class="small font-weight-bold text-gray-600">Số điện thoại:</label>
                            <input id="phone" class="form-control" placeholder="Chưa chọn..." readonly>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="small font-weight-bold text-gray-600">Email:</label>
                            <input id="email" class="form-control" placeholder="Chưa chọn..." readonly>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="small font-weight-bold text-gray-600">Ngày sinh:</label>
                            <input id="ngaysinh" class="form-control" placeholder="Chưa chọn..." readonly>
                        </div>

                        <div class="col-md-8 mb-2">
                            <label class="small font-weight-bold text-gray-600">Địa chỉ:</label>
                            <input id="diachi" class="form-control" placeholder="Chưa chọn..." readonly>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="small font-weight-bold text-gray-600">Trạng thái hoạt động:</label>
                            <input id="status" class="form-control" placeholder="Chưa chọn..." readonly>
                        </div>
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

        <a href="giangvien_them.php" class="btn btn-success ml-auto shadow-sm">
            <i class="fas fa-plus"></i> Thêm mới
        </a>

    </form>

    <div class="card shadow">

        <div class="card-header">
            <b><i class="fas fa-users"></i> Danh sách giảng viên</b>
        </div>

        <div class="card-body p-0">
            <div class="table-scroll">
                <table class="table table-hover table-bordered mb-0">

                    <thead>
                        <tr>
                            <th style="min-width:80px;">#ID</th>
                            <th style="min-width:60px;" class="text-center">Ảnh</th>
                            <th style="min-width:160px;">Tên</th>
                            <th style="min-width:180px;">Email</th>
                            <th style="min-width:120px;">SĐT</th>
                            <th style="min-width:130px;">Ngày sinh</th>
                            <th style="min-width:200px;">Địa chỉ</th>
                            <th style="min-width:150px;">Loại GV</th>
                            <th style="min-width:120px;">Trạng thái</th>
                            <th style="min-width:120px;">Hành động</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): 

                            $display_date = (!empty($row['ngaysinh']))
                                ? date('d/m/Y', strtotime($row['ngaysinh']))
                                : '---';

                            // Tách chữ cái đầu tiên của từ cuối cùng trong tên để làm avatar chữ
                            $name_trimmed = trim($row['name']);
                            $words = explode(' ', $name_trimmed);
                            $last_word = end($words);
                            $first_letter = mb_strtoupper(mb_substr($last_word, 0, 1, 'UTF-8'), 'UTF-8');
                        ?>

                        <tr onclick="fillForm(
                            '<?= $row['id'] ?>',
                            '<?= addslashes($row['name']) ?>',
                            '<?= addslashes($row['loaigiangvien_name'] ?? 'Chưa phân loại') ?>',
                            '<?= addslashes($row['phone']) ?>',
                            '<?= addslashes($row['email']) ?>',
                            '<?= $display_date ?>',
                            '<?= addslashes($row['diachi']) ?>',
                            '<?= addslashes($row['status']) ?>',
                            '<?= !empty($row['avatar']) ? $row['avatar'] : 'default-avatar.png' ?>',
                            '<?= $first_letter ?>'
                        )" style="cursor:pointer;">

                            <td>#<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></td>
                            
                            <td class="text-center align-middle">
                                <?php if (!empty($row['avatar']) && $row['avatar'] !== 'default-avatar.png'): ?>
                                    <img src="/Webluyenthi/uploads/<?= htmlspecialchars($row['avatar']) ?>" 
                                         class="rounded-circle border" 
                                         style="width: 38px; height: 38px; object-fit: cover;"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                                    <div class="avatar-text-sm" style="display: none;"><?= $first_letter ?></div>
                                <?php else: ?>
                                    <div class="avatar-text-sm"><?= $first_letter ?></div>
                                <?php endif; ?>
                            </td>

                            <td><b><?= htmlspecialchars($row['name']) ?></b></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= $display_date ?></td>
                            <td><?= htmlspecialchars($row['diachi']) ?></td>

                            <td>
                                <span class="badge badge-info">
                                    <?= htmlspecialchars($row['loaigiangvien_name'] ?? 'Chưa phân loại') ?>
                                </span>
                            </td>

                            <td>
                                <span class="badge <?= ($row['status']=='Hoạt động') ? 'badge-success':'badge-secondary' ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>

                            <td onclick="event.stopPropagation();">
                                <a class="btn btn-sm btn-outline-warning"
                                   href="giangvien_edit.php?id=<?= $row['id'] ?>">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a class="btn btn-sm btn-outline-danger"
                                   href="giangvien_delete.php?id=<?= $row['id'] ?>"
                                   onclick="return confirm('Xóa giảng viên này?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>

                        </tr>

                        <?php endwhile; ?>
                    <?php else: ?>

                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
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
function fillForm(id, name, loai, phone, email, ngaysinh, diachi, status, avatar, firstLetter) {
    document.getElementById('id').value = id;
    document.getElementById('name').value = name;
    document.getElementById('loai').value = loai;
    document.getElementById('phone').value = phone;
    document.getElementById('email').value = email;
    document.getElementById('ngaysinh').value = ngaysinh;
    document.getElementById('diachi').value = diachi;
    document.getElementById('status').value = status;

    // Cập nhật Avatar cho mục Xem nhanh (Quick View)
    const quickAvatarContainer = document.getElementById('quick_avatar_container');
    if (avatar && avatar !== 'default-avatar.png') {
        quickAvatarContainer.innerHTML = `
            <img src="/Webluyenthi/uploads/${avatar}" 
                 class="rounded-circle border" 
                 style="width: 100px; height: 100px; object-fit: cover;"
                 onerror="this.style.display='none'; document.getElementById('quick_fallback').style.display='flex';">
            <div id="quick_fallback" class="avatar-text-md" style="display: none;">${firstLetter}</div>
        `;
    } else {
        quickAvatarContainer.innerHTML = `<div class="avatar-text-md">${firstLetter}</div>`;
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