<?php
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    $sql_delete = "DELETE FROM khoahoc WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql_delete)) {
        echo "<script>
                alert('Đã xóa khóa học thành công!');
                window.location.href = 'khoahoc.php';
              </script>";
    } else {
        echo "<script>
                alert('Có lỗi xảy ra: " . mysqli_error($conn) . "');
                window.location.href = 'khoahoc.php';
              </script>";
    }
} else {
    header("Location: khoahoc.php");
}
?>