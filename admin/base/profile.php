<?php include("../authorization/session_check.php"); ?>
<?php
// Database connection
include 'connection.php'; 
// Fetch admin details (Assuming Admin ID is stored in session)
$admin_id = $_SESSION['admin_id'];
$adminQuery = $conn->query("SELECT * FROM admin WHERE id = '$admin_id'");
$admin = $adminQuery->fetch_assoc();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $conn->query("UPDATE users SET name = '$name', email = '$email' WHERE id = '$admin_id'");
    $_SESSION['admin_name'] = $name; // Update session name
    header("Location: profile.php"); // Refresh page
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-container {
            margin-left: 250px;
            margin-top: 20px;
            
            padding: 20px;
        }
        .profile-card {
            border-radius: 10px;
            margin-right: 50px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
    <?php include('sidebar.php'); ?>

    <div class="container profile-container">
        <h2 class="text-secondary">👤 Admin Profile</h2>
        <div class="card profile-card">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $admin['name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $admin['email']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control" value="Administrator" disabled>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
                        <a href="../authorization/forgot_password.php" class="btn btn-warning">Change Password</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
