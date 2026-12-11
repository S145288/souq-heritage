<?php

require_once "db.php";
require_once "Product.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["newName"]);
    $category = $_POST["newCategory"];
    $price = $_POST["newPrice"];

    if ($name != "" && is_numeric($price) && $price > 0) {

        $sql = "INSERT INTO products (name, category, price)
                VALUES (?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("ssd", $name, $category, $price);

        $stmt->execute();

        $stmt->close();

        header("Location: shop.php");
        exit();
    }
}

$products = array();

$sql = "SELECT * FROM products";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {

    $products[] = new Product(
        $row["id"],
        $row["name"],
        $row["category"],
        $row["price"]
    );
}

function displayProducts($products) {

    if (count($products) == 0) {

        echo "<tr><td colspan='5'>No products found</td></tr>";

    } else {

        foreach ($products as $product) {

            echo "<tr>";

            echo "<td>" . htmlspecialchars($product->getName()) . "</td>";

            echo "<td>" . htmlspecialchars($product->getCategory()) . "</td>";

            echo "<td>" . number_format($product->getPrice(), 3) . "</td>";

            echo "<td>
                  <a class='btn btn-warning btn-sm'
                  href='update_product.php?id=" .
                  $product->getId() . "'>Update</a>
                  </td>";

            echo "<td>
                  <a class='btn btn-danger btn-sm'
                  href='delete_product.php?id=" .
                  $product->getId() . "'>Delete</a>
                  </td>";

            echo "</tr>";
        }
    }
}

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Shop - Souq Heritage</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>

    
    <div id="header" class="container-fluid bg-warning text-dark text-center p-3">
        <img src="images/LOGO.jpeg" class="img-fluid rounded"
             width="100" alt="Souq Heritage logo" />
        <h1>Souq Heritage</h1>
        <p>Authentic Omani crafts, directly from the artisans</p>
    </div>

    
    <nav id="menu" class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">

            <a class="navbar-brand" href="index.html">Souq Heritage</a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu" aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="shop.php">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="artisans.html">Artisans</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login-register.html">Login/Register</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add-product.html">Add Product</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart-checkout.html">Cart</a>
                    </li>

                    
                    <li class="nav-item">
                        <a class="nav-link" href="calculator.html">Calculator</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="about.html">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.html">Contact Us</a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    
    <div id="main" class="container my-4">

        <h2 class="text-center">Shop Omani Products</h2>

        <p class="text-center">
            Explore traditional Omani pottery, frankincense,
            silver and clothing.
        </p>

        
        <h3>Search and Filter</h3>

       <form id="searchForm" class="bg-light p-3 border rounded"
      action="search_products.php" method="GET">

            <label for="search" class="form-label">
                Product name:
            </label>
            <input type="text" id="search" name="product_name"
                   class="form-control mb-3" />

            <label for="category" class="form-label">Category:</label>
            <select id="category" name="category" class="form-select mb-3">
                <option value="all">All Products</option>
                <option value="pottery">Pottery</option>
                <option value="frankincense">Frankincense</option>
                <option value="silver">Silver</option>
                <option value="clothing">Clothing</option>
            </select>

            <label for="minPrice" class="form-label">
            Minimum price:
            </label>

            <input type="number" id="minPrice"
            name="minimum_price"
            class="form-control mb-3"
            min="0" step="0.001" />

            <label for="maxPrice" class="form-label">Maximum price:</label>
            <input type="number" id="maxPrice"
                   name="maximum_price"
                   class="form-control mb-3"
                   min="0" step="0.001" />
        </form>

                <option value="20">OMR 20</option>
                <option value="30">OMR 30</option>
            </select>

            <input type="submit" value="Search" class="btn btn-primary" />

            <a href="shop.php" class="btn btn-secondary">Clear</a>
        </form>

        
        <h2 class="text-center mt-4">Our Products</h2>

        <div class="row">

            <!-- Product 1 -->
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card h-100">
                    <img src="images/artisan3.png"
                         class="card-img-top img-fluid"
                         alt="Bahla Clay Pot" />

                    <div class="card-body text-center">
                        <h3 class="h5">Bahla Clay Pot</h3>
                        <p>OMR 12.500</p>
                    </div>
                </div>
            </div>

            
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card h-100">
                    <img src="images/Frankincense.png"
                         class="card-img-top img-fluid"
                         alt="Frankincense Box" />

                    <div class="card-body text-center">
                        <h3 class="h5">Frankincense Box</h3>
                        <p> 9.000</p>
                    </div>
                </div>
            </div>

            
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card h-100">
                    <img src="images/Silver.png"
                         class="card-img-top img-fluid"
                         alt="Omani silver pendant" />

                    <div class="card-body text-center">
                        <h3 class="h5">Silver Pendant</h3>
                        <p>OMR 25.000</p>
                    </div>
                </div>
            </div>

            
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card h-100">
                    <img src="images/Kumma.png"
                         class="card-img-top img-fluid"
                         alt="Traditional Omani kumma" />

                    <div class="card-body text-center">
                        <h3 class="h5">Omani Kumma</h3>
                        <p>OMR 15.000</p>
                    </div>
                </div>
            </div>

        </div>

        <p class="text-center">
            <a href="cart-checkout.html" class="btn btn-success">
                View Sample Cart
            </a>
        </p>


        
        <h2 class="mt-5">Product Table</h2>

        <p>
            Search results and new products will appear in this table.
        </p>

        <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">

        <thead class="table-dark">
            <tr>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price (OMR)</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
        </thead>

        <tbody>

            <?php
            displayProducts($products);
            ?>

        </tbody>

    </table>
