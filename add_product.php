<?php
// Read POST inputs from add-product.html
$productName = isset($_POST["productName"]) ? trim($_POST["productName"]) : "";
$category    = isset($_POST["category"]) ? trim($_POST["category"]) : "";
$price       = isset($_POST["price"]) ? trim($_POST["price"]) : "";
$stock       = isset($_POST["stock"]) ? trim($_POST["stock"]) : "0";
$artisanId   = isset($_POST["artisan_id"]) ? trim($_POST["artisan_id"]) : "1";
$description = isset($_POST["description"]) ? trim($_POST["description"]) : "";

// Connect to MySQL database
$servername = "localhost";
$username   = "root";
$passwordDb = "";
$dbname     = "souq_heritage";

$conn = mysqli_connect($servername, $username, $passwordDb, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$numPrice = floatval($price);
$numStock = intval($stock);
$numArtId = intval($artisanId);

$errors = array();
if ($productName === "") {
    $errors[] = "Product name is required.";
}
if ($category === "") {
    $errors[] = "Category is required.";
}
if (!is_numeric($price) || $numPrice <= 0) {
    $errors[] = "Price must be greater than 0.";
}
if ($numStock < 0) {
    $errors[] = "Stock cannot be negative.";
}
if ($numArtId <= 0) {
    $errors[] = "Artisan ID must be a positive number.";
}

$inserted = false;
if (count($errors) === 0) {
    $safeName = mysqli_real_escape_string($conn, $productName);
    $safeCat  = mysqli_real_escape_string($conn, $category);

    $sql = "INSERT INTO products (name, category, price, stock, artisan_id) VALUES ('$safeName', '$safeCat', $numPrice, $numStock, $numArtId)";
    if (mysqli_query($conn, $sql)) {
        $inserted = true;
    } else {
        $errors[] = "Database insert failed: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Souq Heritage - Add Product Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">

    <div id="header" class="container-fluid bg-warning text-dark text-center p-3">
        <img src="images/LOGO.jpeg" class="img-fluid rounded" width="100" alt="Souq Heritage logo" />
        <h1>Souq Heritage</h1>
        <p>Authentic Omani crafts, directly from the artisans</p>
    </div>

    <main class="container my-4 flex-grow-1">
        <div class="bg-white border rounded p-4 shadow-sm">
            <?php if (count($errors) > 0): ?>
                <div class="alert alert-danger">
                    <h2 class="h5">Product Not Added</h2>
                    <ul class="mb-0">
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <a href="add-product.html" class="btn btn-secondary">Go Back</a>
            <?php else: ?>
                <?php if ($inserted): ?>
                    <div class="alert alert-success">Product saved to the products table!</div>
                <?php endif; ?>

                <h2 class="h4 fw-bold text-danger mb-3">Added Product Summary</h2>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Field</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Product Name</td><td><?php echo htmlspecialchars($productName); ?></td></tr>
                        <tr><td>Category</td><td><?php echo htmlspecialchars($category); ?></td></tr>
                        <tr><td>Price (OMR)</td><td><?php echo number_format($numPrice, 3); ?></td></tr>
                        <tr><td>Stock</td><td><?php echo $numStock; ?></td></tr>
                        <tr><td>Artisan ID</td><td><?php echo $numArtId; ?></td></tr>
                        <tr><td>Description</td><td><?php echo htmlspecialchars($description); ?></td></tr>
                    </tbody>
                </table>

                <a href="add-product.html" class="btn btn-danger">Add Another Product</a>
                <a href="artisans.php" class="btn btn-outline-dark">View Artisans</a>
            <?php endif; ?>
        </div>
    </main>

    <div id="footer" class="container-fluid bg-dark text-white text-center p-3">
        <p>&copy; 2026 Souq Heritage - Sultan Qaboos University, COMP3700</p>
    </div>

    <?php
    mysqli_close($conn);
    ?>
</body>
</html>