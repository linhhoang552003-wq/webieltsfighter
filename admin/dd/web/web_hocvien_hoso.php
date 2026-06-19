<div class="card m-0 main-card p-4 p-md-5">
    <h5 class="fw-bold text-dark mb-4"><i class="fas fa-address-card text-danger me-2"></i>CẬP NHẬT HỒ SƠ HỌC VIÊN</h5>
    
    <form id="form_update_profile">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Họ và tên học viên <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-lg fs-6" name="name" value="<?= htmlspecialchars($profile['name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Địa chỉ Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control form-control-lg fs-6" name="email" value="<?= htmlspecialchars($profile['email'] ?? '') ?>" placeholder="example@gmail.com" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Số điện thoại liên hệ <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-lg fs-6" name="sdt" value="<?= htmlspecialchars($profile['sdt'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Ngày tháng năm sinh</label>
                <input type="date" class="form-control form-control-lg fs-6" name="ngaysinh" value="<?= htmlspecialchars($ngay_sinh_val) ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Địa chỉ thường trú</label>
                <textarea class="form-control fs-6" name="diachi" rows="3" placeholder="Nhập địa chỉ nhà hiện tại..."><?= htmlspecialchars($profile['diachi'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="text-end mt-4">
            <button type="submit" class="btn btn-submit shadow-sm px-4">
                <i class="fas fa-save me-1"></i> Lưu thay đổi hồ sơ
            </button>
        </div>
    </form>
</div>