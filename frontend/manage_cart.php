<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'chproject');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_title = $_POST['product_title'];
    $price = floatval($_POST['price']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Check stock quantity
    $stmt = $conn->prepare("SELECT id, stock_quantity FROM products WHERE name = ?");
    $stmt->bind_param("s", $product_title);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if (!$product) {
        echo "<script>alert('Product not found!'); window.location.href='productlist.php';</script>";
        exit();
    }

    if ($quantity > $product['stock_quantity']) {
        echo "<script>alert('Requested quantity exceeds stock!'); window.location.href='productlist.php';</script>";
        exit();
    }

    if (isset($_POST['addCart'])) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }

        $item_names = array_column($_SESSION['cart'], 'item_name');
        if (in_array($product_title, $item_names)) {
            echo "<script>alert('Item already added'); window.location.href='productlist.php';</script>";
        } else {
            $_SESSION['cart'][] = array(
                'id' => $product['id'],
                'item_name' => $product_title,
                'price' => $price,
                'quantity' => $quantity
            );
            echo "<script>alert('Item added'); window.location.href='productlist.php';</script>";
        }
    }

    if (isset($_POST['removeItem'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['item_name'] === $_POST['item_Name']) {
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']);
                echo "<script>alert('Item Removed'); window.location.href='checkout.php';</script>";
                exit();
            }
        }
    }
    if (isset($_POST['clearCart'])) {
    unset($_SESSION['cart']);
    header("Location: checkout.php");
    exit();
}

}
?>
