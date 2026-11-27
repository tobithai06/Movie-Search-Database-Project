<?php
// Rydrek Harris - Individual Report

$results = [];
$error = "";

try {
    // PDO connection (simple)
    $dsn = "mysql:host=localhost;dbname=movieproject;charset=utf8mb4";
    $username = "root";
    $password = "";

    $pdo = new PDO($dsn, $username, $password);

    // SQL with JOIN + WHERE (required)
    $sql = "SELECT 
                movies.title,
                movies.genre,
                movies.year,
                reviews.rating,
                reviews.comment,
                users.name
            FROM reviews
            JOIN movies ON reviews.movie_id = movies.movie_id
            JOIN users ON reviews.user_id = users.user_id
            WHERE reviews.rating >= 8";

    // Prepared statement (required, but simple)
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    // Get results
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error = "Database error.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Rydrek Report</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
<div class="logo">🎬 Movieproject</div>
<nav>
<ul>
<li><a href="index.php">Home</a></li>
<li><a href="forms.php">Forms</a></li>
<li><a href="reports.php">Reports</a></li>
</ul>
</nav>
</header>

<section class="movies">
<h2>Reports</h2>

<div class="movie-grid">

    <!-- Existing reports (if any) -->

    <div class="movie-card">
        <h3>Rydrek Report</h3>
        <p>View high-rated movies with user reviews.</p>
        <a class="btn" href="rydrek_report.php">Open Report</a>
    </div>

</div>

</section>

<h2>High Rated Movies (Rating 8+)</h2>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<?php if (empty($results)): ?>
    <p>No results found.</p>
<?php else: ?>

<table border="1" cellpadding="10">
    <tr>
        <th>Movie</th>
        <th>Genre</th>
        <th>Year</th>
        <th>Rating</th>
        <th>Comment</th>
        <th>User</th>
    </tr>

    <?php foreach ($results as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row["title"]) ?></td>
            <td><?= htmlspecialchars($row["genre"]) ?></td>
            <td><?= htmlspecialchars($row["year"]) ?></td>
            <td><?= htmlspecialchars($row["rating"]) ?></td>
            <td><?= htmlspecialchars($row["comment"]) ?></td>
            <td><?= htmlspecialchars($row["name"]) ?></td>
        </tr>
    <?php endforeach; ?>

</table>

<?php endif; ?>

<footer>
<p>© 2026 Movieproject Database System</p>
</footer>

</body>
</html>