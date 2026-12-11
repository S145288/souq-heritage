
<?php

require_once "db.php";

$id = intval($_GET["id"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $sql = "DELETE FROM products WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $id);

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

    <title>Delete Product - Souq Heritage</title>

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

        <h2>Delete Product</h2>

        <p>Are you sure you want to delete this product?</p>

        <table class="table table-bordered">

            <thead class="table-dark">

                <tr>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price (OMR)</th>
                </tr>

            </thead>

            <tbody>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($product["name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($product["category"]); ?>
                    </td>

                    <td>
                        <?php echo number_format($product["price"], 3); ?>
                    </td>

                </tr>

            </tbody>

        </table>

        <form method="POST"
              action="delete_product.php?id=<?php echo $id; ?>">

            <input type="submit" value="Delete Product"
                   class="btn btn-danger" />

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
