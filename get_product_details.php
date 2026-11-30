<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ProductID'])) {
    $ProductID = mysqli_real_escape_string($conn, $_POST['ProductID']);
    $query = mysqli_query($conn, "SELECT width, thickness FROM product WHERE productID = '$ProductID'");

    if ($query && mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        echo json_encode(["width" => $row['width'], "thickness" => $row['thickness']]);
    } else {
        echo json_encode(["width" => "-", "thickness" => "-"]);
    }
} else {
    echo json_encode(["error" => "Invalid request"]);
}
?>

