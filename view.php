<?php
require_once 'includesInsert/db.php';

$title = 'All Movies';

$success = $_GET['success'] ?? '';
$failure = $_GET['failure'] ?? '';

// 1. prepare
$sql = "SELECT movie_id, title, release_year, 
        rated, imdb_rating
        FROM movies;";
$stmt = $pdo->prepare($sql);
// 2. bind (don't need since no WHERE, UPDATE, or INSERT)
// 3. execute
$stmt->execute();
$movies = $stmt->fetchAll();

?>

<!-- HTML -->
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

<!-- if success message, show it -->
<?php if($success){ ?>
<div class="alert alert-success">
    <?= htmlspecialchars($success) ?>
</div>
<?php }?>

<!-- if failure message show it -->
<?php if($failure){?>
<div class="alert alert-danger">
    <?= htmlspecialchars($failure) ?>
</div>
<?php }?>

<h1>All Movies</h1>
<!-- if there are movies returned from the query, show them -->
<?php if($movies){ ?>
<div class="card">
    <table>
        <thead>
            <tr>
                <th>- Title -</th>
                <th>- Year -</th>
                <th>- Rated -</th>
                <th>- IMDb Rating -</th>
                <th>- Actions -</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($movies as $movie){ ?>
            <tr>
                <td><?= htmlspecialchars($movie['title']) ?></td>
                <td style="text-align: center;"><?= htmlspecialchars($movie['release_year'] ?? '-') ?></td>
                <td style="text-align: center;"><?= htmlspecialchars($movie['rated'] ?? '-') ?></td>
                <td style="text-align: center;"><?= htmlspecialchars($movie['imdb_rating'] ?? '-') ?></td>
                <td>
					<a href="view_movie.php?id=<?= $movie['movie_id'] ?>">View</a>
                    <a href="edit_movie.php?id=<?= $movie['movie_id'] ?>">Edit</a>
                    <a href="delete_movie.php?id=<?= $movie['movie_id'] ?>">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php } ?>
<!-- otherwise, put this stuff -->
<?php if(!$movies){ ?>
<p>No movies yet. <a href="insert.php">Add the first one!</a></p>
<?php } ?>

<footer>
<p>© 2026 Movieproject Database System</p>
</footer>