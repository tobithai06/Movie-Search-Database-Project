<?php
require_once 'includesInsert/db.php';         
require_once 'includesInsert/validation.php'; 

// INSERT VARIABLES
$movieErrors = []; $userErrors = []; $reviewErrors = [];
$movieSuccess = ""; $userSuccess = ""; $reviewSuccess = "";

// Initialize fields
$title = $genre = $year = $rated = "";
$name = $email = $subscription = "";
$movie_id = $user_id = $rating = $comment = "";

// INSERT FORM
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // INSERT MOVIE
    if (isset($_POST['addMovieBtn'])) {
        // Get and clean values using reusable function
        $title = clean_input($_POST['title'] ?? '');
        $genre = $_POST['genre'] ?? '';
        $year = clean_input($_POST['year'] ?? '');
        $rated = $_POST['rated'] ?? '';

        // Validation using reusable logic
        if (empty($title)) $movieErrors['title'] = "Title is required";
        
        $valid_genres = ['action', 'comedy', 'drama', 'horror'];
        if (!is_valid_option($genre, $valid_genres)) $movieErrors['genre'] = "Invalid genre";

        if (!is_valid_int($year) || $year < 1888 || $year > 2030) {
            $movieErrors['year'] = "Provide a valid year (1888-2030)";
        }

        // Validate the new Rated field
        $valid_ratings = ['G', 'PG', 'PG-13', 'R', 'NC-17', 'NR'];
        if (!is_valid_option($rated, $valid_ratings)) {
            $movieErrors['rated'] = "Select a valid PG rating";
        }

        if (empty($movieErrors)) {
            try {
                $sql = "INSERT INTO movies (title, release_year, rated) VALUES (:title, :year, :rated)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'title' => $title,
                    'year'  => $year,
                    'rated' => $rated
                ]);
                $movieSuccess = "Successfully added movie: " . htmlspecialchars($title);
            } catch (PDOException $e) {
                $movieErrors['db'] = "Database error: " . $e->getMessage();
            }
        }
    }

    // INSERT USER
    if (isset($_POST['addUserBtn'])) {
        $name = clean_input($_POST['name'] ?? '');
        $email = clean_input($_POST['email'] ?? '');
        $subscription = $_POST['subscription'] ?? '';

        if (empty($name)) $userErrors['name'] = "Name is required";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $userErrors['email'] = "Invalid email format";
        
        $valid_subs = ['basic', 'premium'];
        if (!is_valid_option($subscription, $valid_subs)) $userErrors['subscription'] = "Invalid subscription type";

        if (empty($userErrors)) {
            try {
                $sql = "INSERT INTO users (username, email, subscription_type) VALUES (:name, :email, :sub)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['name' => $name, 'email' => $email, 'sub' => $subscription]);
                $userSuccess = "User " . htmlspecialchars($name) . " added successfully!";
            } catch (PDOException $e) {
                $userErrors['db'] = "Database error: " . $e->getMessage();
            }
        }
    }

    // INSERT REVIEW
    if (isset($_POST['addReviewBtn'])) {
        $movie_id = clean_input($_POST['movie_id'] ?? '');
        $user_id = clean_input($_POST['user_id'] ?? '');
        $rating = clean_input($_POST['rating'] ?? '');
        $comment = clean_input($_POST['comment'] ?? '');

        if (!is_valid_int($movie_id)) $reviewErrors['movie_id'] = "Movie ID must be a number";
        if (!is_valid_int($user_id)) $reviewErrors['user_id'] = "User ID must be a number";
        
        if (!is_numeric($rating) || $rating < 1 || $rating > 5) {
            $reviewErrors['rating'] = "Rating must be between 1 and 5";
        }

        if (empty($reviewErrors)) {
            try {
                $sql = "INSERT INTO reviews (movie_id, user_id, rating, review_text) 
                        VALUES (:mid, :uid, :rate, :text)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'mid'  => $movie_id,
                    'uid'  => $user_id,
                    'rate' => $rating,
                    'text' => $comment
                ]);
                $reviewSuccess = "Review added successfully!";
            } catch (PDOException $e) {
                $reviewErrors['db'] = "Error: Check if IDs exist. " . $e->getMessage();
            }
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
<p>Search for a movie.</p>
<a class="btn" href="forms.php">Open Form</a>
</div>

<div class="movie-card">
<h3>Update Existing Record</h3>
<p>Update your subscription.</p>
<a class="btn" href="update.php">Open Form</a>
</div>

<div class="movie-card">
<h3>Insert New Record</h3>
<p>Add a new movie, new user, or a review.</p>
<a class="btn" href="insert.php">Open Form</a>
</div>

</div>

