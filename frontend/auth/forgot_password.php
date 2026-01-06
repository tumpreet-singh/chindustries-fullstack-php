<?php
session_start();
include "connection.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

$emailErr = "";
$successMsg = "";
$errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = trim($_POST["email"]);

        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($user_id);
            $stmt->fetch();
            $_SESSION["pending_user_id"] = $user_id;
            $_SESSION["pending_user_email"] = $email;

            // Generate OTP
            $otp = rand(100000, 999999);
            $expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

            // Store OTP
            $stmt = $conn->prepare("UPDATE users SET otp_code = ?, otp_expiry = ? WHERE id = ?");
            $stmt->bind_param("ssi", $otp, $expiry, $user_id);
            $stmt->execute();

            // Send Email
            if (sendOTP($email, $otp)) {
                header("Location: otp_reset_verification.php"); // Redirect to OTP reset verification
                exit();
            } else {
                $errorMsg = "Failed to send OTP. Try again.";
            }
        } else {
            $errorMsg = "No user found with that email.";
        }
        $stmt->close();
    }
}

function sendOTP($email, $otp) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; 
        $mail->SMTPAuth = true;
        $mail->Username = 'ch.industries.corp@gmail.com'; 
        $mail->Password = 'vtyb sbss pcqy virf';  
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('ch.industries.corp@gmail.com', 'CH Industries');
        $mail->addAddress($email);
        $mail->Subject = 'Password Reset OTP';
        $mail->Body = "Your OTP code to reset your password is: <b>$otp</b>. It will expire in 5 minutes.";
        $mail->isHTML(true);

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0a0f1c;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .forgot-box {
            background-color: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
        }
        .forgot-box img {
            display: block;
            margin: 0 auto 20px;
            max-width: 120px;
            height: auto;
        }
        .btn-primary {
            background-color: #d4af37;
            border: none;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #b8962f;
        }
        .error-text {
            color: red;
            font-size: 0.9rem;
            margin-top: 10px;
        }
        .success-text {
            color: green;
            font-size: 0.9rem;
            margin-top: 10px;
        }
        .form-label {
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="forgot-box">
        <!-- Replace with your logo path -->
        <img src="/CH-INDUSTRIES-project/frontend/images/chlogo.png" alt="CH Industries Logo">
        <h3 class="text-center mb-4">Forgot Password</h3>

        <form action="forgot_password.php" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Enter your registered email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Send OTP</button>

            <?php if (!empty($emailErr)): ?>
                <div class="error-text"><?php echo $emailErr; ?></div>
            <?php endif; ?>

            <?php if (!empty($errorMsg)): ?>
                <div class="error-text"><?php echo $errorMsg; ?></div>
            <?php endif; ?>

            <?php if (!empty($successMsg)): ?>
                <div class="success-text"><?php echo $successMsg; ?></div>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
