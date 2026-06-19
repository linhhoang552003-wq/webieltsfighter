<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
// Nhúng file logic xử lý lophoc_sua_xuly.php vừa tạo ở trên
require('lophoc_sua_xuly.php'); 
?>

<div class="container-fluid">
    <div class="d-flex align-items-center mb-4">
        <a href="lophoc.php" class="btn btn-secondary mr-3"><i class="fas fa-arrow-left"></i> Quay lại</a>
        <h3 class="m-0 font-weight-bold text-dark">Chỉnh sửa lớp học: <span class="text-primary">#<?= $thong_tin_lop['id'] ?></span></h3>
    </div>

    <?php if (!empty($loi)): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?= $loi ?><button type="button" class="close" data-dismiss="alert">&times;</button></div>
    <?php endif; ?>

    <?php if (!empty($thanh_cong)): ?>
        <div class="alert alert-success alert-dismissible fade show"><?= $thanh_cong ?><button type="button" class="close" data-dismiss="alert">&times;</button></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="row">
            <div class="col-lg-5">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-edit mr-2"></i>Sửa thông tin lớp học</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Tên lớp học <span class="text-danger">*</span></label>
                            <input type="text" name="ten_lop" class="form-control" value="<?= htmlspecialchars($thong_tin_lop['name']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Giới hạn học viên <span class="text-danger">*</span></label>
                            <input type="number" name="gioi_han" id="gioi_han" class="form-control" value="<?= isset($thong_tin_lop['gioihan']) ? htmlspecialchars($thong_tin_lop['gioihan']) : '20' ?>" min="1" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Chọn Khóa học <span class="text-danger">*</span></label>
                            <select name="khoa_hoc_id" class="form-control" required>
                                <?php mysqli_data_seek($du_lieu_khoa_hoc, 0); while($kh = mysqli_fetch_assoc($du_lieu_khoa_hoc)): ?>
                                    <option value="<?= $kh['id'] ?>" <?= $kh['id'] == $thong_tin_lop['khoahoc_id'] ? 'selected' : '' ?>><?= htmlspecialchars($kh['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Chọn Giảng viên <span class="text-danger">*</span></label>
                            <select name="giang_vien_id" class="form-control" required>
                                <option value="">-- Chọn giảng viên --</option>
                                <?php mysqli_data_seek($du_lieu_giang_vien, 0); while($gv = mysqli_fetch_assoc($du_lieu_giang_vien)): ?>
                                    <option value="<?= $gv['id'] ?>" <?= $gv['id'] == $thong_tin_lop['giangvien_id'] ? 'selected' : '' ?>><?= htmlspecialchars($gv['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Trạng thái</label>
                            <select name="trang_thai" class="form-control">
                                <option value="Active" <?= $thong_tin_lop['status'] == 'Active' || $thong_tin_lop['status'] == '1' ? 'selected' : '' ?>>Active (Đang hoạt động)</option>
                                <option value="Block" <?= $thong_tin_lop['status'] == 'Block' || $thong_tin_lop['status'] == '0' ? 'selected' : '' ?>>Block (Tạm dừng)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-success text-white d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-users mr-2"></i>Cập nhật học viên trong lớp</h6>
                        <div>
                            <button type="button" class="btn btn-sm btn-light font-weight-bold" onclick="thayDoiTatCaCheckbox(true)">Chọn tất cả</button>
                            <button type="button" class="btn btn-sm btn-dark font-weight-bold" onclick="thayDoiTatCaCheckbox(false)">Bỏ chọn</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-search"></i></span></div>
                            <input type="text" id="oTimKiemHocVien" class="form-control" placeholder="Tìm nhanh học viên...">
                        </div>

                        <div style="max-height: 320px; overflow-y: auto; border: 1px solid #e3e6f0; border-radius: 5px; padding: 10px;">
                            <table class="table table-sm table-hover mb-0">
                                <tbody id="thanBangHocVien">
                                    <?php if (mysqli_num_rows($du_lieu_hoc_vien) > 0): ?>
                                        <?php mysqli_data_seek($du_lieu_hoc_vien, 0); while($hv = mysqli_fetch_assoc($du_lieu_hoc_vien)): 
                                            $da_co_trong_lop = in_array($hv['id'], $hoc_vien_hien_tai);
                                        ?>
                                            <tr class="dong-hoc-vien <?= $da_co_trong_lop ? 'table-success' : '' ?>">
                                                <td width="10%" class="text-center">
                                                    <input type="checkbox" name="ma_hoc_vien_da_chon[]" value="<?= $hv['id'] ?>" <?= $da_co_trong_lop ? 'checked' : '' ?> style="width: 18px; height: 18px; cursor: pointer;">
                                                </td>
                                                <td width="15%" class="text-muted font-weight-bold">#<?= $hv['id'] ?></td>
                                                <td class="ten-hoc-vien font-weight-bold text-dark"><?= htmlspecialchars($hv['name']) ?></td>
                                                <td class="sdt-hoc-vien text-secondary text-right"><?= htmlspecialchars($hv['sdt'] ? $hv['sdt'] : 'Chưa có SĐT') ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" class="text-center text-muted p-3">Chưa có học viên nào!</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12 text-center">
                <hr>
                <button type="submit" class="btn btn-success btn-lg px-5 shadow"><i class="fas fa-check mr-2"></i> Lưu thay đổi</button>
            </div>
        </div>
    </form>
</div>

<script>
const oNhapGioiHan = document.getElementById('gioi_han');

// 1. Chức năng Chọn tất cả / Bỏ chọn có kiểm soát giới hạn
function thayDoiTatCaCheckbox(nguon) {
    let gioiHan = parseInt(oNhapGioiHan.value) || 0;
    let danhSachCheckbox = document.getElementsByName('ma_hoc_vien_da_chon[]');

    if (nguon === true) {
        if (gioiHan <= 0) {
            alert('Vui lòng nhập giới hạn học viên hợp lệ trước khi chọn!');
            oNhapGioiHan.focus();
            return;
        }

        let soLuongDaChon = 0;
        for (let i = 0; i < danhSachCheckbox.length; i++) {
            if (soLuongDaChon < gioiHan) {
                danhSachCheckbox[i].checked = true;
                soLuongDaChon++;
            } else {
                danhSachCheckbox[i].checked = false;
            }
            // Đổi màu nền table-success cho các dòng được chọn
            danhSachCheckbox[i].closest('tr').classList.toggle('table-success', danhSachCheckbox[i].checked);
        }
        
        if (danhSachCheckbox.length > gioiHan) {
            alert('Lớp chỉ có giới hạn ' + gioiHan + ' học viên, hệ thống đã chọn ' + gioiHan + ' người đầu tiên!');
        }
    } else {
        for (let i = 0; i < danhSachCheckbox.length; i++) { 
            danhSachCheckbox[i].checked = false; 
            danhSachCheckbox[i].closest('tr').classList.remove('table-success');
        }
    }
}

// 2. Kiểm soát khi admin chọn từng ô checkbox học viên
document.getElementById('thanBangHocVien').addEventListener('change', function(e) {
    if (e.target && e.target.name === 'ma_hoc_vien_da_chon[]') {
        let gioiHan = parseInt(oNhapGioiHan.value) || 0;
        
        if (gioiHan <= 0) {
            alert("Vui lòng nhập giới hạn học viên trước!");
            e.target.checked = false;
            oNhapGioiHan.focus();
            return;
        }

        let oCheckboxDaTick = document.querySelectorAll('input[name="ma_hoc_vien_da_chon[]"]:checked');
        
        if (oCheckboxDaTick.length > gioiHan) {
            alert('Lỗi: Bạn chỉ được phép chọn tối đa ' + gioiHan + ' học viên cho lớp này!');
            e.target.checked = false; 
        } else {
            // Cập nhật hiệu ứng màu nền khi tick/bỏ tick từng học viên
            e.target.closest('tr').classList.toggle('table-success', e.target.checked);
        }
    }
});

// 3. Chức năng tìm kiếm học viên theo tên hoặc sđt
document.getElementById('oTimKiemHocVien').addEventListener('input', function() {
    let tuKhoa = this.value.toLowerCase().trim();
    let cacDong = document.querySelectorAll('.dong-hoc-vien');
    cacDong.forEach(function(dong) {
        let ten = dong.querySelector('.ten-hoc-vien').textContent.toLowerCase();
        let sdt = dong.querySelector('.sdt-hoc-vien').textContent.toLowerCase();
        if (ten.includes(tuKhoa) || sdt.includes(tuKhoa)) { 
            dong.style.display = ''; 
        } else { 
            dong.style.display = 'none'; 
        }
    });
});

// 4. Kiểm tra điều kiện giới hạn một lần cuối ngay khi nhấn gửi Form
document.querySelector('form').addEventListener('submit', function(e) {
    let gioiHan = parseInt(oNhapGioiHan.value) || 0;
    let oCheckboxDaTick = document.querySelectorAll('input[name="ma_hoc_vien_da_chon[]"]:checked');
    
    if (oCheckboxDaTick.length > gioiHan) {
        alert('Lỗi: Bạn đã chọn ' + oCheckboxDaTick.length + ' học viên, vượt quá giới hạn ' + gioiHan + ' người. Vui lòng kiểm tra lại!');
        e.preventDefault(); 
    }
});

// 5. Cảnh báo nếu admin thay đổi giảm giá trị ô số giới hạn thấp hơn thực tế đã tick chọn
oNhapGioiHan.addEventListener('change', function() {
    let gioiHanMoi = parseInt(this.value) || 0;
    let oCheckboxDaTick = document.querySelectorAll('input[name="ma_hoc_vien_da_chon[]"]:checked');
    if (oCheckboxDaTick.length > gioiHanMoi) {
        alert("Cảnh báo: Bạn đang cấu hình giới hạn (" + gioiHanMoi + ") nhỏ hơn số học viên hiện tại đang được tick chọn (" + oCheckboxDaTick.length + "). Hãy bỏ tích bớt học viên trước khi lưu nhé!");
    }
});
</script>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>