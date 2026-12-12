<?php
$playerName  = isset($_POST["player_name"]) ? trim($_POST["player_name"]) : "";
$playerScore = isset($_POST["player_score"]) ? intval($_POST["player_score"]) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Souq Heritage - Score Summary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">
    <main class="container my-5 flex-grow-1">
        <div class="bg-white border rounded p-4 shadow-sm">
            <h1 class="h3 fw-bold text-danger mb-3">Omani Craft Game - Score Summary</h1>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Field</th>
                        <th>Value</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Player Name</td><td><?php echo htmlspecialchars($playerName); ?></td></tr>
                    <tr><td>Score</td><td><?php echo $playerScore; ?> / 30</td></tr>
                </tbody>
            </table>
            <a href="funpage.html" class="btn btn-danger">Play Again</a>
            <a href="index.html" class="btn btn-secondary">Back to Home</a>
        </div>
    </main>
</body>
</html>