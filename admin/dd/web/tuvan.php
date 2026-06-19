<?php 
if (session_status() == PHP_SESSION_NONE) { session_start(); }
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

// --- ĐÓN DỮ LIỆU ĐƯỢC ĐẨY TỪ TRANG KẾT QUẢ QUA METHOD POST ---
$post_fullname = isset($_POST['ho_ten']) ? trim($_POST['ho_ten']) : '';
$post_phone    = isset($_POST['so_dien_thoai']) ? trim($_POST['so_dien_thoai']) : '';

// Thiết lập giá trị mặc định cho ô Họ tên (Ưu tiên dữ liệu đẩy sang -> rồi đến Session)
$default_name = !empty($post_fullname) ? $post_fullname : (isset($_SESSION['student_name']) ? $_SESSION['student_name'] : '');

// Thiết lập giá trị mặc định cho ô Số điện thoại (Ưu tiên dữ liệu đẩy sang)
$default_phone = !empty($post_phone) ? $post_phone : '';
// ------------------------------------------------------------

// TRUY VẤN LẤY KHÓA HỌC SẮP MỞ TỪ BẢNG KHOAHOC
$sql_kh = "SELECT id, name, khaigiang, lich_hoc FROM khoahoc ORDER BY khaigiang ASC";
$res_kh = mysqli_query($conn, $sql_kh);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tư vấn lộ trình chuyên sâu - IELTS Fighter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="webstyle.css">
    
    <style>
        :root {
            --brand-color: #e1251b;
            --brand-hover: #c11c13;
            --text-dark: #0f172a;
            --bg-light: #f8fafc;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--bg-light);
            color: #334155;
        }

        .consult-bg {
            background: linear-gradient(135deg, #fff 0%, #f1f5f9 100%);
            position: relative;
        }

        .text-brand {
            color: var(--brand-color) !important;
        }

        .btn-brand {
            background-color: var(--brand-color);
            color: #fff;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(225, 37, 27, 0.3);
        }

        .btn-brand:hover, .btn-brand:focus {
            background-color: var(--brand-hover);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(225, 37, 27, 0.4);
        }

        /* Thẻ liên hệ bên trái */
        .contact-info-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: #fff;
        }

        .contact-info-card:hover {
            transform: translateX(5px);
            border-color: rgba(225, 37, 27, 0.3);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05) !important;
        }

        .icon-box {
            width: 54px;
            height: 54px;
            background: rgba(225, 37, 27, 0.06);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .contact-info-card:hover .icon-box {
            background: var(--brand-color);
            color: #fff !important;
        }

        /* Form thiết kế mới */
        .form-card {
            border: 1px solid rgba(15, 23, 42, 0.06);
            background: #fff;
        }

        .form-group-icon {
            position: relative;
        }

        .form-group-icon i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .form-control-custom {
            padding-left: 46px !important;
            height: 50px;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .form-control-custom:focus {
            border-color: var(--brand-color);
            box-shadow: 0 0 0 4px rgba(225, 37, 27, 0.1);
            color: var(--text-dark);
        }

        .form-control-custom:focus + i {
            color: var(--brand-color);
        }

        .form-label-custom {
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            color: #64748b;
            margin-bottom: 6px;
        }

        /* Quản lý lỗi Realtime */
        .field-error {
            display: none;
            color: var(--brand-color);
            font-size: 0.82rem;
            margin-top: 5px;
            font-weight: 500;
            animation: fadeIn 0.3s ease;
        }

        .input-invalid {
            border-color: var(--brand-color) !important;
            background-color: rgba(225, 37, 27, 0.02);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-3px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <?php include('header_hocvien.php'); ?>

    <section class="py-5 consult-bg">
        <div class="container py-4">
            <div class="row g-5 align-items-center">

                <div class="col-lg-5">
                    <span class="badge bg-danger bg-opacity-10 text-brand px-3 py-2 rounded-pill fw-bold mb-3 small">MỤC TIÊU IELTS CAO CẤP</span>
                    <h2 class="fw-800 text-dark mb-3" style="font-size: 2.3rem; line-height: 1.3;">
                        NHẬN TƯ VẤN <br><span class="text-brand">LỘ TRÌNH CÁ NHÂN HÓA</span>
                    </h2>
                    <p class="text-muted mb-4 pb-2" style="font-size: 1.05rem; line-height: 1.6;">
                        Để lại thông tin, đội ngũ chuyên gia học thuật của <strong>IELTS Fighter</strong> sẽ liên hệ trực tiếp để đánh giá trình độ và xây dựng lộ trình học tinh gọn nhất cho bạn hoàn toàn miễn phí.
                    </p>

                    <div class="card contact-info-card shadow-sm p-3 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box me-3 fs-4 text-brand"><i class="fas fa-phone-alt"></i></div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Hotline hỗ trợ 24/7</h6>
                                <p class="mb-0 text-muted small fw-600">0903 411 666</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card contact-info-card shadow-sm p-3 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box me-3 fs-4 text-brand"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Cơ sở Hải Phòng</h6>
                                <p class="mb-0 text-muted small">428 Lạch Tray, Ngô Quyền, Hải Phòng</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card contact-info-card shadow-sm p-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box me-3 fs-4 text-brand"><i class="fas fa-envelope"></i></div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Email Học Thuật</h6>
                                <p class="mb-0 text-muted small">chienbinh@ielts-fighter.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card form-card border-0 shadow-lg rounded-4 p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h4 class="fw-bold text-dark mb-1">ĐĂNG KÝ FORM TƯ VẤN</h4>
                            <p class="text-muted small">Chỉ mất 30 giây điền thông tin để thay đổi lộ trình IELTS của bạn</p>
                        </div>

                        <form action="tuvan_xuly.php" method="POST" id="formTuvan" novalidate autocomplete="off">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label form-label-custom fw-bold">HỌ VÀ TÊN <span class="text-danger">*</span></label>
                                    <div class="form-group-icon">
                                        <input type="text" name="fullname" id="fullname"
                                               class="form-control form-control-custom"
                                               placeholder="Nguyễn Văn A"
                                               value="<?= htmlspecialchars($default_name) ?>">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="field-error" id="err-fullname">⚠ Vui lòng nhập họ và tên của bạn.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label form-label-custom fw-bold">SỐ ĐIỆN THOẠI <span class="text-danger">*</span></label>
                                    <div class="form-group-icon">
                                        <input type="tel" name="phone" id="phone"
                                               class="form-control form-control-custom"
                                               placeholder="0901234567"
                                               inputmode="numeric"
                                               value="<?= htmlspecialchars($default_phone) ?>">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="field-error" id="err-phone"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label form-label-custom fw-bold">MỤC TIÊU BAND ĐIỂM</label>
                                    <div class="form-group-icon">
                                        <select name="target" id="target" class="form-select form-control-custom">
                                            <option value="4.5-5.5">Mục tiêu 4.5 - 5.5 IELTS</option>
                                            <option value="6.0-6.5">Mục tiêu 6.0 - 6.5 IELTS</option>
                                            <option value="7.0+">Mục tiêu 7.0+ IELTS</option>
                                            <option value="khac">Tư vấn khóa học khác</option>
                                        </select>
                                        <i class="fas fa-bullseye"></i>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label form-label-custom fw-bold">KHÓA HỌC QUAN TÂM</label>
                                    <div class="form-group-icon">
                                        <select name="khoa_hoc_sap_mo" id="khoa_hoc_sap_mo" class="form-select form-control-custom">
                                            <option value="">-- Chưa xác định cụ thể --</option>
                                            <?php 
                                            $khoa_tu_url = isset($_GET['khoa']) ? $_GET['khoa'] : '';

                                            if ($res_kh && mysqli_num_rows($res_kh) > 0) {
                                                while ($kh = mysqli_fetch_assoc($res_kh)) {
                                                    $ngay_kg = !empty($kh['khaigiang']) 
                                                        ? date('d/m/Y', strtotime($kh['khaigiang'])) 
                                                        : 'Đang cập nhật';
                                                    $label = htmlspecialchars($kh['name']) . ' (Khai giảng: ' . $ngay_kg . ')';
                                                    $selected = ($khoa_tu_url == $kh['name']) ? 'selected' : '';

                                                    echo '<option value="' . htmlspecialchars($kh['name']) . '" '.$selected.'>' . $label . '</option>';
                                                }
                                            } else {
                                                echo '<option value="" disabled>Chưa có khóa học nào</option>';
                                            }
                                            ?>
                                        </select>
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label form-label-custom fw-bold">GHI CHÚ THÊM (NẾU CÓ)</label>
                                    <textarea name="message" class="form-control rounded-3" rows="3" style="font-size: 0.95rem;"
                                              placeholder="Chia sẻ thêm về mục tiêu mong muốn hoặc thời gian bạn có thể học..."></textarea>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" name="btnGuiTuVan" class="btn btn-brand w-100 py-3 fw-bold rounded-3 text-uppercase">
                                        GỬI YÊU CẦU TƯ VẤN NGAY <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                    <p class="text-center small text-muted mt-3 mb-0" style="font-size: 0.78rem;">
                                        <i class="fas fa-shield-alt me-1 text-success"></i> Thông tin cá nhân của bạn được bảo mật tuyệt đối an toàn.
                                    </p>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="py-4 bg-white border-top text-center">
        <p class="text-muted mb-0 small">&copy; 2026 IELTS Fighter - Chạm tới ước mơ của bạn.</p>
    </footer>

    <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header bg-light border-bottom-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-clipboard-check text-success me-2"></i>Xác nhận thông tin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 pt-2">
                    <p class="text-muted small mb-3">Vui lòng rà soát lại thông tin liên lạc chính xác để chuyên viên hỗ trợ kịp thời:</p>
                    <ul class="list-group list-group-flush mb-2">
                        <li class="list-group-item px-0 py-2 border-light d-flex justify-content-between"><strong class="text-secondary">Họ và tên:</strong> <span id="reviewName" class="text-dark fw-bold"></span></li>
                        <li class="list-group-item px-0 py-2 border-light d-flex justify-content-between"><strong class="text-secondary">Số điện thoại:</strong> <span id="reviewPhone" class="text-danger fw-bold"></span></li>
                        <li class="list-group-item px-0 py-2 border-light d-flex justify-content-between"><strong class="text-secondary">Mục tiêu:</strong> <span id="reviewTarget" class="text-dark"></span></li>
                        <li class="list-group-item px-0 py-2 border-light d-flex justify-content-between align-items-center"><strong class="text-secondary me-2">Khóa học:</strong> <span id="reviewCourse" class="text-dark text-end fw-500 style-course-text" style="max-width: 70%;"></span></li>
                    </ul>
                </div>
                <div class="modal-footer border-top-0 d-flex gap-2 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-3 px-4 flex-grow-1" data-bs-dismiss="modal">Chỉnh sửa lại</button>
                    <button type="button" class="btn btn-brand rounded-3 px-4 flex-grow-1 fw-bold" id="btnRealSubmit">Xác nhận gửi <i class="fas fa-paper-plane ms-1"></i></button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // Ép người dùng chỉ được gõ số vào input
    document.getElementById('phone').addEventListener('keypress', function(e) {
        if (!/[0-9]/.test(e.key)) e.preventDefault();
    });

    // Xử lý copy/paste chỉ giữ lại số
    document.getElementById('phone').addEventListener('paste', function(e) {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text');
        this.value = text.replace(/\D/g, ''); 
    });

    function showError(fieldId, errId, msg) {
        document.getElementById(errId).textContent = '⚠ ' + msg;
        document.getElementById(errId).style.display = 'block';
        document.getElementById(fieldId).classList.add('input-invalid');
    }
    
    function clearError(fieldId, errId) {
        document.getElementById(errId).style.display = 'none';
        document.getElementById(fieldId).classList.remove('input-invalid');
    }

    document.getElementById('fullname').addEventListener('input', function() {
        clearError('fullname', 'err-fullname');
    });
    document.getElementById('phone').addEventListener('input', function() {
        clearError('phone', 'err-phone');
    });

    document.getElementById('formTuvan').addEventListener('submit', function(e) {
        e.preventDefault(); 
        let valid = true;

        const fullname = document.getElementById('fullname').value.trim();
        const phone    = document.getElementById('phone').value.trim();
        const target   = document.querySelector('select[name="target"] option:checked').text;
        const course   = document.getElementById('khoa_hoc_sap_mo').value;

        if (fullname === '') {
            showError('fullname', 'err-fullname', 'Vui lòng nhập họ và tên.');
            valid = false;
        }

        if (phone === '') {
            showError('phone', 'err-phone', 'Vui lòng nhập số điện thoại.');
            valid = false;
        } else if (!phone.startsWith('0')) {
            showError('phone', 'err-phone', 'Số điện thoại bắt buộc phải bắt đầu bằng số 0.');
            valid = false;
        } else if (phone.length < 10) {
            showError('phone', 'err-phone', 'Số điện thoại phải đủ 10 số (hiện đang có ' + phone.length + ' số).');
            valid = false;
        } else if (phone.length > 10) {
            showError('phone', 'err-phone', 'Số điện thoại chỉ được phép có đúng 10 số.');
            valid = false;
        } else if (!/^0[0-9]{9}$/.test(phone)) {
            showError('phone', 'err-phone', 'Số điện thoại không hợp lệ.');
            valid = false;
        }

        if (!valid) {
            document.querySelector('.input-invalid').scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            document.getElementById('reviewName').innerText = fullname;
            document.getElementById('reviewPhone').innerText = phone;
            document.getElementById('reviewTarget').innerText = target;
            document.getElementById('reviewCourse').innerText = course !== '' ? course : 'Chưa xác định';
            
            var myModal = new bootstrap.Modal(document.getElementById('confirmModal'));
            myModal.show();
        }
    });

    document.getElementById('btnRealSubmit').addEventListener('click', function() {
        this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Đang xử lý...';
        this.disabled = true;
        
        var hiddenInput = document.createElement("input");
        hiddenInput.setAttribute("type", "hidden");
        hiddenInput.setAttribute("name", "btnGuiTuVan");
        hiddenInput.setAttribute("value", "true");
        document.getElementById('formTuvan').appendChild(hiddenInput);

        document.getElementById('formTuvan').submit();
    });
    </script>
</body>
</html>