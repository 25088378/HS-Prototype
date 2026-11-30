<?php
session_start();
include 'config.php';

if (isset($_GET['id'])) {
    $companyID = $_GET['id'];

    $sql = "DELETE FROM company WHERE companyID = '$companyID'";
    $sql_run = mysqli_query($conn, $sql);

    if ($sql_run) {
        header("Location: company.php"); // Redirect to the stock list page
    } else {
        echo "Error deleting company!";
    }
}
?>
