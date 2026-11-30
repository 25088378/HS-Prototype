<?php
include 'config.php';

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $user = $_SESSION['username'];
    $BundleNo = 'Pallet Record';
    $ProductID = $_POST['ProductID'];
    $ProductType = $_POST['ProductType'];
    $quantity = intval($_POST['quantity']); // Ensure quantity is an integer

    // Fetch product details
    $stmt = $conn->prepare("SELECT productName, quantity FROM product WHERE productID = ?");
    $stmt->bind_param("i", $ProductID);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();    

    if (!$row) {
        die("Product not found.");
    }

    $Pname = $row['productName'];
    $Oquantity = intval($row['quantity']); // Ensure integer comparison

    // Validate quantity
    if ($Oquantity <= 0) {
        $message = "Stock is already zero. Cannot remove more.";
        $message_type = "error";
    } elseif ($quantity > $Oquantity) {
        $message = "Not enough stock available!";
        $message_type = "error";
    } else {
        $Fquantity = $Oquantity - $quantity;

        // Update stock quantity
        $update_query = $conn->prepare("UPDATE product SET quantity = ? WHERE productID = ?");
        $update_query->bind_param("ii", $Fquantity, $ProductID);

        if ($update_query->execute()) {
            // Insert into movement history
            $Cname = $_POST['CompanyName'];
            $currentDate = date("Y-m-d");
            $currentTime12Hr = date("h:i A");
            $movement = "OUTPUT";

            $insert_query2 = $conn->prepare("INSERT INTO movement_history 
                (bundleNo, productName, productType, companyName, quantity, date, time, users, movementType) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $insert_query2->bind_param("ssssissss", 
                $BundleNo, $Pname, $ProductType, $Cname, $quantity, $currentDate, $currentTime12Hr, $user, $movement);

            if ($insert_query2->execute()) {
                $message = "Stock record updated successfully!";
                $message_type = "success";
            } else {
                $message = "Error adding movement history!";
                $message_type = "error";
            }
        } else {
            $message = "Error updating stock!";
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="add_product-style.css">
    <link rel="stylesheet" href="https://unpkg.com/@adminkit/core@latest/dist/css/app.css">
    <script src="https://unpkg.com/@adminkit/core@latest/dist/js/app.js"></script>
    <title>HS - Stock</title>
    <style>
        /* Modal styling */
        .modal {
            display: none; 
            position: fixed; 
            z-index: 1; 
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5); 
        }
        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            width: 300px;
            margin: 15% auto;
            text-align: center;
            font-size: 15px;
        }
        .btn-close {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .btn-close.error {
            background-color: #f44336;
        }

        /* Style the select box */
        .input-box select {
            width: 100%;
            height: 45px;
            padding: 10px;
            font-size: 16px;
            border: 2px solid #ccc;
            border-radius: 5px;
            background: #fff;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }

        /* Dropdown arrow styling */
        .input-box {
            position: relative;
        }

        .input-box:has(select)::after {
            content: "▼"; /* Custom dropdown arrow */
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            font-size: 14px;
            color: #333;
            pointer-events: none;
        }

        /* Dropdown when open */
        .input-box select:focus {
            border-color: #006400;
            outline: none;
        }

        /* Dropdown options */
        .input-box select option {
            font-size: 16px;
        }

        /* Styling the labels */
        .container form .input-box label {
        font-size: 16px;
        font-weight: 500;
        color: #555;
        display: block;
        margin-bottom: 5px;
        transition: 0.3s ease-in-out;
        }

        /* Label color changes when input/select is focused */
        .container form .input-box input:focus + label,
        .container form .input-box select:focus + label {
        color: #006400;
        }

                /* Sidebar Styles */
                .sidenav {
            height: 100%;
            width: 0;
            position: fixed;
            z-index: 1;
            top: 0;
            left: 0;
            background-color: white;
            overflow-x: hidden;
            padding-top: 60px;
            transition: 0.5s;
        }

        .sidenav a {
            padding: 8px 8px 8px 32px;
            text-decoration: none;
            font-size: 18px;
            color:rgb(18, 18, 18);
            display: block;
            transition: 0.3s;
            border-radius: 5px; /* Rounded corners */
        }

        /* Hover effect - glow green */
        .sidenav a:hover {
            color: green;
            box-shadow: 0 0 10px green; /* Green glow effect */
            background-color: rgba(0, 128, 0, 0.2); /* Light green background */
            border: 1px solid green; /* Green border */
        }

        .sidenav .closebtn {
            position: absolute;
            top: 0;
            right: 25px;
            font-size: 36px;
            margin-left: 50px;
        }

        /* Hamburger Button */
        .hamburger-btn {
            position: absolute;
            top: 15px;
            left: 15px;
            font-size: 30px;
            cursor: pointer;
            color: white;
            background-color: rgba(0, 0, 0, 0.5); /* Black with 50% transparency */
            padding: 10px;
            border-radius: 100%; /* Keeps it square */
            border: none;
            width: 50px; /* Ensures square shape */
            height: 50px; /* Ensures square shape */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Hover effect - slightly darker */
        .hamburger-btn:hover {
            background-color: rgba(0, 0, 0, 0.7); /* Darker black transparency */
        }
    </style>
</head>
<body>
    <!-- Hamburger Button -->
    <button class="hamburger-btn" onclick="openNav()">☰</button>

    <!-- Sidebar -->
    <div id="mySidenav" class="sidenav">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
        <a href="home.php">Home</a>
        <a href="preview_stock.php">Stock Items</a>
        <a href="company.php">Company List</a>
        <a href="stk_movement.php">Stock Input / Output</a>
        <a href="preview_stk_history.php">Stock Movement History</a>
        <a href="logout.php" onclick="return confirmLogout();">Logout</a>
    </div>

<?php if (isset($message)) { ?>
    <!-- Modal for success/error messages -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <p><?php echo $message; ?></p>
            <button class="btn-close <?php echo $message_type; ?>" id="closeModalBtn"></button>
        </div>
    </div>
<?php } ?>

<div class="container">
    <form action="#" method="post">
        <div class="title">Output Stock </div>
        <div class="input-box">
            <select id="productName" name="productName" onchange="fetchProductDetails()">
                <option value="" disabled selected>Select Pallet</option>
                <?php
                    $result = mysqli_query($conn, "SELECT productID, productName, productType FROM product WHERE productType = 'Pallet'");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='" . htmlspecialchars($row['productID']) . "' 
                                data-productid='" . htmlspecialchars($row['productID']) . "' 
                                data-producttype='" . htmlspecialchars($row['productType']) . "'>" 
                                . htmlspecialchars($row['productName']) . 
                            "</option>";
                    }
                ?>
            </select>
            <input type="hidden" id="ProductType" name="ProductType">
            <input type="hidden" id="ProductID" name="ProductID">
            <div class="underline"></div>
        </div>
        <div class="input-box">
            <select id="CompanyName" name="CompanyName">
                <option value="" disabled selected>Select Company Name</option>
                <?php
                    $result = mysqli_query($conn, "SELECT companyName FROM company");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='" . htmlspecialchars($row['companyName']) . "'>" 
                                . htmlspecialchars($row['companyName']) . 
                            "</option>";
                    }
                ?>
            </select>
            <div class="underline"></div>
        </div>  
        <div class="input-box">
            <label>Width: <span id="width_label">-</span></label> 
            <label>Thickness: <span id="thickness_label">-</span></label>
        </div>
        <div class="input-box">
            <input type="text" id="quantity" name="quantity" placeholder="Enter Quantity of Product" required>
            <div class="underline"></div>
        </div>
        <div class="input-box button">
            <input type="submit" name="submit" value="OUTPUT STOCK">
        </div>
    </form>

    <div class="back">
        <a href="stk_movement.php">Back</a>
    </div>
</div>

<script>
    // Show modal if message is set
    <?php if (isset($message)) { ?>
        document.getElementById("myModal").style.display = "block";
    <?php } ?>

    // Close modal and redirect to login page
    document.getElementById("closeModalBtn").onclick = function() {
        // Close the modal
        document.getElementById("myModal").style.display = "none";

        // Redirect to login page if success message is shown
        <?php if ($message_type == 'success') { ?>
            window.location.href = 'stk_movement.php';
        <?php } ?>
    }
</script>

<script>
function fetchProductDetails() {
    const select = document.getElementById("productName");
    const selectedOption = select.options[select.selectedIndex];

    if (!selectedOption) {
        console.error("No product selected.");
        return;
    }

    const bundleNo = selectedOption.value;
    const productId = selectedOption.getAttribute("data-productid");
    const productType = selectedOption.getAttribute("data-producttype");

    document.getElementById("ProductID").value = productId;
    document.getElementById("ProductType").value = productType || "-";

    if (productId) {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "get_product_details_2.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    console.log("Response received:", xhr.responseText); // Debugging step
                    try {
                        const response = JSON.parse(xhr.responseText);
                        document.getElementById("width_label").textContent = response.width || "-";
                        document.getElementById("thickness_label").textContent = response.thickness || "-";
                    } catch (e) {
                        console.error("Error parsing JSON response:", e);
                    }
                } else {
                    console.error("Error fetching product details. HTTP Status:", xhr.status);
                }
            }
        };
        xhr.send("productID=" + encodeURIComponent(productId));
    }
}

</script>

    <script>
        function openNav() {
            document.getElementById("mySidenav").style.width = "250px";
        }

        function closeNav() {
            document.getElementById("mySidenav").style.width = "0";
        }
    </script>
    <script>
        function confirmLogout() {
            return confirm("Are you sure you want to log out?");
        }
    </script>
</body>
</html>
