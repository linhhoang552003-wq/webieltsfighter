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
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Quản lý Thành viên</h1>
    </div>

    <div class="card shadow mb-4" style="border-radius: 12px; border: none;">
        <div class="card-header bg-primary text-white py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-user-plus mr-2"></i>Thêm người dùng mới</h6>
        </div>
        
        <div class="card-body p-4 p-md-5">
            <form method="post" action="nguoidung_add.php" enctype="multipart/form-data" onsubmit="return validateForm()">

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
                            <label class="custom-file-label text-left small" for="avatar" id="avatar_label" style="border-radius: 6px;">Chọn ảnh...</label>
                        </div>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_avatar"></small>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-user mr-1 text-muted"></i> Tên người dùng <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Nhập họ và tên..." style="border-radius: 6px;" oninput="updateAvatarLetter()">
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_name"></small>
                    </div>

                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-calendar-alt mr-1 text-muted"></i> Ngày sinh <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="ngaysinh" name="ngaysinh" style="border-radius: 6px;">
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_ngaysinh"></small>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-phone mr-1 text-muted"></i> Số điện thoại <span class="text-danger">*</span></label>
                        <input type="text" class="form-control"
                               id="phone"
                               name="phone"
                               maxlength="10"
                               placeholder="Ví dụ: 0912345678..."
                               style="border-radius: 6px;"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_phone"></small>
                    </div>

                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-envelope mr-1 text-muted"></i> Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="example@gmail.com" style="border-radius: 6px;">
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_email"></small>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-12">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-map-marker-alt mr-1 text-muted"></i> Địa chỉ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="diachi" name="diachi" placeholder="Số nhà, tên đường, tỉnh thành..." style="border-radius: 6px;">
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_diachi"></small>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-user-shield mr-1 text-muted"></i> Vai trò hệ thống <span class="text-danger">*</span></label>
                        <select class="form-control" id="role" name="role" onchange="toggleLecturerType()" style="border-radius: 6px;">
                            <option value="">-- Chọn vai trò --</option>
                            <option value="1">Admin</option>
                            <option value="2">Giảng viên</option>
                            <option value="3">Nhân viên</option> 
                        </select>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_role"></small>
                    </div>
                </div>

                <div class="form-group row" id="lecturer_type_container" style="display:none;">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-graduation-cap mr-1 text-muted"></i> Chuyên môn giảng viên <span class="text-danger">*</span></label>
                        <select class="form-control" id="loaigiangvien_id" name="loaigiangvien_id" style="border-radius: 6px;">
                            <option value="">-- Chọn chuyên môn --</option>
                            <?php
                            require('C:/xampp/htdocs/Webluyenthi/db/connect.php');
                            $sql = "SELECT * FROM loaigiangvien";
                            $res = mysqli_query($conn, $sql);
                            while($r = mysqli_fetch_assoc($res)){
                                echo "<option value='{$r['id']}'>{$r['name']}</option>";
                            }
                            ?>
                        </select>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_loaigiangvien"></small>
                    </div>

                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-toggle-on mr-1 text-muted"></i> Trạng thái hoạt động</label>
                        <select class="form-control" name="status" style="border-radius: 6px;">
                            <option value="Hoạt động">Hoạt động</option>
                            <option value="Tạm khóa">Tạm khóa</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row" id="normal_status_container">
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-toggle-on mr-1 text-muted"></i> Trạng thái hoạt động</label>
                        <select class="form-control" name="status_normal" style="border-radius: 6px;">
                            <option value="Hoạt động">Hoạt động</option>
                            <option value="Tạm khóa">Tạm khóa</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-lock mr-1 text-muted"></i> Mật khẩu truy cập <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="pass1" name="pass1" placeholder="Nhập mật khẩu..." style="border-radius: 6px;">
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_pass"></small>
                    </div>

                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-key mr-1 text-muted"></i> Xác nhận mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="pass2" name="pass2" placeholder="Nhập lại mật khẩu..." style="border-radius: 6px;">
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_pass2"></small>
                    </div>
                </div>

                <hr class="my-4">

                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold shadow-sm mr-2" style="border-radius: 6px;">
                        <i class="fas fa-save mr-1"></i> Lưu người dùng
                    </button>
                    <a href="nguoidung.php" class="btn btn-secondary px-4 py-2 font-weight-bold shadow-sm" style="border-radius: 6px;">
                        <i class="fas fa-arrow-left mr-1"></i> Quay lại
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
function updateAvatarLetter() {
    const avatarInput = document.getElementById('avatar');
    if ((avatarInput.files && avatarInput.files[0])) return;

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
            label.innerText = "Chọn ảnh...";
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
        updateAvatarLetter();
    }
}

