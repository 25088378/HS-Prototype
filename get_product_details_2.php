<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["productID"])) {
    $productID = mysqli_real_escape_string($conn, $_POST["productID"]);

    $query = "SELECT productName, width, thickness FROM product WHERE productID = '$productID'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode([
            "productName" => $row["productName"],
            "width" => $row["width"],
            "thickness" => $row["thickness"]
        ]);
    } else {
        echo json_encode(["error" => "Product not found"]);
    }
} else {
    echo json_encode(["error" => "Invalid request"]);
}
?>
