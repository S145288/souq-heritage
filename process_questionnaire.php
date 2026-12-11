<?php
// process_questionnaire.php
// Receives the questionnaire form, saves it into the feedback table,
// then shows the submitted data in a table.
require "db.php";

// 1. Only accept data sent by the form (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: questionnaire.html");
    exit;
}

// 2. Read the values sent by the form (trim removes extra spaces)
$full_name = trim($_POST["fullName"] ?? "");
$email     = trim($_POST["email"] ?? "");
$phone     = trim($_POST["phone"] ?? "");
$category  = trim($_POST["category"] ?? "");
$rating    = (int)($_POST["rating"] ?? 0);
$subscribe = isset($_POST["subscribe"]) ? 1 : 0;   // checkbox: ticked = 1
$comments  = trim($_POST["comments"] ?? "");

// 3. Simple server-side check (in case JavaScript was bypassed)
if ($full_name === "" || $email === "" || $category === "" || $rating < 1 || $rating > 5) {
    die("Invalid data. Please go back and fill the form correctly.");
}

// 4. Insert into the database. The ? marks are filled safely by bind_param
$stmt = $conn->prepare(
    "INSERT INTO feedback (full_name, email, phone, category, rating, subscribe, comments)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
// s = text, i = number (7 values: s s s s i i s)
$stmt->bind_param("ssssiis", $full_name, $email, $phone, $category, $rating, $subscribe, $comments);
$saved = $stmt->execute();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Thank You - Souq Heritage</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
  <?php if ($saved) { ?>
    <div class="alert alert-success">Thank you! Your feedback was saved.</div>
    <table class="table table-bordered table-striped">
      <tr><th>Name</th><td><?= htmlspecialchars($full_name) ?></td></tr>
      <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
      <tr><th>Phone</th><td><?= htmlspecialchars($phone) ?></td></tr>
      <tr><th>Favourite category</th><td><?= htmlspecialchars($category) ?></td></tr>
      <tr><th>Rating</th><td><?= $rating ?> / 5</td></tr>
      <tr><th>Newsletter</th><td><?= $subscribe ? "Yes" : "No" ?></td></tr>
      <tr><th>Comments</th><td><?= htmlspecialchars($comments) ?></td></tr>
    </table>
  <?php } else { ?>
    <div class="alert alert-danger">Sorry, something went wrong while saving.</div>
  <?php } ?>
  <a href="view_feedback.php" class="btn btn-primary">View all feedback</a>
  <a href="index.html" class="btn btn-outline-secondary">Back to home</a>
</div>
</body>
</html>
