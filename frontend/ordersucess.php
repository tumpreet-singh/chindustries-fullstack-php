<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .success-box {
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        .success-box img {
            width: 100px;
            margin-bottom: 20px;
        }
        h2 {
            color: #28a745;
            font-weight: bold;
            margin-bottom: 20px;
        }
        p {
            color: #333;
            margin-bottom: 20px;
        }
        .btn-primary {
            background-color: #001e4b;
            border: none;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            display: inline-block;
        }
        .btn-primary:hover {
            background-color: #001235;
            text-decoration: none;
            color: white;
        }
    </style>
</head>
<body>
    <div class="success-box">
        <img src="/CH-INDUSTRIES-project/frontend/images/success.png" alt="Success">
        <h2>Thank You for Your Order!</h2>
        <p>Your order has been placed successfully. We will notify you when your items are shipped.</p>
        <a href="index.php" class="btn btn-primary">Continue Shopping</a>
    </div>
</body>
</html>
