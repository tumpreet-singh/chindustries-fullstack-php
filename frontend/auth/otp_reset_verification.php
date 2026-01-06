<?php
session_start();
include "connection.php";

$error = "";
$success = "";
$showForm = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['otp'])) {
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
                $_SESSION["otp_verified"] = true;
                $showForm = true;

                // Clear OTP
                $stmt = $conn->prepare("UPDATE users SET otp_code = NULL, otp_expiry = NULL WHERE id = ?");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $stmt->close();
            } else {
                $error = "Invalid or expired OTP.";
            }
        } else {
            $error = "Session expired. Please try again.";
        }
    } elseif (isset($_POST['new_password']) && $_SESSION["otp_verified"]) {
        $new_password = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
        $user_id = $_SESSION["pending_user_id"];

        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $new_password, $user_id);
        $stmt->execute();
        $stmt->close();

        unset($_SESSION["pending_user_id"], $_SESSION["pending_user_email"], $_SESSION["otp_verified"]);

        $success = "Password reset successful! You can now <a href='login.php'>login</a>.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OTP Verification - Reset Password</title>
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
        .box {
            background-color: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
        }
        .box img {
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
    <div class="box">
        <img src="/CH-INDUSTRIES-project/frontend/images/chlogo.png" alt="CH Industries Logo">
        <h3 class="text-center mb-4">Reset Password</h3>

        <?php if ($success): ?>
            <div class="success-text text-center"><?php echo $success; ?></div>
        <?php elseif (isset($_SESSION["otp_verified"]) && $_SESSION["otp_verified"]): ?>
            <form method="POST" action="otp_reset_verification.php">
                <div class="mb-3">
                    <label for="new_password" class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Reset Password</button>
            </form>
        <?php else: ?>
            <form method="POST" action="otp_reset_verification.php">
                <div class="mb-3">
                    <label for="otp" class="form-label">Enter the OTP sent to your email</label>
                    <input type="text" name="otp" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Verify OTP</button>
            </form>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="error-text text-center"><?php echo $error; ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
