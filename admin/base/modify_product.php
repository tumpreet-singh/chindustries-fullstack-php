<?php
include 'connection.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $hsn_code = $_POST['hsn_code'];

    // Handle Image Upload (if new image is uploaded)
    $image_url = $_POST['existing_image']; // Keep existing image if no new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = $target_file;
        }
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, category_id=?, description=?, hsn_code=?, image_url=? WHERE id=?");
    $stmt->bind_param("sdisssi", $name, $price, $category, $description, $hsn_code, $image_url, $id);
    
    if ($stmt->execute()) {
        header("Location: products.php?success=Product updated successfully");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
