<?php
header('Content-Type: application/json');

// Connect to DB
$conn = new mysqli('localhost', 'root', '', 'chproject');

if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Get filter categories if any
$categories = isset($_POST['categories']) ? $_POST['categories'] : [];

// Fetch categories
$category_sql = "SELECT * FROM categories";
$category_result = $conn->query($category_sql);

$category_list = [];
while ($row = $category_result->fetch_assoc()) {
    $category_list[] = $row;
}

// Fetch products
$product_sql = "SELECT products.*, categories.name AS category_name 
                FROM products 
                JOIN categories ON products.category_id = categories.id";

if (!empty($categories)) {
    $placeholders = implode(',', array_fill(0, count($categories), '?'));
    $stmt = $conn->prepare($product_sql . " WHERE category_id IN ($placeholders)");
    $types = str_repeat('i', count($categories));
    $stmt->bind_param($types, ...$categories);
    $stmt->execute();
    $product_result = $stmt->get_result();
} else {
    $product_result = $conn->query($product_sql);
}

$product_list = [];
while ($row = $product_result->fetch_assoc()) {
    $product_list[] = $row;
}

echo json_encode(['categories' => $category_list, 'products' => $product_list]);

$conn->close();
