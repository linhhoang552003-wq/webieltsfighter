<?php
require_once('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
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
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Quản lý Giảng viên</h1>
    </div>

    <div class="card shadow mb-4" style="border-radius: 12px; border: none;">
        <div class="card-header bg-primary text-white py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-user-tie mr-2"></i>Thêm giảng viên mới</h6>
        </div>
        
        <div class="card-body p-4 p-md-5">
            <form id="formGiangVien" method="post" action="giangvien_add.php" enctype="multipart/form-data" onsubmit="return validateForm()">
                
                <div class="form-group row justify-content-center text-center mb-4">
                    <div class="col-md-4">
                        <label class="font-weight-bold text-dark small text-uppercase d-block mb-2">
                            <i class="fas fa-image mr-1 text-muted"></i> Ảnh đại diện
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
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-user mr-1 text-muted"></i> Tên giảng viên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Nhập họ và tên giảng viên..." style="border-radius: 6px;" oninput="updateAvatarLetter()" required>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-calendar-alt mr-1 text-muted"></i> Ngày tháng năm sinh <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="ngaysinh" style="border-radius: 6px;" required>
                    </div>
                </div>  
                
                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-phone mr-1 text-muted"></i> Số điện thoại <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="phone" placeholder="Nhập số điện thoại liên hệ..." style="border-radius: 6px;" maxlength="10" pattern="0[0-9]{9}" title="Số điện thoại phải bắt đầu bằng số 0 và có đúng 10 chữ số." oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-envelope mr-1 text-muted"></i> Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" placeholder="Nhập địa chỉ thư điện tử..." style="border-radius: 6px;" required>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-12">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-map-marker-alt mr-1 text-muted"></i> Địa chỉ hiện tại <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="diachi" placeholder="Số nhà, tên đường, khu vực cư trú..." style="border-radius: 6px;" required>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-graduation-cap mr-1 text-muted"></i> Chuyên môn giảng viên <span class="text-danger">*</span></label>
                        <select class="form-control" name="loaigiangvien_id" style="border-radius: 6px;" required>
                            <option value="">-- Chọn chuyên môn --</option>
                            <?php
                            require('C:/xampp/htdocs/Webluyenthi/db/connect.php');
                            $sql_str = "SELECT * FROM loaigiangvien ORDER BY id";
                            $result = mysqli_query($conn, $sql_str);
                            if($result) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-toggle-on mr-1 text-muted"></i> Trạng thái hoạt động <span class="text-danger">*</span></label>
                        <select class="form-control" name="status" style="border-radius: 6px;" required>
                            <option value="Hoạt động" selected>Hoạt động</option>
                            <option value="Tạm khóa">Tạm khóa</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-lock mr-1 text-muted"></i> Mật khẩu truy cập <span class="text-danger">?</span></label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Nhập mật khẩu cho giảng viên..." style="border-radius: 6px;" required>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_password"></small>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-key mr-1 text-muted"></i> Xác nhận mật khẩu <span class="text-danger">?</span></label>
                        <input type="password" class="form-control" id="pass2" name="pass2" placeholder="Nhập lại chính xác mật khẩu..." style="border-radius: 6px;" required>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_pass2"></small>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold shadow-sm mr-2" style="border-radius: 6px;">
                        <i class="fas fa-save mr-1"></i> Lưu giảng viên
                    </button>
                    <a href="giangvien.php" class="btn btn-secondary px-4 py-2 font-weight-bold shadow-sm" style="border-radius: 6px;">
                        <i class="fas fa-arrow-left mr-1"></i> Trở về
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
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

// Hàm kiểm tra tính hợp lệ dữ liệu khi Submit form
function validateForm() {
    const pass = document.getElementById('password').value;
    const pass2 = document.getElementById('pass2').value;
    const errorPass = document.getElementById('error_password');
    const errorPass2 = document.getElementById('error_pass2');
    
    // Reset thông báo lỗi cũ
    errorPass.innerText = "";
    errorPass2.innerText = "";
    
    let isOk = true;
    
    // 1. Kiểm tra độ dài mật khẩu chính
    if (pass.length < 6) {
        errorPass.innerText = "Mật khẩu phải chứa ít nhất từ 6 ký tự trở lên!";
        document.getElementById('password').focus();
        isOk = false;
    } 
    // 2. Bắt buộc chứa cả chữ và số (Tăng cường bảo mật bảo mật)
    else if (!/[a-zA-Z]/.test(pass) || !/[0-9]/.test(pass)) {
        errorPass.innerText = "Mật khẩu yếu! Vui lòng kết hợp cả ký tự chữ và ký tự số.";
        document.getElementById('password').focus();
        isOk = false;
    }
    
    // 3. Kiểm tra trùng khớp mật khẩu xác nhận
    if (pass !== pass2) {
        errorPass2.innerText = "Xác nhận mật khẩu không chính xác! Vui lòng kiểm tra lại.";
        if (isOk) { // Chỉ focus ô pass2 nếu ô mật khẩu chính đã chuẩn định dạng
            document.getElementById('pass2').focus();
        }
        isOk = false;
    }
    
    return isOk;
}
</script>

<?php 
require_once('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); 
?>