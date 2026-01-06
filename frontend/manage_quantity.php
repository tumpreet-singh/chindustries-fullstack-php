<?php
session_start();

if (!isset($_POST['id']) || !isset($_POST['quantity'])) {
    echo json_encode(["status" => "error"]);
    exit;
}

$id = $_POST['id'];
$qty = intval($_POST['quantity']);

if ($qty < 1 || $qty > 10) {
    echo json_encode(["status" => "invalid"]);
    exit;
}

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['quantity'] = $qty;

    // Recalculate total
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    echo json_encode([
        "status" => "success",
        "total" => $total
    ]);
    exit;
}

echo json_encode(["status" => "not_found"]);
?>
