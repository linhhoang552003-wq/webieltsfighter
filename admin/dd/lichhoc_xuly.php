<?php
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

if(isset($_POST['save_lich'])) {
    $lophoc_id = mysqli_real_escape_string($conn, $_POST['lophoc_id']);
    // Nhận thêm dữ liệu ca học từ form
    $cahoc_id = mysqli_real_escape_string($conn, $_POST['cahoc_id']); 
    $phonghoc_id = mysqli_real_escape_string($conn, $_POST['phonghoc_id']);
    $ngayhoc = mysqli_real_escape_string($conn, $_POST['ngayhoc']);

    // Kiểm tra không được để trống các trường dữ liệu
    if(!empty($lophoc_id) && !empty($ngayhoc) && !empty($cahoc_id) && !empty($phonghoc_id)) {
        
        // ==========================================
        // BẪY LỖI TRÙNG LỊCH (CÙNG NGÀY, CÙNG CA, CÙNG PHÒNG)
        // ==========================================
        $check_sql = "SELECT lh.name as ten_lop 
                      FROM lichhoc lc
                      JOIN lophoc lh ON lc.lophoc_id = lh.id
                      WHERE lc.ngayhoc = '$ngayhoc' 
                        AND lc.phonghoc_id = '$phonghoc_id' 
                        AND lc.cahoc_id = '$cahoc_id' 
                      LIMIT 1";
        $check_result = mysqli_query($conn, $check_sql);

        // Nếu có kết quả trả về -> Bị trùng
        if (mysqli_num_rows($check_result) > 0) {
            $row_trung = mysqli_fetch_assoc($check_result);
            $ten_lop_trung = htmlspecialchars($row_trung['ten_lop']);
            
            echo "<script>
                    alert('⚠️ Xếp lịch thất bại!\\n\\nPhòng học này đã được xếp cho lớp [ $ten_lop_trung ] vào cùng ca học này.\\nVui lòng chọn phòng học hoặc ca học khác.');
                    window.history.back();
                  </script>";
            exit(); // Dừng quá trình lưu
        }
        // ==========================================

        // Nếu qua được bẫy lỗi -> Tiến hành lưu (Thêm cahoc_id vào INSERT)
        $sql = "INSERT INTO lichhoc (lophoc_id, cahoc_id, phonghoc_id, ngayhoc) 
                VALUES ('$lophoc_id', '$cahoc_id', '$phonghoc_id', '$ngayhoc')";
                
        if(mysqli_query($conn, $sql)) {
            header("Location: lichhoc.php?month=" . date('m', strtotime($ngayhoc)) . "&year=" . date('Y', strtotime($ngayhoc)));
            exit();
        } else {
            die("Lỗi: " . mysqli_error($conn));
        }
    } else {
        // Báo lỗi nếu user cố tình hack hoặc chưa chọn đủ thông tin
        echo "<script>
                alert('Vui lòng chọn đầy đủ Lớp học, Ca học và Phòng học!');
                window.history.back();
              </script>";
        exit();
    }
}

if(isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM lichhoc WHERE id = $id");
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
?>