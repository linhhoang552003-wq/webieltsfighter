<?php
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

if (isset($_GET['id']) && isset($_GET['passage_id'])) {
    $id = intval($_GET['id']);
    $passage_id = intval($_GET['passage_id']);
    
    $sql_delete = "DELETE FROM cau_hoi WHERE id = $id";
    mysqli_query($conn, $sql_delete);
    
    header("Location: cauhoi_them.php?passage_id=$passage_id");
    exit();
} else {
    header("Location: dethi_quanly.php");
    exit();
}
?>