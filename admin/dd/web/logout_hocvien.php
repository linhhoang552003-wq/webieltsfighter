<?php
session_start();
session_destroy();
header("Location: web.php"); // Đăng xuất xong đẩy về trang chủ
exit();
?>