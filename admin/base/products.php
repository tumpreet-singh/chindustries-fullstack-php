<?php include("../authorization/session_check.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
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
        .sidebar {
            background-color: #000000;
            color: white;
        }
        .sidebar-link {
            color: white !important;
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
    <?php include('sidebar.php'); ?>

    <div class="container mt-5 px-3" style="margin-left: 250px; max-width: calc(100% - 250px);">
        <h2 class="text-secondary">📦 Manage Products</h2>
        <button class="btn btn-success my-3" data-bs-toggle="modal" data-bs-target="#addProductModal">Add New Product</button>
        
        <?php
       include 'connection.php'; 

        $categoryQuery = "SELECT * FROM categories";
        $categories = $conn->query($categoryQuery);
        
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $filter = isset($_GET['category']) ? $_GET['category'] : '';
        
        $productQuery = "SELECT p.*, c.name AS category_name FROM products p 
                         JOIN categories c ON p.category_id = c.id 
                         WHERE (p.name LIKE '%$search%' OR p.id LIKE '%$search%')";
        if (!empty($filter)) { $productQuery .= " AND c.id = '$filter'"; }
        $products = $conn->query($productQuery);
        ?>

        <form method="GET" class="row g-3 my-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by name or ID" value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php while ($row = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $row['id']; ?>" <?php echo $filter == $row['id'] ? 'selected' : ''; ?>>
                            <?php echo $row['name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>HSN Code</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($products->num_rows > 0): ?>
                        <?php while ($product = $products->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td><img src="<?php echo $product['image_url']; ?>" alt="Product Image" width="50"></td>
                                <td><?php echo $product['name']; ?></td>
                                <td><?php echo $product['category_name']; ?></td>
                                <td><?php echo $product['hsn_code']; ?></td>
                                <td>
                                    <button class="btn btn-light" data-bs-toggle="dropdown">...</button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="#" 
                                                onclick="openEditModal('<?php echo $product['id']; ?>', 
                                                                    '<?php echo htmlspecialchars($product['name']); ?>', 
                                                                    '<?php echo $product['price']; ?>', 
                                                                    '<?php echo $product['hsn_code']; ?>', 
                                                                    '<?php echo $product['category_id']; ?>', 
                                                                    '<?php echo htmlspecialchars($product['description']); ?>', 
                                                                    '<?php echo $product['image_url']; ?>')">Edit</a>
                                        </li>
                                        <li>
                                        <a class="dropdown-item text-danger" href="#" onclick="deleteProduct(<?php echo $product['id']; ?>)">Delete</a>

                                        </li>
                                    </ul>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Product Not Found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>


   <!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="add_product.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">HSN Code</label>
                        <input type="text" name="hsn_code" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select" required>
                            <?php
                            $categories->data_seek(0);
                            while ($row = $categories->fetch_assoc()): ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Product</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modify Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="modify_product.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="editProductId">
                    
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" id="editProductName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" name="price" id="editProductPrice" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">HSN Code</label>
                        <input type="text" name="hsn_code" id="editProductHSN" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" id="editProductCategory" class="form-select" required>
                            <?php
                            $categories->data_seek(0);
                            while ($row = $categories->fetch_assoc()): ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="editProductDescription" class="form-control" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control">
                        <input type="hidden" name="existing_image" id="existingProductImage">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
function openEditModal(id, name, price, hsn_code, category, description, image_url) {
    document.getElementById("editProductId").value = id;
    document.getElementById("editProductName").value = name;
    document.getElementById("editProductPrice").value = price;
    document.getElementById("editProductHSN").value = hsn_code;
    document.getElementById("editProductCategory").value = category;
    document.getElementById("editProductDescription").value = description;
    document.getElementById("existingProductImage").value = image_url;
    new bootstrap.Modal(document.getElementById("editProductModal")).show();
}
</script>
<script>
function deleteProduct(productId) {
    if (confirm("Are you sure you want to delete this product?")) {
        fetch("delete_product.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "id=" + productId
        })
        .then(response => response.text())
        .then(data => {
            if (data.trim() === "success") {
                alert("Product deleted successfully!");
                location.reload(); // Refresh the page after deletion
            } else {
                alert("Error deleting product.");
            }
        })
        .catch(error => console.error("Error:", error));
    }
}
</script>


</body>
</html>
