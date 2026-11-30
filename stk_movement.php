<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="home-style.css">
    <link rel="stylesheet" href="https://unpkg.com/@adminkit/core@latest/dist/css/app.css">
    <script src="https://unpkg.com/@adminkit/core@latest/dist/js/app.js"></script>
    <title>HS - Stock</title>
    <style>
        .home-button {
            position: absolute;
            top: 20px;
            right: 20px;
        }

        .home-btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }

        .home-btn:hover {
            background-color: #45a049;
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

        .container a:hover {
        text-decoration: none;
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

    <div class="home-button">
        <a href="home.php" class="home-btn">Home</a>
    </div>

    <div class="container">
        <div class="title">Stock Input & Output</div>
        
        <a href="pallet_input.php" class="box">
            <div>
                <img width="48" height="48" src="https://img.icons8.com/ink/48/pallet.png" alt="pallet"/>  
                <img width="24" height="24" src="https://img.icons8.com/forma-light/24/plus.png" alt="plus"/>
                <p style="color: white; font-size: 20px;">Pallet Input</p>
            </div>
        </a>
        <a href="pallet_output.php" class="box">
            <div>
                <img width="48" height="48" src="https://img.icons8.com/ink/48/pallet.png" alt="pallet"/>  
                <img width="24" height="24" src="https://img.icons8.com/forma-regular/24/minus.png" alt="minus"/>  
                <p style="color: white; font-size: 20px;">Pallet Output</p>
            </div>
        </a>
        <a href="sawn_timber_input.php" class="box">
            <div>
                <img width="48" height="48" src="https://img.icons8.com/pulsar-line/48/wood.png" alt="wood"/>  
                <img width="24" height="24" src="https://img.icons8.com/forma-light/24/plus.png" alt="plus"/>  
                <p style="color: white; font-size: 20px;">Sawn Timber Input</p>
            </div>
        </a>
        <a href="sawn_timber_output.php" class="box">
            <div>
                <img width="48" height="48" src="https://img.icons8.com/pulsar-line/48/wood.png" alt="wood"/>  
                <img width="24" height="24" src="https://img.icons8.com/forma-regular/24/minus.png" alt="minus"/>    
                <p style="color: white; font-size: 20px;">Sawn Timber Output</p>
            </div>
        </a>
    </div>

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
