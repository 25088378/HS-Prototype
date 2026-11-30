<?php
include 'config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username']) && isset($_POST['password'])) {
    $username= $_POST['username'];
    $password = $_POST['password'];
    $response = array('error' => '');
    $query = "SELECT * FROM user WHERE (username = ?)";

    if (isset($query)) {
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stored_hashed_password = $row['password'];

            // Verify the password
            if (password_verify($password, $stored_hashed_password)) {
                $_SESSION['username'] = $username;
                $response['redirect'] = "home.php";

            } else {
                $response['error'] = "Invalid password. Please try again.";
            }
        } else {
            $response['error'] = "Invalid username. Please try again.";
        }

        $stmt->close();
    }

    $conn->close();
    echo json_encode($response);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login-style.css">
    <link rel="stylesheet" href="https://unpkg.com/@adminkit/core@latest/dist/css/app.css">
    <script src="https://unpkg.com/@adminkit/core@latest/dist/js/app.js"></script>
    <title>HS - Stock</title>
</head>
<body>
    <div class="container">
        <form action="#" method="post">
            <div class="title">Login</div>
            <div class="input-box underline">
                <input type="text" id="username" name="username" placeholder="Enter Your Username" required>
                <div class="underline"></div>
            </div>
            <div class="input-box">
                <input type="password" id="password" name="password" placeholder="Enter Your Password" required>
                <div class="underline"></div>
                <div class="error-message" id="errorMessage" style="display: none;"></div>
            </div>
            <div class="input-box button">
                <input type="submit" name="" value="LOGIN">
            </div>
        </form>
        <div class="option">Other options</div>
        <div class="SignUp">
          <a href="signup.php"><img width="45" height="45" src="https://img.icons8.com/fluency-systems-regular/50/login-rounded-right.png" alt="login-rounded-right"/>       Sign up</a>
        </div>
        <div class="FP">
          <a href="forgetPass.php"><img width="45" height="45" src="https://img.icons8.com/color/48/forget.png" alt="forget"/>       Forget password</a>
        </div>
    </div>

    <script>
    document.querySelector('form').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent default form submission

        var username = document.getElementById('username').value;
        var password = document.getElementById('password').value;

        var formData = new FormData();
        formData.append('username', username);
        formData.append('password', password);

        var errorMessage = document.getElementById('errorMessage');
        errorMessage.style.display = 'none'; // Hide the error message initially

        // AJAX request to the PHP script
        fetch('', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                errorMessage.innerHTML = data.error; // Set the error message
                errorMessage.style.display = 'block'; // Show the error message
            } else if (data.redirect) {
                window.location.href = data.redirect; // Redirect on success
            }
        })
        .catch(error => console.error('Error:', error));
    });
    </script>
</body>
</html>