<?php
// Name: Tobi Thai

require_once 'includesInsert/db.php';

$sql = "SELECT m.title, g.genre_name, m.imdb_rating
        FROM movies m
        JOIN movie_genres mg ON m.movie_id = mg.movie_id
        JOIN genres g ON mg.genre_id = g.genre_id
        WHERE g.genre_name = :genre
        ORDER BY m.imdb_rating DESC"; 

$stmt = $pdo->prepare($sql);
$stmt->execute(['genre' => 'Fantasy']);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MovieHub Forms</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<header>

<div class="logo">
🎬 MovieHub
</div>

<nav>
<ul>
<li><a href="index.php">Home</a></li>
<li><a href="forms.php">Forms</a></li>
<li><a href="reports.php">Reports</a></li>
</ul>
</nav>

</header>


<section class="movies">

<h2>Database Reports</h2>

<div class="movie-grid">

<div class="movie-card">
<h3>View All Reports</h3>
<p>Come view the reports.</p>
<a class="btn" href="reports.php">Open Reports</a>
</div>

<div class="movie-card">
<h3>Movie Catalog</h3>
<p>View all movies in the database.</p>
<a class="btn" href="view.php">View Movies</a>
</div>

</div>

</section>

<h2>Top Rated Fantasy Movies</h2>
<h4>Report by: Tobi Thai</h4>

<?php if ($results): ?>
<table border="1">
    <tr>
        <th>Movie Title</th>
        <th>Genre</th>
        <th>IMDb Rating</th>
    </tr>

    <?php foreach ($results as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= htmlspecialchars($row['genre_name']) ?></td>
        <td><?= htmlspecialchars($row['imdb_rating'] ?? 'No Ratings Yet') ?></td>
    </tr>
    <?php endforeach; ?>

</table>
<?php else: ?>
    <p>No fantasy movies found.</p>
<?php endif; ?>