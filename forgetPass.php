<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require 'vendor/autoload.php';
    include 'config.php';
    session_start();

    $step = 1;
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['send_otp'])) {
            $email = $_POST['email'];

            $sql = "SELECT email FROM user WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $otp = rand(100000, 999999);
                $_SESSION['otp'] = $otp;
                $_SESSION['email'] = $email;

                $mail = new PHPMailer(true);
                try {
                    $mail->SMTPDebug = 0;
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'lance1103chin@gmail.com';
                    $mail->Password = 'tpwtvfiemimtdsrg';
                    $mail->SMTPSecure = 'ssl';
                    $mail->Port = 465;

                    $mail->setFrom('lance1103chin@gmail.com', 'HS');
                    $mail->addAddress($email);

                    $mail->isHTML(true);
                    $mail->Subject = 'Your OTP Code';
                    $mail->Body = "Your OTP code is $otp";

                    $mail->send();
                    $_SESSION['success'] = 'OTP has been sent to your email.';
                    $step = 2;
                } catch (Exception $e) {
                    $_SESSION['error'] = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
            } else {
                $_SESSION['error'] = "Email not found.";
            }
        } elseif (isset($_POST['verify_otp'])) {
            $entered_otp = $_POST['otp'];
            if ($entered_otp == $_SESSION['otp']) {
                $step = 3;
            } else {
                $_SESSION['error'] = "Invalid OTP.";
                $step = 2;
            }
        } elseif (isset($_POST['reset_password'])) {
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            if ($new_password != $confirm_password) {
                $_SESSION['error'] = "Passwords do not match.";
                $step = 3;
            } else {
                $email = $_SESSION['email'];
                $table = $user_type;
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                $sql = "UPDATE user SET password = ? WHERE email = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ss", $hashed_password, $email);

                if ($stmt->execute()) {
                    unset($_SESSION['otp']);
                    unset($_SESSION['email']);
                    $_SESSION['success'] = "Password has been reset successfully.";
                    header("Location: login.php");
                    exit();
                } else {
                    $_SESSION['error'] = "Failed to reset password.";
                }
            }
        }
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>HS - Stock</title>
        <link rel="stylesheet" href="FP-style.css">
        <link rel="stylesheet" href="https://unpkg.com/@adminkit/core@latest/dist/css/app.css">
        <script src="https://unpkg.com/@adminkit/core@latest/dist/js/app.js"></script>
    </head>

    <body>
        <div class="container mt-5">
            <h2>Forgot Password</h2>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success" role="alert">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if ($step == 1): ?>
            <form action="forgetPass.php" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <button type="submit" class="btn btn-primary" name="send_otp">Send OTP</button>
                <a href="login.php" class="btn btn-secondary">Cancel</a>
            </form>
        <?php elseif ($step == 2): ?>
            <form action="forgetPass.php" method="POST">
                <div class="mb-3">
                    <label for="otp" class="form-label">OTP</label>
                    <input type="text" class="form-control" id="otp" name="otp" required>
                </div>
                <button type="submit" class="btn btn-primary" name="verify_otp">Verify OTP</button>
                <a href="login.php" class="btn btn-secondary">Cancel</a>
            </form>
        <?php elseif ($step == 3): ?>
            <form action="forgetPass.php" method="POST">
                <div class="mb-3">
                    <label for="new_password" class="form-label">New Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                        <span class="input-group-text eye" id="toggleNewPassword">
                            <i class="fa fa-eye-slash" id="newPasswordIcon"></i>
                        </span>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        <span class="input-group-text eye" id="toggleConfirmPassword">
                            <i class="fa fa-eye-slash" id="confirmPasswordIcon"></i>
                        </span>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" name="reset_password">Reset Password</button>
                <a href="login.php" class="btn btn-secondary">Cancel</a>
            </form>
        <?php endif; ?>
    </div>

    </body>
    </html>
