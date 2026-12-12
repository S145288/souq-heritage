<?php
// Connect to MySQL database
$servername = "localhost";
$username   = "root";
$passwordDb = "";
$dbname     = "souq_heritage";

$conn = mysqli_connect($servername, $username, $passwordDb, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch all rows from artisans table
$sql    = "SELECT artisan_id, artisan_name, region, specialty FROM artisans ORDER BY artisan_id ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Souq Heritage - Artisans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">

    <div id="header" class="container-fluid bg-warning text-dark text-center p-3">
        <img src="images/LOGO.jpeg" class="img-fluid rounded" width="100" alt="Souq Heritage logo" />
        <h1>Souq Heritage</h1>
        <p>Authentic Omani crafts, directly from the artisans</p>
    </div>

    <nav id="menu" class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.html">Souq Heritage</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="shop.html">Shop</a></li>
                    <li class="nav-item"><a class="nav-link active" href="artisans.php">Artisans</a></li>
                    <li class="nav-item"><a class="nav-link" href="login-register.html">Login/Register</a></li>
                    <li class="nav-item"><a class="nav-link" href="add-product.html">Add Product</a></li>
                    <li class="nav-item"><a class="nav-link" href="cart-checkout.html">Cart</a></li>
                    <li class="nav-item"><a class="nav-link" href="calculator.html">Calculator</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.html">Contact Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="funpage.html">funpage</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <div class="bg-white border rounded p-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h3 fw-bold text-danger mb-0">Artisans Directory</h2>
                <a href="login-register.html" class="btn btn-danger btn-sm">+ Add Artisan</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Artisan ID</th>
                            <th>Artisan Name</th>
                            <th>Region</th>
                            <th>Craft Specialty</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row["artisan_id"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["artisan_name"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["region"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["specialty"]) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center text-muted'>No artisans found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="footer" class="container-fluid bg-dark text-white text-center p-3">
        <p>&copy; 2026 Souq Heritage - Sultan Qaboos University, COMP3700</p>
        <p>Email: <a href="mailto:souqheritage.team@gmail.com" class="text-white">souqheritage.team@gmail.com</a></p>
        <p>
            <a href="index.html" class="text-white">Home</a> |
            <a href="shop.html" class="text-white">Shop</a> |
            <a href="about.html" class="text-white">About Us</a> |
            <a href="contact.html" class="text-white">Contact Us</a>
        </p>
    </div>

    <?php
    mysqli_close($conn);
    ?>
</body>
</html>