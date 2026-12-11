<?php
// process_form.php
// A simple, reusable script for the index / about / contact forms.
// It shows whatever the form sent, in a table (no database needed).
// Usage: <form action="process_form.php" method="post"> ... </form>
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Received - Souq Heritage</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
  <h1 class="mb-4">Thank you! We received your message</h1>
  <table class="table table-bordered table-striped">
    <thead class="table-dark"><tr><th>Field</th><th>Value</th></tr></thead>
    <tbody>
      <?php
      // Loop over every field the form sent: the name and the value
      foreach ($_POST as $field => $value) {
          echo "<tr><td>" . htmlspecialchars($field) . "</td><td>" . htmlspecialchars($value) . "</td></tr>";
      }
      ?>
    </tbody>
  </table>
  <a href="index.html" class="btn btn-primary">Back to home</a>
</div>
</body>
</html>
