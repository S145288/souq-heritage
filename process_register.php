<?php
// Read form fields sent with POST
$fullname  = isset($_POST["fullname"]) ? trim($_POST["fullname"]) : "";
$email     = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$password  = isset($_POST["password"]) ? $_POST["password"] : "";
$usertype  = isset($_POST["usertype"]) ? trim($_POST["usertype"]) : "buyer";
$region    = isset($_POST["region"]) ? trim($_POST["region"]) : "";
$specialty = isset($_POST["specialty"]) ? trim($_POST["specialty"]) : "";

// Connect to MySQL database
$servername = "localhost";
$username   = "root";
$passwordDb = "";
$dbname     = "souq_heritage";

$conn = mysqli_connect($servername, $username, $passwordDb, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$errors = array();
if (strlen($fullname) < 3) {
    $errors[] = "Full name must be at least 3 characters.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}
if (strlen($password) < 8) {
    $errors[] = "Password must be at least 8 characters.";
}
if ($usertype === "artisan" && ($region === "" || $specialty === "")) {
    $errors[] = "Region and craft specialty are required for artisans.";
}

$insertedArtisan = false;
if (count($errors) === 0 && $usertype === "artisan") {
    $safeName      = mysqli_real_escape_string($conn, $fullname);
    $safeRegion    = mysqli_real_escape_string($conn, $region);
    $safeSpecialty = mysqli_real_escape_string($conn, $specialty);

    $sql = "INSERT INTO artisans (artisan_name, region, specialty) VALUES ('$safeName', '$safeRegion', '$safeSpecialty')";
    if (mysqli_query($conn, $sql)) {
        $insertedArtisan = true;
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
    <title>Souq Heritage - Registration Result</title>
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
                    <h2 class="h5">Registration Error</h2>
                    <ul class="mb-0">
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <a href="login-register.html" class="btn btn-secondary">Go Back</a>
            <?php else: ?>
                <div class="alert alert-success">
                    <?php echo $insertedArtisan ? "Artisan saved to the artisans table!" : "Buyer registration received!"; ?>
                </div>

                <h2 class="h4 fw-bold text-danger mb-3">Registration Summary</h2>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Field</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Full Name</td><td><?php echo htmlspecialchars($fullname); ?></td></tr>
                        <tr><td>Email</td><td><?php echo htmlspecialchars($email); ?></td></tr>
                        <tr><td>Account Type</td><td><?php echo htmlspecialchars($usertype); ?></td></tr>
                        <?php if ($usertype === "artisan"): ?>
                            <tr><td>Region / City</td><td><?php echo htmlspecialchars($region); ?></td></tr>
                            <tr><td>Craft Specialty</td><td><?php echo htmlspecialchars($specialty); ?></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <a href="artisans.php" class="btn btn-danger">View Artisans</a>
                <a href="login-register.html" class="btn btn-outline-secondary">Register Another</a>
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