document.addEventListener("DOMContentLoaded", function() {
    let today = new Date();
    let maxYear = today.getFullYear() - 18;
    let month = String(today.getMonth() + 1).padStart(2, '0');
    let day = String(today.getDate()).padStart(2, '0');
    
    let maxDateString = `${maxYear}-${month}-${day}`;
    document.getElementById('ngaysinh').setAttribute('max', maxDateString);
});

function toggleLecturerType() {
    const role = document.getElementById('role').value;
    const lec = document.getElementById('lecturer_type_container');
    const normal = document.getElementById('normal_status_container');

    if (role === "2") {
        lec.style.display = "flex";
        normal.style.display = "none";
    } else {
        lec.style.display = "none";
        normal.style.display = "flex";
    }
}

function validateForm() {
    let ok = true;

    document.querySelectorAll("small.text-danger").forEach(e => e.innerText = "");

    let name = document.getElementById('name').value.trim();
    let phone = document.getElementById('phone').value.trim();
    let email = document.getElementById('email').value.trim();
    let role = document.getElementById('role').value;
    let ngaysinh = document.getElementById('ngaysinh').value;
    let pass1 = document.getElementById('pass1').value;
    let pass2 = document.getElementById('pass2').value;
    let diachi = document.getElementById('diachi').value.trim();

    if (name === "") {
        document.getElementById('error_name').innerText = "Vui lòng nhập tên người dùng";
        ok = false;
    }

    if (ngaysinh === "") {
        document.getElementById('error_ngaysinh').innerText = "Vui lòng chọn ngày sinh hợp lệ";
        ok = false;
    } else {
        let birthDate = new Date(ngaysinh);
        let today = new Date();
        
        let age = today.getFullYear() - birthDate.getFullYear();
        let monthDiff = today.getMonth() - birthDate.getMonth();
        let dayDiff = today.getDate() - birthDate.getDate();

        if (monthDiff < 0 || (monthDiff === 0 && dayDiff < 0)) {
            age--;
        }

        if (age < 18) {
            document.getElementById('error_ngaysinh').innerText = "Người dùng này chưa đủ 18 tuổi (Yêu cầu đủ 18 tuổi)";
            ok = false;
        }
    }

    if (phone === "") {
        document.getElementById('error_phone').innerText = "Vui lòng nhập số điện thoại liên hệ";
        ok = false;
    } else if (!/^[0-9]+$/.test(phone)) {
        document.getElementById('error_phone').innerText = "Số điện thoại chỉ được chứa ký tự số";
        ok = false;
    } else if (phone.length !== 10) {
        document.getElementById('error_phone').innerText = "Số điện thoại bắt buộc phải đủ 10 chữ số";
        ok = false;
    }

    if (email === "") {
        document.getElementById('error_email').innerText = "Vui lòng nhập tài khoản email";
        ok = false;
    }

    if (diachi === "") {
        document.getElementById('error_diachi').innerText = "Vui lòng nhập địa chỉ cư trú";
        ok = false;
    }

    if (role === "") {
        document.getElementById('error_role').innerText = "Vui lòng phân loại vai trò hệ thống";
        ok = false;
    }

    // ==================== ĐÃ BỔ SUNG: BẪY LỖI MẬT KHẨU CHI TIẾT ====================
    if (pass1 === "") {
        document.getElementById('error_pass').innerText = "Vui lòng thiết lập mật khẩu truy cập";
        ok = false;
    } else if (pass1.length < 6) {
        document.getElementById('error_pass').innerText = "Mật khẩu phải có độ dài tối thiểu từ 6 ký tự trở lên";
        ok = false;
    } else if (!/[a-zA-Z]/.test(pass1) || !/[0-9]/.test(pass1)) {
        document.getElementById('error_pass').innerText = "Mật khẩu phải bao gồm cả chữ cái và chữ số để đảm bảo bảo mật";
        ok = false;
    }

    if (pass2 === "") {
        document.getElementById('error_pass2').innerText = "Vui lòng nhập lại mật khẩu xác nhận";
        ok = false;
    }

    if (pass1 !== "" && pass2 !== "" && pass1 !== pass2) {
        document.getElementById('error_pass2').innerText = "Xác nhận mật khẩu không khớp với mật khẩu đã nhập";
        ok = false;
    }
    // ============================================================================

    if (role === "2") {
        let loai = document.getElementById('loaigiangvien_id').value;
        if (loai === "") {
            document.getElementById('error_loaigiangvien').innerText = "Vui lòng chọn chuyên môn giảng dạy";
            ok = false;
        }
    }

    return ok;
}
</script>

<?php 
require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); 
?>