<?php
// Đường dẫn đúng chuẩn Webluyenthi
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
?>

<style>
.avatar-text-lg {
    width: 130px; height: 130px; border-radius: 50%;
    background-color: #4e73df; color: white; font-weight: bold;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 50px; text-transform: uppercase; border: 2px solid #ddd;
    box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
}
</style>

<div class="container-fluid pb-5">
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-2">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Quản lý Học viên</h1>
    </div>

    <div class="card shadow mb-4" style="border-radius: 12px; border: none;">
        <div class="card-header bg-primary text-white py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-user-plus mr-2"></i>Thêm học viên mới</h6>
        </div>
        
        <div class="card-body p-4 p-md-5">
            <form id="formHocVien" method="post" action="hocvien_add.php" enctype="multipart/form-data" onsubmit="return validateForm()">
                
                <div class="form-group row justify-content-center text-center mb-4">
                    <div class="col-md-4">
                        <label class="font-weight-bold text-dark small text-uppercase d-block mb-2">
                            <i class="fas fa-image mr-1 text-muted"></i> Ảnh đại diện học viên
                        </label>
                        <div class="position-relative d-inline-block">
                            <div id="avatar_container">
                                <div id="avatar_letter" class="avatar-text-lg">?</div>
                            </div>
                        </div>
                        <div class="custom-file mt-2" style="max-width: 250px; margin: 0 auto;">
                            <input type="file" class="custom-file-input" id="avatar" name="avatar" accept="image/*" onchange="previewImage(this)">
                            <label class="custom-file-label text-left small" for="avatar" id="avatar_label" style="border-radius: 6px;">Chọn ảnh đại diện...</label>
                        </div>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_avatar"></small>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-user mr-1 text-muted"></i> Tên học viên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Nhập họ và tên học viên..." style="border-radius: 6px;" oninput="updateAvatarLetter()" required>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-calendar-alt mr-1 text-muted"></i> Ngày tháng năm sinh <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="ngaysinh" name="ngaysinh" style="border-radius: 6px;" required>
                    </div>
                </div>
                
                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-phone mr-1 text-muted"></i> Số điện thoại <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="sdt" name="sdt" placeholder="Nhập số điện thoại liên hệ..." style="border-radius: 6px;" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_sdt"></small>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-envelope mr-1 text-muted"></i> Địa chỉ Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Nhập email học viên (VD: name@gmail.com)..." style="border-radius: 6px;" required>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_email"></small>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-map-marker-alt mr-1 text-muted"></i> Địa chỉ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="diachi" name="diachi" placeholder="Nhập địa chỉ tạm trú/thường trú..." style="border-radius: 6px;" required>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-graduation-cap mr-1 text-muted"></i> Loại học viên <span class="text-danger">*</span></label>
                        <select class="form-control" name="loaihocvien_id" style="border-radius: 6px;" required>
                            <option value="">-- Chọn loại học viên --</option>
                            <?php
                            require('C:/xampp/htdocs/Webluyenthi/db/connect.php');
                            $sql_str = "SELECT * FROM loaihocvien ORDER BY id";
                            $result = mysqli_query($conn, $sql_str);
                            if($result) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-toggle-on mr-1 text-muted"></i> Trạng thái học tập <span class="text-danger">*</span></label>
                        <select class="form-control" name="status" style="border-radius: 6px;" required>
                            <option value="Đang học" selected>Đang học</option>
                            <option value="Bảo lưu">Bảo lưu</option>
                            <option value="Đã tốt nghiệp">Đã tốt nghiệp</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-credit-card mr-1 text-muted"></i> Trạng thái học phí <span class="text-danger">*</span></label>
                        <select class="form-control" name="hocphi_id" style="border-radius: 6px;" required>
                            <option value="">-- Chọn trạng thái học phí --</option>
                            <?php
                            $sql_hp = "SELECT * FROM hocphi WHERE status = 1 ORDER BY id";
                            $result_hp = mysqli_query($conn, $sql_hp);
                            if($result_hp) {
                                while ($row_hp = mysqli_fetch_assoc($result_hp)) {
                                    $selected = ($row_hp['id'] == 1) ? 'selected' : '';
                                    echo '<option value="' . $row_hp['id'] . '" ' . $selected . '>' . $row_hp['name'] . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-lock mr-1 text-muted"></i> Mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Nhập mật khẩu tài khoản học viên..." style="border-radius: 6px;" required>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_password"></small>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-key mr-1 text-muted"></i> Xác nhận lại mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="pass2" name="pass2" placeholder="Xác nhận chính xác mật khẩu..." style="border-radius: 6px;" required>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_pass2"></small>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold shadow-sm mr-2" style="border-radius: 6px;">
                        <i class="fas fa-save mr-1"></i> Tạo học viên mới
                    </button>
                    <a href="hocvien.php" class="btn btn-secondary px-4 py-2 font-weight-bold shadow-sm" style="border-radius: 6px;">
                        <i class="fas fa-arrow-left mr-1"></i> Trở về
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Hàm xử lý cắt chuỗi lấy chữ cái đầu tiên của Tên chính làm đại diện
function updateAvatarLetter() {
    const avatarInput = document.getElementById('avatar');
    if (avatarInput.files && avatarInput.files[0]) return; 

    const nameValue = document.getElementById('name').value.trim();
    const container = document.getElementById('avatar_container');
    
    if (nameValue === "") {
        container.innerHTML = `<div id="avatar_letter" class="avatar-text-lg">?</div>`;
        return;
    }

    const words = nameValue.split(/\s+/);
    const lastWord = words[words.length - 1];
    const firstLetter = lastWord.charAt(0).toUpperCase();
    
    container.innerHTML = `<div id="avatar_letter" class="avatar-text-lg">${firstLetter}</div>`;
}

// Hàm đọc file ảnh Client-side, hiển thị preview lập tức
function previewImage(input) {
    const container = document.getElementById('avatar_container');
    const label = document.getElementById('avatar_label');
    const err = document.getElementById('error_avatar');
    
    err.innerText = "";

    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        if (file.size > 2 * 1024 * 1024) {
            err.innerText = "Kích thước ảnh quá lớn (Tối đa 2MB)";
            input.value = ""; 
            label.innerText = "Chọn ảnh đại diện...";
            updateAvatarLetter(); 
            return;
        }

        label.innerText = file.name;

        const reader = new FileReader();
        reader.onload = function(e) {
            container.innerHTML = `<img id="avatar_preview" src="${e.target.result}" 
                                         class="rounded-circle border shadow-sm" 
                                         style="width: 130px; height: 130px; object-fit: cover;">`;
        }
        reader.readAsDataURL(file);
    } else {
        label.innerText = "Chọn ảnh đại diện...";
        updateAvatarLetter();
    }
}

// Kiểm tra logic toàn form trước khi submit
function validateForm() {
    const pass = document.getElementById('password').value;
    const pass2 = document.getElementById('pass2').value;
    const sdt = document.getElementById('sdt').value.trim();
    const email = document.getElementById('email').value.trim();
    
    const errorPass = document.getElementById('error_password');
    const errorPass2 = document.getElementById('error_pass2');
    const errorSdt = document.getElementById('error_sdt');
    const errorEmail = document.getElementById('error_email');
    
    // Reset toàn bộ thông báo lỗi cũ
    errorPass.innerText = "";
    errorPass2.innerText = "";
    errorSdt.innerText = "";
    errorEmail.innerText = "";
    
    let isValid = true;

    // 1. Kiểm tra định dạng số điện thoại Việt Nam
    if (!/^0[0-9]{9}$/.test(sdt)) {
        errorSdt.innerText = "Số điện thoại không hợp lệ! Phải bắt đầu bằng số 0 và đúng 10 chữ số.";
        document.getElementById('sdt').focus();
        isValid = false;
    }
    
    // 2. Kiểm tra định dạng Email chuẩn Client-side
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        errorEmail.innerText = "Định dạng địa chỉ Email không chính xác!";
        if (isValid) document.getElementById('email').focus();
        isValid = false;
    }
    
    // 3. Bẫy lỗi mật khẩu chính: Độ dài tối thiểu 6 ký tự
    if (pass.length < 6) {
        errorPass.innerText = "Mật khẩu học viên phải chứa ít nhất từ 6 ký tự trở lên!";
        if (isValid) document.getElementById('password').focus();
        isValid = false;
    } 
    // 4. Bẫy lỗi mật khẩu chính: Bắt buộc kết hợp chữ và số
    else if (!/[a-zA-Z]/.test(pass) || !/[0-9]/.test(pass)) {
        errorPass.innerText = "Mật khẩu yếu! Vui lòng kết hợp cả ký tự chữ và ký tự số.";
        if (isValid) document.getElementById('password').focus();
        isValid = false;
    }
    
    // 5. Kiểm tra trùng khớp mật khẩu nhập lại
    if (pass !== pass2) {
        errorPass2.innerText = "Xác nhận mật khẩu không chính xác! Vui lòng kiểm tra lại.";
        if (isValid) document.getElementById('pass2').focus();
        isValid = false;
    }
    
    return isValid;
}
</script>

<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
?>