<?php
include("../authorization/session_check.php"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-left: 250px; /* Sidebar space */
            margin-top: 30px; /* Same level as other pages */
            padding: 20px;
        }
    </style>
</head>
<body>
    <?php include('../base/header.php'); ?>
    <?php include('../base/sidebar.php'); ?>

    <div class="container">
        <h2 class="text-secondary">📊 Reports</h2>
        <div class="alert alert-info text-center mt-4">
            No reports available.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