</div>
        


        
        <h3 class="mt-4">Add New Product</h3>

        <form id="addForm" class="bg-light p-3 border rounded" action="shop.php" method="POST">

            <label for="newName" class="form-label">
                Product Name:
            </label>

            <input type="text" id="newName" name="newName"
            class="form-control mb-3"
            required="required" />

            <label for="newCategory" class="form-label">
                Category:
            </label>

            <select id="newCategory" name="newCategory " class="form-select mb-3">
                <option value="Pottery">Pottery</option>
                <option value="Frankincense">Frankincense</option>
                <option value="Silver">Silver</option>
                <option value="Clothing">Clothing</option>
            </select>

            <label for="newPrice" class="form-label">
                Price (OMR):
            </label>

            <input type="number" id="newPrice" name="newPrice"
            class="form-control mb-3"
            min="0.001" step="0.001"
            required="required" />

            <input type="submit" value="Add Product"
                   class="btn btn-success" />

        </form>
        

    </div>


    
    <div id="footer" class="container-fluid bg-dark text-white text-center p-3">

        <p>
            &copy; 2026 Souq Heritage -
            Sultan Qaboos University, COMP3700
        </p>

        <p>
            Email:
            <a href="mailto:souqheritage.team@gmail.com"
               class="text-white">
                souqheritage.team@gmail.com
            </a>
        </p>

        <p>
            <a href="index.html" class="text-white">Home</a> |
            <a href="shop.php" class="text-white">Shop</a> |
            <a href="about.html" class="text-white">About Us</a> |
            <a href="contact.html" class="text-white">Contact Us</a>
        </p>

    </div>


    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>


    
    <script type="text/javascript">

        // Product constructor
        // Creates a product object with three properties.
        function Product(name, category, price) {
            this.name = name;
            this.category = category;
            this.price = price;
        }


        
        var products = [
            new Product("Bahla Clay Pot", "Pottery", 12.500),
            new Product("Frankincense Box", "Frankincense", 9.000),
            new Product("Silver Pendant", "Silver", 25.000),
            new Product("Omani Kumma", "Clothing", 15.000)
        ];


        
        function displayProducts(list) {

            var table = document.getElementById("productTable");

            
            table.innerHTML = "";

            
            for (var i = 0; i < list.length; i++) {

                
                var row = table.insertRow();

                
                var cell1 = row.insertCell(0);
                var cell2 = row.insertCell(1);
                var cell3 = row.insertCell(2);

                
                cell1.textContent = list[i].name;
                cell2.textContent = list[i].category;
                cell3.textContent = list[i].price.toFixed(3);
            }
        }


        
        function addProduct() {

            
            var name = document.getElementById("newName").value;

            var category = document.getElementById("newCategory").value;

            var price = Number(document.getElementById("newPrice").value);

            
            var newProduct = new Product(name, category, price);

            
            products.push(newProduct);

            
            displayProducts(products);

            
            document.getElementById("addForm").reset();

            
            document.getElementById("searchForm").reset();

            alert("Product added successfully!");
        }


        
        function searchProducts() {

           
            var name = document.getElementById("search").value.toLowerCase();

            var category = document.getElementById("category").value;

            var price = document.getElementById("price").value;

            
            var results = [];

            
            for (var i = 0; i < products.length; i++) {

                var product = products[i];

                
                var nameMatch =
                    product.name.toLowerCase().indexOf(name) != -1;

                
                var categoryMatch =
                    category == "all" ||
                    product.category.toLowerCase() == category;

                
                var priceMatch =
                    price == "all" ||
                    product.price <= Number(price);

                
                if (nameMatch && categoryMatch && priceMatch) {
                    results.push(product);
                }
            }

            
            displayProducts(results);
        }


        
        displayProducts(products);

    </script>
    

</body>
</html>
