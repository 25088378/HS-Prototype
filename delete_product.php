<?php
session_start();
include 'config.php';

if (isset($_GET['id'])) {
    $productID = $_GET['id'];

    $sql = "DELETE FROM product WHERE productID = '$productID'";
    $sql_run = mysqli_query($conn, $sql);

    if ($sql_run) {
        header("Location: " . $_SERVER['HTTP_REFERER']); 
        exit();
    } else {
        echo "Error deleting product!";
    }
}
?>
