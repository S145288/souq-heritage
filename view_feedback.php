<?php
// view_feedback.php
// Reads all rows from the feedback table (SELECT) and shows them in a table.
require "db.php";

// SELECT query: newest feedback first
$result = $conn->query("SELECT * FROM feedback ORDER BY submitted_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Customer Feedback - Souq Heritage</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
  <h1 class="mb-4">Customer Feedback</h1>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Category</th><th>Rating</th><th>Comments</th><th>Date</th></tr>
      </thead>
      <tbody>
        <?php
        // Loop: one table row for each row found in the database
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["feedback_id"] . "</td>";
            echo "<td>" . htmlspecialchars($row["full_name"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["category"]) . "</td>";
            echo "<td>" . $row["rating"] . " / 5</td>";
            echo "<td>" . htmlspecialchars($row["comments"]) . "</td>";
            echo "<td>" . $row["submitted_at"] . "</td>";
            echo "</tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
  <a href="questionnaire.html" class="btn btn-primary">Back to questionnaire</a>
</div>
</body>
</html>
