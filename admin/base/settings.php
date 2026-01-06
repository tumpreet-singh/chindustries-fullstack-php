<?php
include("../authorization/session_check.php");
include 'connection.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle General Settings Update
    if (isset($_POST['update_general'])) {
        $company_name = $_POST['company_name'];
        $contact_email = $_POST['email'];
        $contact_phone = $_POST['phone'];
        $address = $_POST['address'];
        
        $sql = "UPDATE settings SET company_name='$company_name', email='$contact_email', phone='$contact_phone', address='$address' WHERE id=1";
        $conn->query($sql);
    }
    
    // Handle Change Password
    if (isset($_POST['change_password'])) {
        $admin_id = $_SESSION['admin_id'];
        $new_password = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
        
        $sql = "UPDATE admins SET password='$new_password' WHERE id='$admin_id'";
        $conn->query($sql);
    }
    
    // Handle SMTP Settings Update
    if (isset($_POST['update_smtp'])) {
        $smtp_host = $_POST['smtp_host'];
        $smtp_user = $_POST['smtp_user'];
        $smtp_pass = $_POST['smtp_pass'];
        
        $sql = "UPDATE settings SET smtp_host='$smtp_host', smtp_user='$smtp_user', smtp_pass='$smtp_pass' WHERE id=1";
        $conn->query($sql);
    }
}

$settings = $conn->query("SELECT * FROM settings WHERE id=1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include('header.php'); ?>
    <?php include('sidebar.php'); ?>
    <div class="container mt-5" style="margin-left: 250px;">
        <h2>⚙️ Settings</h2>
        
        <!-- General Settings -->
        <form method="POST">
            <h4>General Settings</h4>
            <input type="text" name="company_name" value="<?php echo $settings['company_name']; ?>" placeholder="Company Name" class="form-control" required>
            <input type="email" name="contact_email" value="<?php echo $settings['email']; ?>" placeholder="Email" class="form-control" required>
            <input type="text" name="contact_phone" value="<?php echo $settings['phone']; ?>" placeholder="Phone" class="form-control" required>
            <textarea name="address" class="form-control" placeholder="Address" required><?php echo $settings['address']; ?></textarea>
            <button type="submit" name="update_general" class="btn btn-primary mt-2">Save</button>
        </form>
        
        <!-- Change Password -->
       
        
        <!-- SMTP Settings -->
        
    </div>
</body>
</html>
