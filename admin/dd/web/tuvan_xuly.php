<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// Kết nối database
require($_SERVER['DOCUMENT_ROOT'] . '/Webluyenthi/db/connect.php'); 

if (isset($_POST['btnGuiTuVan'])) {
    $fullname        = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $phone           = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $target          = mysqli_real_escape_string($conn, $_POST['target']);
    $message         = mysqli_real_escape_string($conn, trim($_POST['message']));
    $khoa_hoc_sap_mo = isset($_POST['khoa_hoc_sap_mo']) ? mysqli_real_escape_string($conn, trim($_POST['khoa_hoc_sap_mo'])) : '';

    // Validate lại phía server phòng bypass JS
    if (empty($fullname)) {
        echo "<script>alert('Vui lòng nhập họ và tên.'); window.history.back();</script>";
        exit;
    }
    if (!preg_match('/^0[0-9]{9}$/', $phone)) {
        echo "<script>alert('Số điện thoại không hợp lệ (phải bắt đầu bằng 0 và đủ 10 chữ số).'); window.history.back();</script>";
        exit;
    }

    $sql = "INSERT INTO tuvan (fullname, phone, target, message, khoa_hoc_sap_mo, trang_thai) 
            VALUES ('$fullname', '$phone', '$target', '$message', '$khoa_hoc_sap_mo', 0)";
    
    if (mysqli_query($conn, $sql)) {
        ?>
        <!DOCTYPE html>
        <html lang="vi">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Gửi yêu cầu thành công</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
            
            <link rel="stylesheet" href="webstyle.css">
        </head>
        <body class="success-body">
            <div class="success-card">
                <div class="success-icon">✓</div>
                <h2 class="fw-bold mb-3">GỬI YÊU CẦU THÀNH CÔNG!</h2>
                <p class="text-muted mb-4">IELTS Fighter sẽ liên hệ với bạn trong vòng 24h tới.</p>
                <a href="tuvan.php" class="btn btn-return">Quay về trang tư vấn</a>
            </div>
        </body>
        </html>
        <?php
        exit;
    } else {
        echo "<script>alert('Lỗi lưu dữ liệu: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }
}
?>