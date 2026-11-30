<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['Fpassword'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Verify if the email is already taken
    $verify_query = mysqli_query($conn, "SELECT email FROM user WHERE email='$email'");

    if (mysqli_num_rows($verify_query) != 0) {
        $message = "This email is already used, try another one please!";
        $message_type = "error";
    } else {
        // Insert user into the database
        $insert_query = mysqli_query($conn, "INSERT INTO user(username, password, email) VALUES('$username', '$hashed_password', '$email')");

        if ($insert_query) {
            $message = "Sign up successfully!";
            $message_type = "success";
        } else {
            $message = "An error occurred. Please try again.";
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
    <link rel="stylesheet" href="signup-style.css">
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
    </style>
</head>
<body>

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
        <div class="title">Sign Up</div>
        <div class="input-box underline">
            <input type="text" id="username" name="username" placeholder="Enter Your Username" required>
            <div class="underline"></div>
        </div>
        <div class="input-box">
            <input type="email" id="email" name="email" placeholder="Enter Your Email" required>
            <div class="underline"></div>
        </div>
        <div class="input-box">
            <input type="password" id="Fpassword" name="Fpassword" placeholder="Enter Your Password" required>
            <div class="underline"></div>
        </div>
        <div class="input-box button">
            <input type="submit" name="submit" value="SIGN UP">
        </div>
    </form>

    <div class="option">Other options</div>
    <div class="SignUp">
        <a href="login.php">
            <img width="45" height="45" src="https://img.icons8.com/fluency-systems-regular/50/login-rounded-right.png" alt="login-rounded-right"/> Login
        </a>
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
            window.location.href = 'login.php';
        <?php } ?>
    }
</script>

</body>
</html>
