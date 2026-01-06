<?php include("../authorization/session_check.php"); ?>
<?php
// Database connection
include 'connection.php'; 

// Fetch key metrics
$totalProducts = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$totalOrders = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];
$totalRevenue = $conn->query("SELECT SUM(total_price) AS revenue FROM orders")->fetch_assoc()['revenue'];
$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$lowStock = $conn->query("SELECT COUNT(*) AS total FROM products WHERE stock_quantity < 10")->fetch_assoc()['total'];

// Fetch recent activities
$recentOrders = $conn->query("SELECT o.*, u.name AS customer_name FROM orders o 
                              JOIN users u ON o.user_id = u.id 
                              ORDER BY o.created_at DESC LIMIT 5");

$recentProducts = $conn->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 5");
$recentUsers = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard Overview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-metric {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .table-custom {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .table-custom thead {
            background-color: #1A252F;
            color: #f8f9fa;
        }
        .table-custom tbody tr:hover {
            background-color: #f1f3f5;
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
    <?php include('sidebar.php'); ?>

    <div class="container mt-5 px-3" style="margin-left: 250px; max-width: calc(100% - 250px);">
        <h2 class="text-secondary">📊 Dashboard Overview</h2>
        <div class="row g-3">
            <div class="col-md-3">
                <div class="card card-metric p-3">
                    <h5>Total Products</h5>
                    <h2><?php echo $totalProducts; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-metric p-3">
                    <h5>Total Orders</h5>
                    <h2><?php echo $totalOrders; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-metric p-3">
                    <h5>Total Revenue</h5>
                    <h2>₹<?php echo number_format($totalRevenue, 2); ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-metric p-3">
                    <h5>Registered Users</h5>
                    <h2><?php echo $totalUsers; ?></h2>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-4">
            <div class="col-md-12">
                <h4>Recent Orders</h4>
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer Name</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $recentOrders->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $order['id']; ?></td>
                                <td><?php echo $order['customer_name']; ?></td>
                                <td><?php echo $order['status']; ?></td>
                                <td>₹<?php echo number_format($order['total_price'], 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row g-3 mt-4">
            <div class="col-md-6">
                <h4>Recently Added Products</h4>
                <ul class="list-group">
                    <?php while ($product = $recentProducts->fetch_assoc()): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?php echo $product['name']; ?>
                            <span class="badge bg-primary rounded-pill">₹<?php echo $product['price']; ?></span>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>

            <div class="col-md-6">
                <h4>New User Registrations</h4>
                <ul class="list-group">
                    <?php while ($user = $recentUsers->fetch_assoc()): ?>
                        <li class="list-group-item">
                            <?php echo $user['name']; ?> - <?php echo $user['email']; ?>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
