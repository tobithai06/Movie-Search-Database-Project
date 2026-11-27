<?php
require_once 'includesInsert/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if(!$id){
    redirect('movies.php', ['failure'=>'Invalid movie.']);
}

$sql = "SELECT movies.*,
        GROUP_CONCAT(genre_name 
        ORDER BY genre_name 
        SEPARATOR ', ') AS genre
        FROM movies
        LEFT JOIN movie_genres USING(movie_id)
        LEFT JOIN genres USING(genre_id)
        WHERE movie_id = :id
        GROUP BY movie_id;";
$stmt = $pdo->prepare($sql);
$stmt->bindParam('id', $id);
$stmt->execute();
$movie = $stmt->fetch();

if(!$movie){
    redirect('view.php', ['failure'=>'Movie not found.']);
}

$title = htmlspecialchars($movie['title']);
$poster = $movie['poster_url'] ?
          htmlspecialchars($movie['poster_url']) :
        'https://placehold.co/300x450?text=No+Poster';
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

</section>

<div class="breadcrumb">
    <a href="view.php">All Movies</a> &rsaquo; <?= htmlspecialchars($movie['title']) ?>
</div>

<h1><?= htmlspecialchars($movie['title']) ?></h1>

<p class="subtitle">
<a href="edit_movie.php?id=<?= $id ?>">Edit</a> &nbsp; | &nbsp; <a href="delete_movie.php?id=<?= $id ?>">Delete</a></p>

<div class="card" style="display: flex; gap: 2rem; align-items: flex-start">
    <img src="<?= $poster ?>"
         alt="Poster for <?= htmlspecialchars($movie['title']) ?>"
         style="width: 200px; border-radius: 6px; flex-shrink: 0;">
    
    <div style="flex: 1;">
        <dl class="detail-list">
            <dt>Release Year</dt>
            <dd><?= htmlspecialchars($movie['release_year'] ?? 'Unknown') ?></dd>
            <dt>Rated</dt>
            <dd><?=htmlspecialchars($movie['rated'] ?? 'Unknown') ?></dd>
            <dt>Runtime</dt>
            <dd><?= htmlspecialchars($movie['runtime'] ?? 'Unknown') ?></dd>
            <dt>Director</dt>
            <dd><?= htmlspecialchars($movie['director'] ?? 'Unknown') ?></dd>
            <dt>Genre(s)</dt>
            <dd><?= $movie['genre'] ? htmlspecialchars($movie['genre']) : 'Unknown' ?></dd>
            <?php if($movie['imdb_rating']){ ?>
            <dt>IMDb Rating</dt>
            <dd><?= htmlspecialchars($movie['imdb_rating']).'/10 ('.number_format($movie['imdb_votes']).' votes)' ?></dd>
            <?php } ?>
        </dl>
        <?php if($movie['description']){ ?>
            <p style="margin-top: 1rem;"><?= htmlspecialchars($movie['description'] ?? '') ?></p>
        <?php } ?>
    </div>
</div>

<p style="margin-top: 1rem;"><a href="view.php">&larr; Back to all movies</a></p>

<footer>
<p>© 2026 Movieproject Database System</p>
</footer>