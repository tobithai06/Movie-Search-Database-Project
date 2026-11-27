<?php
require_once 'includesInsert/db.php';

// ===== QUERY VARIABLES =====
$queryErrors = [];
$querySuccess = "";
$genre = $director = $rating = "";
$results = [];

// Helper function
function clean_input($data) {
    return htmlspecialchars(trim($data));
}

// ===== QUERY FORM LOGIC =====
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['searchBtn'])) {

    // Get values
    $genre = clean_input($_POST['genre']);
    $director = clean_input($_POST['director']);
    $rating = clean_input($_POST['rating']);

    // Validation
    if (empty($genre)) {
        $queryErrors['genre'] = "Genre is required";
    }

    // Only run if there are no errors
    if (empty($queryErrors)) {
        
        // Updated SQL to join the genre tables correctly
        $sql = "SELECT m.*, g.genre_name 
                FROM movies m
                JOIN movie_genres mg ON m.movie_id = mg.movie_id
                JOIN genres g ON mg.genre_id = g.genre_id
                WHERE g.genre_name = :genre";

        if (!empty($director)) {
            $sql .= " AND m.director LIKE :director";
        }

        if (!empty($rating)) {
            $sql .= " AND m.imdb_rating >= :rating";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':genre', $genre);

        if (!empty($director)) {
            $stmt->bindValue(':director', "%$director%");
        }

        if (!empty($rating)) {
            $stmt->bindValue(':rating', $rating);
        }

        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($results) > 0) {
            $querySuccess = "Found " . count($results) . " movies.";
        } else {
            $querySuccess = "No movies match your search.";
        }
    }
}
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

<h2>Database Forms</h2>

<div class="movie-grid">

<div class="movie-card">
<h3>Query Searching Movie Database</h3>
<p>Write a movie review.</p>
<a class="btn" href="forms.php">Open Form</a>
</div>

<div class="movie-card">
<h3>Update Existing Record</h3>
<p>Write a movie review.</p>
<a class="btn" href="update.php">Open Form</a>
</div>

<div class="movie-card">
<h3>Insert New Record</h3>
<p>Add a new movie, new user, or a review.</p>
<a class="btn" href="insert.php">Open Form</a>
</div>

</div>

</section>

    <h1>Movie Database Forms</h1>

    <!-- QUERY FORM -->
    <section>
        <h2>Search the Movie Database</h2>

        <form method="POST" action="">
            <fieldset>
                <legend>Find Movies</legend>

                <?php if (!empty($querySuccess)): ?>
                    <p style="color:lime;"><?= $querySuccess ?></p>
                <?php endif; ?>

                <label for="genre">Search by Genre:</label>
                <select id="genre" name="genre">
                    <option value="">Select Genre</option>
                    <option value="action" <?= ($genre=="action")?"selected":"" ?>>Action</option>
                    <option value="comedy" <?= ($genre=="comedy")?"selected":"" ?>>Comedy</option>
                    <option value="drama" <?= ($genre=="drama")?"selected":"" ?>>Drama</option>
                    <option value="horror" <?= ($genre=="horror")?"selected":"" ?>>Horror</option>
                    <option value="sci-fi" <?= ($genre=="sci-fi")?"selected":"" ?>>Sci-Fi</option>
                </select>
                <span style="color:red;"><?= $queryErrors['genre'] ?? "" ?></span>

                <br><br>

                <label for="director">Search by Director:</label>
                <input type="text" id="director" name="director" value="<?= $director ?>">
                <span style="color:red;"><?= $queryErrors['director'] ?? "" ?></span>

                <br><br>

                <label for="rating">Movie Rating:</label>
                <input type="number" id="rating" name="rating" value="<?= $rating ?>">
                <span style="color:red;"><?= $queryErrors['rating'] ?? "" ?></span>

                <br><br>

                <input type="submit" name="searchBtn" value="Search Movies">

            </fieldset>
        </form>
    </section>

    <hr>

<footer>
<p>© 2026 Movieproject Database System</p>
</footer>

</body>
</html>
