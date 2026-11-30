<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $Cname = $_POST['Cname'];
    $address1 = $_POST['address1'];
    $address2 = $_POST['address2'];
    $address3 = $_POST['address3'];
    $phone = $_POST['phone'];
    $fax = $_POST['fax'];
    $email = $_POST['email'];

    $insert_query = mysqli_query($conn, "INSERT INTO company(companyName, address1, address2, address3, phone, fax, email) VALUES('$Cname', '$address1', '$address2', '$address3', '$phone', '$fax', '$email')");

    if ($insert_query) {
        $message = "Company added successfully!";
        $message_type = "success";
    } else {
        $message = "An error occurred. Please try again.";
        $message_type = "error";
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
        <div class="title">Add New Company</div>
        <div class="input-box underline">
            <input type="text" id="Cname" name="Cname" placeholder="Enter Company Name" required>
            <div class="underline"></div>
        </div>
        <div class="input-box">
            <input type="text" id="address1" name="address1" placeholder="Enter Address Line 1" required>
            <div class="underline"></div>
        </div>
        <div class="input-box">
            <input type="text" id="address2" name="address2" placeholder="Enter Address Line 2" required>
            <div class="underline"></div>
        </div>
        <div class="input-box">
            <input type="text" id="address3" name="address3" placeholder="Enter Address Line 3" required>
            <div class="underline"></div>
        </div>
        <div class="input-box">
            <input type="text" id="phone" name="phone" placeholder="Enter Company Phone No." required>
            <div class="underline"></div>
        </div>
        <div class="input-box">
            <input type="text" id="fax" name="fax" placeholder="Enter Company Fax No." required>
            <div class="underline"></div>
        </div>
        <div class="input-box">
            <input type="email" id="email" name="email" placeholder="Enter Company Email" required>
            <div class="underline"></div>
        </div>
        <div class="input-box button">
            <input type="submit" name="submit" value="ADD COMPANY">
        </div>
    </form>

    <div class="back">
        <a href="company.php">Back</a>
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
            window.location.href = 'company.php';
        <?php } ?>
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
