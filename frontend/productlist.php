<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Our Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
        }
        .product_page {
            display: flex;
            gap: 30px;
            margin-top: 30px;
        }
        .filterbox {
            flex: 1;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            height: fit-content;
        }
        .products {
            flex: 3;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        .productItem {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s;
        }
        .productItem:hover {
            transform: translateY(-5px);
        }
        .productItem img {
            height: 200px;
            object-fit: contain;
            margin-bottom: 15px;
        }
        .productItem h4 {
            font-size: 1rem;
            color: #6c757d;
        }
        .productItem h3 {
            font-size: 1.1rem;
            margin: 10px 0;
            color: #333;
        }
        .productItem button {
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <?php include "./components/navbar.php" ?>

    <div class="container product_page">
        <div class="filterbox">
            <h3>Categories</h3>
            <div id="categoryList"></div>
        </div>
        <div class="products" id="productList"></div>
    </div>

    <script>
        const categoryList = document.getElementById('categoryList');
        const productList = document.getElementById('productList');
        let categories = [];

        const fetchData = async (selectedCategories = []) => {
            const formData = new FormData();
            selectedCategories.forEach(cat => formData.append('categories[]', cat));

            const response = await fetch('fetch_products.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            if (data.error) {
                productList.innerHTML = `<p>${data.error}</p>`;
                return;
            }

            // Render categories (only first load)
            if (categories.length === 0) {
                categories = data.categories;
                categories.forEach(cat => {
                    const div = document.createElement('div');
                    div.innerHTML = `
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="${cat.id}" id="cat-${cat.id}">
                            <label class="form-check-label" for="cat-${cat.id}">${cat.name}</label>
                        </div>
                    `;
                    categoryList.appendChild(div);
                });

                // Add event listener for checkboxes
                document.querySelectorAll('.form-check-input').forEach(input => {
                    input.addEventListener('change', () => {
                        const checked = Array.from(document.querySelectorAll('.form-check-input:checked')).map(el => el.value);
                        fetchData(checked);
                    });
                });
            }

            // Render products
            productList.innerHTML = '';
            if (data.products.length === 0) {
                productList.innerHTML = '<p>No products found.</p>';
                return;
            }

            data.products.forEach(product => {
                const div = document.createElement('div');
                div.innerHTML = `
                    <form action="manage_cart.php" method="POST">
                        <div class="productItem">
                            <img src="${product.image_url}" alt="Product Image">
                            <h4>${product.category_name}</h4>
                            <p>Price: ₹${product.price} | Stock: ${product.stock_quantity}</p>
                            <h3><a href="product_detail.php?id=${product.id}">${product.name}</a></h3>

                            <input type="number" name="quantity" min="1" max="${product.stock_quantity}" value="1" class="form-control mb-2" required>
                            
                            <button name="addCart" class="btn btn-success w-100">Add to Cart</button>

                            <input type="hidden" name="product_title" value="${product.name}">
                            <input type="hidden" name="price" value="${product.price}">
                        </div>
                    </form>
                `;
                productList.appendChild(div);
            });
        };

        // Initial fetch
        fetchData();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
