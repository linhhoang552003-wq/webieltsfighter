<?php
    $delid = $_GET['id'];

    require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

    $sql_str = "DELETE FROM users WHERE id=$delid";
    
    mysqli_query($conn, $sql_str);
    header("location: nguoidung.php");
?>