<?php
include 'connection.php'; // Ensure correct path to database connection

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])) {
    $productId = intval($_POST["id"]); // Convert to integer

    if ($productId <= 0) {
        echo "Invalid product ID";
        exit;
    }

    $query = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        echo "Prepare failed: " . $conn->error;
        exit;
    }

    $stmt->bind_param("i", $productId);
    if ($stmt->execute()) {
        echo "success"; // AJAX checks for this response
    } else {
        echo "Execute failed: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request";
}
?>
