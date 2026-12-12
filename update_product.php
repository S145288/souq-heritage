
<?php

require_once "db.php";

$id = intval($_GET["id"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $category = $_POST["category"];
    $price = $_POST["price"];

    if ($name == "" || !is_numeric($price) || $price <= 0) {
        die("Invalid product information");
    }

    $sql = "UPDATE products
            SET name = ?, category = ?, price = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("ssdi", $name, $category, $price, $id);

    $stmt->execute();

    header("Location: shop.php");
    exit();
}

$sql = "SELECT * FROM products WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8" />

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0" />

    <title>Update Product - Souq Heritage</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet" />

</head>

<body>

    <div class="bg-warning text-center p-3">

        <img src="images/LOGO.jpeg" width="100"
             alt="Souq Heritage logo" />

        <h1>Souq Heritage</h1>

        <p>Authentic Omani crafts, directly from the artisans</p>

    </div>

    <nav class="navbar navbar-dark bg-dark">

        <div class="container-fluid">

            <a class="navbar-brand" href="index.html">Home</a>

            <a class="nav-link text-white" href="shop.php">Shop</a>

            <a class="nav-link text-white"
               href="cart-checkout.html">Cart</a>

        </div>

    </nav>

    <div class="container my-4">

        <h2>Update Product</h2>

        <form method="POST"
              action="update_product.php?id=<?php echo $id; ?>"
              class="bg-light p-3 border rounded">

            <label class="form-label">Product Name:</label>

            <input type="text" name="name"
                   class="form-control mb-3"
                   value="<?php echo htmlspecialchars($product['name']); ?>"
                   required />

            <label class="form-label">Category:</label>

            <input type="text" name="category"
                   class="form-control mb-3"
                   value="<?php echo htmlspecialchars($product['category']); ?>"
                   required />

            <label class="form-label">Price (OMR):</label>

            <input type="number" name="price"
                   class="form-control mb-3"
                   min="0.001" step="0.001"
                   value="<?php echo $product['price']; ?>"
                   required />

            <input type="submit" value="Update Product"
                   class="btn btn-warning" />

            <a href="shop.php" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

    <div class="bg-dark text-white text-center p-3">

        <p>&copy; 2026 Souq Heritage - Sultan Qaboos University, COMP3700</p>

    </div>

</body>

</html>
