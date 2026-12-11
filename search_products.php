
<?php

require_once "db.php";

$name = $_GET["product_name"] ?? "";
$category = $_GET["category"] ?? "all";
$min = $_GET["minimum_price"] ?? "";
$max = $_GET["maximum_price"] ?? "all";

$name = "%" . $name . "%";

if ($min == "") {
    $min = 0;
}

if ($max == "all") {
    $max = 9999999;
}

$sql = "SELECT * FROM products
        WHERE name LIKE ?
        AND (category = ? OR ? = 'all')
        AND price BETWEEN ? AND ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("sssdd",
    $name, $category, $category, $min, $max
);

$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8" />

    <title>Search Products - Souq Heritage</title>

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

            <a class="nav-link text-white" href="cart-checkout.html">Cart</a>

        </div>

    </nav>

    <div class="container my-4">

        <h2>Search Results</h2>

        <table class="table table-bordered table-striped">

            <thead class="table-dark">
                <tr>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price (OMR)</th>
                </tr>
            </thead>

            <tbody>

                <?php

                if ($result->num_rows > 0) {

                    while ($row = $result->fetch_assoc()) {

                        echo "<tr>";

                        echo "<td>" .
                             htmlspecialchars($row["name"]) .
                             "</td>";

                        echo "<td>" .
                             htmlspecialchars($row["category"]) .
                             "</td>";

                        echo "<td>" .
                             number_format($row["price"], 3) .
                             "</td>";

                        echo "</tr>";
                    }

                } else {

                    echo "<tr>";
                    echo "<td colspan='3'>No products found</td>";
                    echo "</tr>";
                }

                ?>

            </tbody>

        </table>

        <a href="shop.php" class="btn btn-secondary">
            Back to Shop
        </a>

    </div>

    <div class="bg-dark text-white text-center p-3">

        <p>&copy; 2026 Souq Heritage - Sultan Qaboos University, COMP3700</p>

    </div>

</body>

</html>
