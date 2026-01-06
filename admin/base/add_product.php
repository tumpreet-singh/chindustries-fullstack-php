<?php
include 'connection.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $hsn_code = $_POST['hsn_code'];

    // Handle Image Upload
    $image_url = "";
    $image_url = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true); // Ensure the directory exists
        }
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
    
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = $target_file;
        } else {
            echo "Failed to upload image.";
            var_dump($_FILES['image']); // Show detailed error info
        }
    } else {
        echo "No image uploaded or error in file upload.";
        var_dump($_FILES['image']); // Show what went wrong
    }
    
    

    $stmt = $conn->prepare("INSERT INTO products (name, price, category_id, description, hsn_code, image_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sdisss", $name, $price, $category, $description, $hsn_code, $image_url);
    
    if ($stmt->execute()) {
        header("Location: products.php?success=Product added successfully");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
