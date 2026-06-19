<div class="card main-card p-4 p-md-5">
    <h5 class="fw-bold text-dark mb-4"><i class="fas fa-shield-alt text-purple me-2"></i>THIẾT LẬP MẬT KHẨU BẢO MẬT</h5>
    
    <form id="form_change_password">
        <div class="mb-3">
            <label class="form-label">Mật khẩu hiện tại <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-white text-muted"><i class="fas fa-lock"></i></span>
                <input type="password" class="form-control form-control-lg fs-6" id="old_password" name="old_password" placeholder="Nhập mật khẩu cũ của bạn" required>
                <button class="btn btn-outline-secondary btn-toggle-password" type="button" data-target="old_password">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Mật khẩu mới <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-white text-muted"><i class="fas fa-key"></i></span>
                <input type="password" class="form-control form-control-lg fs-6" id="new_password" name="new_password" placeholder="Tối thiểu 6 ký tự bảo mật" required>
                <button class="btn btn-outline-secondary btn-toggle-password" type="button" data-target="new_password">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Xác nhận lại mật khẩu mới <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-white text-muted"><i class="fas fa-check-double"></i></span>
                <input type="password" class="form-control form-control-lg fs-6" id="confirm_password" placeholder="Nhập lại mật khẩu mới giống phía trên" required>
                <button class="btn btn-outline-secondary btn-toggle-password" type="button" data-target="confirm_password">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-dark rounded-pill shadow-sm px-4 py-2">
                <i class="fas fa-key me-1"></i> Khởi tạo mật khẩu mới
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const toggleButtons = document.querySelectorAll('.btn-toggle-password');
    
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Xác định ô input mục tiêu dựa trên thuộc tính data-target
            const targetId = this.getAttribute('data-target');
            const passwordInput = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
});
</script>