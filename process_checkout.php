
<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Please submit the form first.");
}

$formType = $_POST["form_type"] ?? "";

$details = array();


if ($formType == "checkout") {

    $name = trim($_POST["full_name"] ?? "");
    $email = $_POST["email"] ?? "";
    $phone = $_POST["phone_number"] ?? "";
    $governorate = $_POST["governorate"] ?? "";
    $address = trim($_POST["delivery_address"] ?? "");
    $payment = $_POST["payment"] ?? "";

    if ($name == "" || $address == "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !in_array($governorate, array(
            "muscat", "dhofar", "batinah", "dakhiliyah"
        )) || $payment != "cash") {

        die("Invalid checkout information.");
    }

    $gift = "No";

    if (isset($_POST["gift_wrap"])) {
        $gift = "Yes";
    }

    $subtotal = 12.500 + 9.000;
    $deliveryFee = 2.000;
    $total = $subtotal + $deliveryFee;

    $title = "Checkout Summary";
    $backPage = "cart-checkout.html";

    $details = array(

        "Full Name" => $name,
        "Email" => $email,
        "Phone Number" => $phone,
        "Governorate" => $governorate,
        "Delivery Address" => $address,
        "Payment Method" => "Cash on Delivery",
        "Gift Wrapping" => $gift,
        "Subtotal (OMR)" => number_format($subtotal, 3),
        "Delivery Fee (OMR)" => number_format($deliveryFee, 3),
        "Grand Total (OMR)" => number_format($total, 3)
    );
}


else if ($formType == "calculator") {

    $pottery = filter_var($_POST["pottery"] ?? "",
        FILTER_VALIDATE_INT);

    $frankincense = filter_var($_POST["frankincense"] ?? "",
        FILTER_VALIDATE_INT);

    $silver = filter_var($_POST["silver"] ?? "",
        FILTER_VALIDATE_INT);

    $kumma = filter_var($_POST["kumma"] ?? "",
        FILTER_VALIDATE_INT);

    $age = filter_var($_POST["age"] ?? "",
        FILTER_VALIDATE_INT);

    $delivery = $_POST["delivery"] ?? "";

    $quantities = array(
        $pottery, $frankincense, $silver, $kumma
    );

    foreach ($quantities as $quantity) {

        if ($quantity === false ||
            $quantity < 0 || $quantity > 20) {

            die("Invalid product quantity.");
        }
    }

    if ($age === false || $age < 0 || $age > 120 ||
        !in_array($delivery, array("delivery", "pickup"))) {

        die("Invalid customer information.");
    }

    $quantity = $pottery + $frankincense + $silver + $kumma;

    if ($quantity == 0) {

        die("Please select at least one product.
             <a href='calculator.html'>Go Back</a>");
    }


    $subtotal = ($pottery * 12.500)
              + ($frankincense * 9.000)
              + ($silver * 25.000)
              + ($kumma * 15.000);


    $discount = 0;

    if ($age > 60 && $subtotal >= 20) {

        $discount = $subtotal * 0.10;
    }


    $deliveryFee = 0;

    if ($delivery == "delivery" && $subtotal < 30) {

        $deliveryFee = 2;
    }


    $giftFee = 0;

    if (isset($_POST["gift"])) {

        $giftFee = 1;
    }


    $total = $subtotal - $discount
           + $deliveryFee + $giftFee;

    $title = "Bill Summary";
    $backPage = "calculator.html";

    $details = array(

        "Bahla Clay Pot - Quantity" => $pottery,
        "Frankincense Box - Quantity" => $frankincense,
        "Silver Pendant - Quantity" => $silver,
        "Omani Kumma - Quantity" => $kumma,

        "Subtotal (OMR)" => number_format($subtotal, 3),
        "Discount (OMR)" => number_format($discount, 3),
        "Delivery Fee (OMR)" => number_format($deliveryFee, 3),
        "Gift Wrapping (OMR)" => number_format($giftFee, 3),
        "Grand Total (OMR)" => number_format($total, 3)
    );
}

else {

    die("Invalid form.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8" />

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0" />

    <title>Order Results - Souq Heritage</title>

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

            <a class="nav-link text-white"
               href="shop.php">Shop</a>

            <a class="nav-link text-white"
               href="cart-checkout.html">Cart</a>

            <a class="nav-link text-white"
               href="calculator.html">Calculator</a>

        </div>

    </nav>

    

    <div class="container my-4">

        <h2><?php echo $title; ?></h2>

        <?php if ($formType == "checkout") { ?>

            <p>This is a sample order. No real payment is processed.</p>

        <?php } ?>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>
                        <th>Details</th>
                        <th>Result</th>
                    </tr>

                </thead>

                <tbody>

                    <?php

                    foreach ($details as $key => $value) {

                        if ($key == "Grand Total (OMR)") {

                            echo "<tr class='table-warning'>";

                        } else {

                            echo "<tr>";
                        }

                        echo "<td>" .
                             htmlspecialchars($key) .
                             "</td>";

                        echo "<td>" .
                             htmlspecialchars((string)$value) .
                             "</td>";

                        echo "</tr>";
                    }

                    ?>

                </tbody>

            </table>

        </div>

        <a href="<?php echo $backPage; ?>"
           class="btn btn-secondary">
            Go Back
        </a>

        <a href="shop.php" class="btn btn-primary">
            Continue Shopping
        </a>

    </div>

    

    <div class="bg-dark text-white text-center p-3">

        <p>&copy; 2026 Souq Heritage - Sultan Qaboos University, COMP3700</p>

    </div>

</body>

</html>
