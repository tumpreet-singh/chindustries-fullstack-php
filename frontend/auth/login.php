<?php
ob_start();
session_start();
include "connection.php"; // Database connection

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php'; // Include PHPMailer

$emailErr = $passwordErr = $otpErr = "";
$email = $password = "";
$loginErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['email']) && isset($_POST['password'])) {
        if (empty($_POST["email"])) {
            $emailErr = "Email is required";
        } else {
            $email = trim($_POST["email"]);
        }

        if (empty($_POST["password"])) {
            $passwordErr = "Password is required";
        } else {
            $password = $_POST["password"];
        }

        if (empty($emailErr) && empty($passwordErr)) {
            $stmt = $conn->prepare("SELECT id, name, password_hash FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                if (password_verify($password, $user['password_hash'])) {
                    $_SESSION["pending_user_id"] = $user['id'];
                    $_SESSION["pending_user_email"] = $email;

                    $otp = rand(100000, 999999);
                    $expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

                    $stmt = $conn->prepare("UPDATE users SET otp_code = ?, otp_expiry = ? WHERE id = ?");
                    $stmt->bind_param("ssi", $otp, $expiry, $user['id']);
                    $stmt->execute();
                    $stmt->close();

                    if (sendOTP($email, $otp)) {
                        header("Location: otp_verification.php");
                        exit();
                    } else {
                        $loginErr = "Failed to send OTP. Try again.";
                    }
                } else {
                    $loginErr = "Invalid email or password";
                }
            } else {
                $loginErr = "Invalid email or password";
            }
        }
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

        $mail->SMTPDebug = 2;
        $mail->Debugoutput = 'html';

        $mail->setFrom('ch.industries.corp@gmail.com', 'CH Industries');
        $mail->addAddress($email);
        $mail->Subject = 'Your OTP Code for Login';
        $mail->Body = "Your OTP code is: <b>$otp</b>. It expires in 5 minutes.";
        $mail->isHTML(true);

        $mail->send();
        return true;
    } catch (Exception $e) {
        echo "Mailer Error: " . $mail->ErrorInfo;
        return false;
    }
}

ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CH Industries Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0a0f1c;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
        }
        .login-box img {
            display: block;
            margin: 0 auto 20px auto;
            max-width: 120px;
            height: auto;
        }
        .form-label {
            font-weight: 600;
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
        }
    </style>
</head>
<body>

    <div class="login-box">
        <!-- Replace src with your logo path -->
        <img src="/CH-INDUSTRIES-project/frontend/images/chlogo.png" alt="CH Industries Logo">

       
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" required>
                <div class="error-text"><?php echo $emailErr; ?></div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
                <div class="error-text"><?php echo $passwordErr; ?></div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
            <div class="error-text mt-2"><?php echo $loginErr; ?></div>
        </form>
    </div>

</body>
</html>
