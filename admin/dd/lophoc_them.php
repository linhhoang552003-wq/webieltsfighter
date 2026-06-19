<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
// Nhúng file xử lý logic lophoc_them_xuly.php vừa tạo ở trên
require('lophoc_them_xuly.php'); 
?>

<div class="container-fluid">
    <div class="d-flex align-items-center mb-4">
        <a href="lophoc.php" class="btn btn-secondary mr-3"><i class="fas fa-arrow-left"></i> Quay lại</a>
        <h3 class="m-0 font-weight-bold text-dark">Thêm lớp học mới</h3>
    </div>

    <?php if (!empty($loi)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i> <?= $loi ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($thanh_cong)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> <?= $thanh_cong ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="row">
            <div class="col-lg-5">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-school mr-2"></i>Thông tin lớp học</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Tên lớp học <span class="text-danger">*</span></label>
                            <input type="text" name="ten_lop" class="form-control" placeholder="Ví dụ: IELTS Fighter 6.5 - K20" value="<?= isset($_POST['ten_lop']) ? htmlspecialchars($_POST['ten_lop']) : '' ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Giới hạn học viên <span class="text-danger">*</span></label>
                            <input type="number" name="gioi_han" id="gioi_han" class="form-control" placeholder="Ví dụ: 20" value="<?= isset($_POST['gioi_han']) ? htmlspecialchars($_POST['gioi_han']) : '20' ?>" min="1" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Chọn Khóa học <span class="text-danger">*</span></label>
                            <select name="khoa_hoc_id" class="form-control" required>
                                <option value="">-- Chọn khóa học áp dụng --</option>
                                <?php mysqli_data_seek($du_lieu_khoa_hoc, 0); while($kh = mysqli_fetch_assoc($du_lieu_khoa_hoc)): ?>
                                    <option value="<?= $kh['id'] ?>" <?= (isset($_POST['khoa_hoc_id']) && $_POST['khoa_hoc_id'] == $kh['id']) ? 'selected' : '' ?>><?= htmlspecialchars($kh['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Chọn Giảng viên <span class="text-danger">*</span></label>
                            <select name="giang_vien_id" class="form-control" required>
                                <option value="">-- Chọn giảng viên đứng lớp --</option>
                                <?php mysqli_data_seek($du_lieu_giang_vien, 0); while($gv = mysqli_fetch_assoc($du_lieu_giang_vien)): ?>
                                    <option value="<?= $gv['id'] ?>" <?= (isset($_POST['giang_vien_id']) && $_POST['giang_vien_id'] == $gv['id']) ? 'selected' : '' ?>><?= htmlspecialchars($gv['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Trạng thái</label>
                            <select name="trang_thai" class="form-control">
                                <option value="Active" <?= (isset($_POST['trang_thai']) && $_POST['trang_thai'] == 'Active') ? 'selected' : '' ?>>Active (Đang hoạt động)</option>
                                <option value="Block" <?= (isset($_POST['trang_thai']) && $_POST['trang_thai'] == 'Block') ? 'selected' : '' ?>>Block (Tạm dừng)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-success text-white d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-user-plus mr-2"></i>Xếp học viên vào lớp</h6>
                        <div>
                            <button type="button" class="btn btn-sm btn-light font-weight-bold" onclick="thayDoiTatCaCheckbox(true)">Chọn tất cả</button>
                            <button type="button" class="btn btn-sm btn-dark font-weight-bold" onclick="thayDoiTatCaCheckbox(false)">Bỏ chọn</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-3"><i class="fas fa-info-circle mr-1"></i> Tích chọn các học viên muốn đưa vào danh sách lớp.</p>
                        
                        <div class="input-group mb-3">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-search"></i></span></div>
                            <input type="text" id="oTimKiemHocVien" class="form-control" placeholder="Gõ tên hoặc SĐT học viên cần tìm nhanh...">
                        </div>

                        <div style="max-height: 320px; overflow-y: auto; border: 1px solid #000000; border-radius: 5px; padding: 10px;">
                            <table class="table table-sm table-hover mb-0">
                                <tbody id="thanBangHocVien">
                                    <?php if (mysqli_num_rows($du_lieu_hoc_vien) > 0): ?>
                                        <?php mysqli_data_seek($du_lieu_hoc_vien, 0); while($hv = mysqli_fetch_assoc($du_lieu_hoc_vien)): ?>
                                            <tr class="dong-hoc-vien">
                                                <td width="10%" class="text-center">
                                                    <input type="checkbox" name="ma_hoc_vien_da_chon[]" value="<?= $hv['id'] ?>" <?= (isset($_POST['ma_hoc_vien_da_chon']) && in_array($hv['id'], $_POST['ma_hoc_vien_da_chon'])) ? 'checked' : '' ?> style="width: 18px; height: 18px; cursor: pointer;">
                                                </td>
                                                <td width="15%" class="text-muted font-weight-bold">#<?= $hv['id'] ?></td>
                                                <td class="ten-hoc-vien font-weight-bold text-dark"><?= htmlspecialchars($hv['name']) ?></td>
                                                <td class="sdt-hoc-vien text-secondary text-right"><?= htmlspecialchars($hv['sdt'] ? $hv['sdt'] : 'Chưa có SĐT') ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" class="text-center text-muted p-3">Chưa có dữ liệu học viên nào trong hệ thống!</td></tr>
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
                <button type="submit" class="btn btn-primary btn-lg px-5 shadow"><i class="fas fa-save mr-2"></i> Lưu và Tạo Lớp Học</button>
            </div>
        </div>
    </form>
</div>

<script>
const oNhapGioiHan = document.getElementById('gioi_han');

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
        }
        if (danhSachCheckbox.length > gioiHan) {
            alert('Lớp chỉ có giới hạn ' + gioiHan + ' học viên, hệ thống đã tự động chọn ' + gioiHan + ' người đầu tiên!');
        }
    } else {
        for (let i = 0; i < danhSachCheckbox.length; i++) { danhSachCheckbox[i].checked = false; }
    }
}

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
            alert('Lỗi: Bạn chỉ được phép chọn tối đa ' + gioiHan + ' học viên!');
            e.target.checked = false;
        }
    }
});

document.getElementById('oTimKiemHocVien').addEventListener('input', function() {
    let tuKhoa = this.value.toLowerCase().trim();
    let cacDong = document.querySelectorAll('.dong-hoc-vien');
    cacDong.forEach(function(dong) {
        let ten = dong.querySelector('.ten-hoc-vien').textContent.toLowerCase();
        let sdt = dong.querySelector('.sdt-hoc-vien').textContent.toLowerCase();
        dong.style.display = (ten.includes(tuKhoa) || sdt.includes(tuKhoa)) ? '' : 'none';
    });
});

document.querySelector('form').addEventListener('submit', function(e) {
    let gioiHan = parseInt(oNhapGioiHan.value) || 0;
    let oCheckboxDaTick = document.querySelectorAll('input[name="ma_hoc_vien_da_chon[]"]:checked');
    if (oCheckboxDaTick.length > gioiHan) {
        alert('Lỗi: Bạn đã chọn ' + oCheckboxDaTick.length + ' học viên, vượt quá giới hạn ' + gioiHan + ' người!');
        e.preventDefault();
    }
});
</script>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>