</section>

    <h1>Add to Records</h1>

    <!-- INSERT FORM -->
    <section>
        <h2>Add a new movie, new user, or a review!</h2>

        <!-- Insert Movie Form -->
        <fieldset>
            <legend>Add a New Movie</legend>

            <?php if (!empty($movieSuccess)): ?>
                <p style="color:lime;"><?= $movieSuccess ?></p>
            <?php endif; ?>

            <form method="POST">

                <label for="movie">Movie Title:</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($title); ?>">
                <span style="color:red;"><?= $movieErrors['title'] ?? "" ?></span>

                <br><br>

                <label>Genre:</label>
                <select name="genre">
                    <option value="">Select</option>
                    <option value="action" <?= ($genre=="action")?"selected":"" ?>>Action</option>
                    <option value="comedy" <?= ($genre=="comedy")?"selected":"" ?>>Comedy</option>
                    <option value="drama" <?= ($genre=="drama")?"selected":"" ?>>Drama</option>
                    <option value="horror" <?= ($genre=="horror")?"selected":"" ?>>Horror</option>
                </select>
                <span style="color:red;"><?= $movieErrors['genre'] ?? "" ?></span>

                <br><br>

                <label for="rated">PG Rating:</label>
                <select name="rated" id="rated">
                    <option value="">Select</option>
                    <option value="G" <?= ($rated=="G")?"selected":"" ?>>G</option>
                    <option value="PG" <?= ($rated=="PG")?"selected":"" ?>>PG</option>
                    <option value="PG-13" <?= ($rated=="PG-13")?"selected":"" ?>>PG-13</option>
                    <option value="R" <?= ($rated=="R")?"selected":"" ?>>R</option>
                    <option value="NC-17" <?= ($rated=="NC-17")?"selected":"" ?>>NC-17</option>
                    <option value="NR" <?= ($rated=="NR")?"selected":"" ?>>NR (Not Rated)</option>
                </select>
                <span style="color:red;"><?= $movieErrors['rated'] ?? "" ?></span>

                <br><br>

                <label for="year">Release Year:</label>
                <input type="number" id="year" name="year" min="1888" max="2030" value="<?php echo htmlspecialchars($year); ?>">
                <span style="color:red;"><?= $movieErrors['year'] ?? "" ?></span>

                <br><br>

                <input type="submit" name="addMovieBtn" value="Add Movie">

            </form>

        </fieldset>

        <br>

        <!-- Insert User Form -->
        <fieldset>
            <legend>Add a New User</legend>    

            <?php if (!empty($userSuccess)): ?>
                <p style="color:lime;"><?= $userSuccess ?></p>
            <?php endif; ?>

            <form method="POST">

                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($name); ?>">
                <span style="color:red;"><?= $userErrors['name'] ?? "" ?></span>

                <br><br>

                <label for="email">Email:</label>
                <input type="text" id="email" name="email" value="<?= htmlspecialchars($email); ?>">
                <span style="color:red;"><?= $userErrors['email'] ?? "" ?></span>

                <br><br>

                <label>Subscription:</label>
                <select name="subscription">
                    <option value="">Select</option>
                    <option value="basic" <?= ($subscription=="basic")?"selected":"" ?>>Basic</option>
                    <option value="premium" <?= ($subscription=="premium")?"selected":"" ?>>Premium</option>
                </select>
                <span style="color:red;"><?= $userErrors['subscription'] ?? "" ?></span>

                <br><br>

                <input type="submit" name="addUserBtn" value="Add User">

            </form>

        </fieldset>

        <br>

        <!-- Insert Review Form -->
        <fieldset>
            <legend>Add a Movie Review</legend>

            <?php if (!empty($reviewSuccess)): ?>
                <p style="color:lime;"><?= $reviewSuccess ?></p>
            <?php endif; ?>

            <form method="POST">

                <label for="movie_id">Movie ID:</label>
                <input type="text" id="movie_id" name="movie_id" value="<?= htmlspecialchars($movie_id); ?>">
                <span style="color:red;"><?= $reviewErrors['movie_id'] ?? "" ?></span>

                <br><br>

                <label for="user_id">User ID:</label>
                <input type="text" id="user_id" name="user_id" value="<?= htmlspecialchars($user_id); ?>">
                <span style="color:red;"><?= $reviewErrors['user_id'] ?? "" ?></span>

                <br><br>
                
                <label>Rating (1-5):</label>
                <input type="number" name="rating" min="1" max="5" value="<?= htmlspecialchars($rating); ?>">
                <span style="color:red;"><?= $reviewErrors['rating'] ?? "" ?></span>
                
                <br><br>

                <label>Comment:</label>
                <input type="text" name="comment" value="<?= htmlspecialchars($comment); ?>">
                <span style="color:red;"><?= $reviewErrors['comment'] ?? "" ?></span>

                <br><br>

                <input type="submit" name="addReviewBtn" value="Add Review">

            </form>

        </fieldset>

    </section>

<footer>
<p>© 2026 Movieproject Database System</p>
</footer>

</body>
</html>