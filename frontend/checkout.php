<?php
include "./components/navbar.php";
include "connection.php";


$isLoggedIn = isset($_SESSION['user_id']);
$userId = $isLoggedIn ? $_SESSION['user_id'] : null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && $isLoggedIn) {
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        $now = date('Y-m-d H:i:s');
        foreach ($_SESSION['cart'] as $item) {
            $productId = $item['id'];
            $quantity = $item['quantity'];
            $price = $item['price'] * $quantity;
            $status = 'Pending';

            $stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, quantity, total_price, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiidsss", $userId, $productId, $quantity, $price, $status, $now, $now);
            $stmt->execute();
        }

        $userStmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
        $userStmt->bind_param("i", $userId);
        $userStmt->execute();
        $userResult = $userStmt->get_result()->fetch_assoc();
        $customerName = $userResult['name'];
        $customerEmail = $userResult['email'];

        $orderDetails = "";
        foreach ($_SESSION['cart'] as $item) {
            $orderDetails .= "Item: {$item['item_name']}<br>Qty: {$item['quantity']}<br>Price: {$item['price']}<br><br>";
        }

        

        unset($_SESSION['cart']);
        header("Location: thank_you.php");
        exit();
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - CH Industries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
       <style>
    <style>
    body {
        background-color: #e6e9ed;
        color: #333;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    h3 {
        font-weight: 600;
        color: #2c3e50;
    }

    .table {
        background-color: #f8f9fa; /* Light gray instead of white */
        color: #333;
        border-collapse: separate;
        border-spacing: 0 8px;
        box-shadow: 0 0 8px rgba(0, 0, 0, 0.05);
        border-radius: 8px;
        overflow: hidden;
    }

    .table thead tr {
        background-color: #2c3e50;
        color: #ffffff;
    }

    .table tbody tr {
        background-color: #f0f2f5; /* Subtle steel-gray row background */
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .table tbody tr:hover {
        transform: scale(1.01);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .table td, .table th {
        vertical-align: middle;
        padding: 12px;
        border-top: 1px solid #dee2e6;
    }

    .table input[type="number"] {
        width: 60px;
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
        text-align: center;
        background-color: #fff;
    }

    .btn-outline-danger {
        border-color: #e74c3c;
        color: #e74c3c;
        font-weight: 500;
    }

    .btn-outline-danger:hover {
        background-color: #e74c3c;
        color: #fff;
    }

    .total_content {
        background-color: #f0f2f5; /* Slightly gray background */
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        color: #333;
    }

    .total_content h4 {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #2c3e50;
    }

    .total_content h5 {
        font-size: 24px;
        font-weight: 700;
        color: #27ae60;
    }

    .btn-primary {
        background-color: #f0ad4e;
        border: none;
        font-weight: 600;
        transition: background-color 0.3s;
    }

    .btn-primary:hover {
        background-color: #ec971f;
    }

    .form-check-label {
        font-size: 15px;
    }
</style>

</style>

    </style>
</head>

<body>
<div class="container my-5">
    <h3 class="mb-4">My Cart</h3>
    <table class="table text-center">
        <thead>
            <tr>
                <th>Serial No.</th>
                <th>Item Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php
        $total = 0;
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $key => $item) {
                $total += $item['price'] * $item['quantity'];
                $sr = $key + 1;
                echo "<tr>
                        <td>$sr</td>
                        <td>{$item['item_name']}</td>
                        <td>{$item['price']}</td>
                        <td><input class='text-center' type='number' value='{$item['quantity']}' min='1' max='10' readonly/></td>
                        <td>
                            <form action='manage_cart.php' method='POST'>
                                <button class='btn btn-sm btn-outline-danger' name='removeItem'>REMOVE</button>
                                <input type='hidden' name='item_Name' value='{$item['item_name']}' />
                            </form>
                        </td>
                    </tr>";
            }
        }
        ?>
        </tbody>
    </table>

    <div class="total_content col-lg-4 ms-auto">
        <h4>Total:</h4>
        <h5><?php echo $total; ?></h5>
        <br>
        <form method="POST" id="purchaseForm">
            <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="paymentMethod" id="onlinePayment" disabled>
                <label class="form-check-label" for="onlinePayment">Make Payment Online (Coming Soon)</label>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="radio" name="paymentMethod" id="cod" checked>
                <label class="form-check-label" for="cod">Cash on Delivery</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Make Purchase</button>
        </form>
    </div>
</div>

<script>
document.getElementById('purchaseForm').addEventListener('submit', function(e) {
    const isLoggedIn = <?php echo json_encode($isLoggedIn); ?>;
    if (!isLoggedIn) {
        e.preventDefault();
        if (confirm("You need to log in to place your order. Go to login page?")) {
            window.location.href = 'login.php';
        }
    } else {
        if (!confirm("Are you sure you want to place this order?")) {
            e.preventDefault();
        }
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>