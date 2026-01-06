<?php
session_start();
include("connection.php");

// PHPMailer library use
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php'; // Make sure you have installed PHPMailer via composer

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $sql = "SELECT id FROM admin WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $otp = rand(100000, 999999); // generate OTP
        $_SESSION['otp'] = $otp;
        $_SESSION['email'] = $email;

        // Send OTP to email
        if (sendOTP($email, $otp)) {
            header("Location: reset_password.php"); // Redirect to OTP verification page
            exit();
        } else {
            $error = "Failed to send OTP. Please try again.";
        }
    } else {
        $error = "Email not found.";
    }
}

// Function to send email
function sendOTP($email, $otp) {
    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'ch.industries.corp@gmail.com'; // your email
        $mail->Password = 'vtyb sbss pcqy virf'; // your app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Sender and receiver
        $mail->setFrom('ch.industries.corp@gmail.com', 'CH Industries');
        $mail->addAddress($email);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'Password Reset OTP';
        $mail->Body    = "Your OTP code is: <b>$otp</b><br>It will expire soon. Please do not share it with anyone.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // echo "Mailer Error: " . $mail->ErrorInfo; // Uncomment if you want to debug
        return false;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #0a0f1c;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .forgot-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }

        .btn-custom {
            background-color: #d4af37;
            color: #0a0f1c;
            border: none;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #b8962f;
            color: white;
        }
    </style>
</head>
<body>
    <div class="forgot-box">
        <h3 class="text-center mb-4">Forgot Password</h3>
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="email" class="form-label">Enter your Email</label>
                <input type="email" class="form-control" name="email" required>
            </div>
            <button type="submit" class="btn btn-custom w-100">Send OTP</button>
        </form>
    </div>
</body>
</html>
