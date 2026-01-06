<?php
include "connection.php";

$nameErr = $emailErr = $numberErr = $passwordErr = $conPassErr = "";
$name = $email = $number = $password = $con_pass = "";
$successMsg = "";

// Function to clean input data
function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Name Validation
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } elseif (!preg_match("/^[a-zA-Z-' ]*$/", $_POST["name"])) {
        $nameErr = "Only letters and white space allowed";
    } else {
        $name = test_input($_POST["name"]);
    }

    // Email Validation
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
    } else {
        $email = test_input($_POST["email"]);
    }

    // Mobile Number Validation
    if (empty($_POST["number"])) {
        $numberErr = "Mobile number is required";
    } elseif (!preg_match("/^[0-9]{10}$/", $_POST["number"])) {
        $numberErr = "Enter a valid 10-digit mobile number";
    } else {
        $number = test_input($_POST["number"]);
    }

    // Password Validation
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } else {
        $password = test_input($_POST["password"]);
        $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,16}$/";
        if (!preg_match($pattern, $password)) {
            $passwordErr = "Password must be 8-16 characters, include 1 uppercase, 1 lowercase, 1 digit, and 1 special character.";
        }
    }

    // Confirm Password Validation
    if (empty($_POST["con_pass"])) {
        $conPassErr = "Enter password again";
    } else {
        $con_pass = test_input($_POST["con_pass"]);
        if ($password !== $con_pass) {
            $conPassErr = "Passwords do not match";
        }
    }

    // Proceed only if no errors
    if (empty($nameErr) && empty($emailErr) && empty($numberErr) && empty($passwordErr) && empty($conPassErr)) {

        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $emailErr = "This email is already registered!";
        }
        $stmt->close();

        // Check if mobile number exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE mobile_number = ?");
        $stmt->bind_param("s", $number);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $numberErr = "This mobile number is already registered!";
        }
        $stmt->close();

        // Insert data only if both email and mobile are unique
        if (empty($emailErr) && empty($numberErr)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, mobile_number, password_hash) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $number, $hashed_password);
            if ($stmt->execute()) {
                $successMsg = "Registration successful!";
                
                header("Location: login.php");
                exit();
            } else {
                $successMsg = "Error: Unable to register.";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body, html {
        margin: 0;
        padding: 0;
        height: 100%;
        background-color: #0a0f1c;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .wrapper {
        display: flex;
        height: 100vh;
        overflow: hidden;
    }

    .left-panel {
        flex: 1;
        background-color: #0a0f1c;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .left-panel img {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
    }

    .right-panel {
        flex: 1;
        background-color: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px;
    }

    .signup-box {
        width: 100%;
        max-width: 500px;
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        padding: 30px;
    }

    .signup-box h3 {
        font-weight: 700;
        margin-bottom: 25px;
        color: #0a0f1c;
        text-align: center;
    }

    .form-label {
        font-weight: 600;
    }

    .btn-custom {
        background-color: #d4af37;
        color: #0a0f1c;
        font-weight: 600;
        border: none;
    }

    .btn-custom:hover {
        background-color: #b8962f;
        color: white;
    }

    span {
        font-size: 0.875rem;
    }

    </style>
</head>
<body>

<div class="wrapper">
    <div class="left-panel">
        <!-- 🖼 Replace the src below with your logo path -->
        <img src="/CH-INDUSTRIES-project/frontend/images/chlogo.png" alt="logo" style="border-radius: 15px;">
    </div>
    <div class="right-panel">
        <div class="signup-box">
            <h3 class="text-center mb-4">SIGN UP</h3>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">

                <div class="mb-3">
                    <label for="name" class="form-label">Enter Name</label>
                    <input type="text" name="name" class="form-control" id="name" value="<?php echo $name; ?>">
                    <?php if (!empty($nameErr)) echo "<span style='color: red;'>$nameErr</span>"; ?>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" id="email" value="<?php echo $email; ?>">
                    <?php if (!empty($emailErr)) echo "<span style='color: red;'>$emailErr</span>"; ?>
                </div>

                <div class="mb-3">
                    <label for="number" class="form-label">Enter Mobile Number</label>
                    <input type="text" name="number" class="form-control" id="number" value="<?php echo $number; ?>">
                    <?php if (!empty($numberErr)) echo "<span style='color: red;'>$numberErr</span>"; ?>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password">
                    <?php if (!empty($passwordErr)) echo "<span style='color: red;'>$passwordErr</span>"; ?>
                </div>

                <div class="mb-3">
                    <label for="con_pass" class="form-label">Confirm Password</label>
                    <input type="password" name="con_pass" class="form-control" id="con_pass">
                    <?php if (!empty($conPassErr)) echo "<span style='color: red;'>$conPassErr</span>"; ?>
                </div>

                <button type="submit" class="btn btn-custom w-100">Submit</button>
                
                <?php if (!empty($successMsg)) echo "<p class='text-success mt-3'>$successMsg</p>"; ?>
            </form>
        </div>
    </div>
</div>

</body>
</html>
