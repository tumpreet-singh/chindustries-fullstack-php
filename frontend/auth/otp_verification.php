<?php
session_start();
include "connection.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_otp = $_POST["otp"];
    $user_id = $_SESSION["pending_user_id"];

    if ($user_id) {
        $stmt = $conn->prepare("SELECT otp_code, otp_expiry FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($otp_code, $otp_expiry);
        $stmt->fetch();
        $stmt->close();

        if ($otp_code && time() < strtotime($otp_expiry) && $user_otp == $otp_code) {
            $_SESSION["logedin"] = true;
            $_SESSION["user_id"] = $_SESSION["pending_user_id"];
            $_SESSION["user_email"] = $_SESSION["pending_user_email"];
            unset($_SESSION["pending_user_id"], $_SESSION["pending_user_email"]);

            $stmt = $conn->prepare("UPDATE users SET otp_code = NULL, otp_expiry = NULL WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();

            header("Location: ../index.php");
            exit();
        } else {
            $error = "Invalid or expired OTP.";
        }
    } else {
        $error = "Session expired. Please login again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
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
        .otp-box {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
        }
        .otp-box img {
            display: block;
            margin: 0 auto 20px auto;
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
        .form-label {
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="otp-box">
        <!-- Replace src with your logo path -->
        <img src="/CH-INDUSTRIES-project/frontend/images/chlogo.png" alt="CH Industries Logo">
        <h3 class="text-center mb-4">Verify OTP</h3>

        <form action="otp_verification.php" method="POST">
            <div class="mb-3">
                <label for="otp" class="form-label">Enter the OTP sent to your email</label>
                <input type="text" name="otp" class="form-control" placeholder="6-digit code" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Verify OTP</button>
            <?php if (!empty($error)): ?>
                <div class="error-text"><?php echo $error; ?></div>
            <?php endif; ?>
        </form>
    </div>

</body>
</html>
