<?php
require_once 'includesInsert/db.php';

// Store form values
$userID = "";
$subscription = "";

// Store errors and success message
$errors = [];
$success = "";

// Function to clean user input
function clean_input($data) {
    return htmlspecialchars(trim($data));
}

// Process form when submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userID = clean_input($_POST["userID"] ?? "");
    $subscription = clean_input($_POST["subscription"] ?? "");

    // Validate User ID
    if (empty($userID)) {
        $errors["userID"] = "User ID is required.";
    } elseif (!is_numeric($userID)) {
        $errors["userID"] = "User ID must be a number.";
    }

    // Validate Subscription
    $validSubscriptions = ["free", "basic", "premium"];

    if (empty($subscription)) {
        $errors["subscription"] = "Subscription type is required.";
    } elseif (!in_array($subscription, $validSubscriptions)) {
        $errors["subscription"] = "Please select a valid subscription type.";
    }

    // If no validation errors, update database
    if (empty($errors)) {
        try {
            $dsn = "$type:host=$host;dbname=$db;port=$port;charset=$charset";
            $username = "root";
            $password = "";

            $pdo = new PDO($dsn, $username, $password);

            $sql = "UPDATE users
                    SET subscription_type = :subscription
                    WHERE user_id = :user_id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":subscription" => $subscription,
                ":user_id" => $userID
            ]);

            if ($stmt->rowCount() > 0) {
                $success = "User ID $userID updated to $subscription.";
            } else {
                $errors["database"] = "User not found or no change made.";
            }

        } catch (PDOException $e) {
            $errors["database"] = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update User Subscription</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<header>

<div class="logo">
🎬 Movieproject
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
<p>Search the movie database.</p>
<a class="btn" href="forms.php">Open Form</a>
</div>

<div class="movie-card">
<h3>Update Existing Record</h3>
<p>Update a user subscription.</p>
<a class="btn" href="update.php">Open Form</a>
</div>

<div class="movie-card">
<h3>Insert New Record</h3>
<p>Add a new movie, new user, or a review.</p>
<a class="btn" href="insert.php">Open Form</a>
</div>

</div>

</section>

<section class="movies">

<h2>Update Existing Records</h2>

<div class="movie-grid">

<div class="movie-card">

<h3>Update User Subscription</h3>
<p>Enter the user information below to update a subscription.</p>

<?php if (!empty($success)): ?>
    <p style="color:lime;"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<?php if (!empty($errors["database"])): ?>
    <p style="color:red;"><?= htmlspecialchars($errors["database"]) ?></p>
<?php endif; ?>

<form method="POST" action="">

    <label for="userID">User ID:</label>
    <input type="text" id="userID" name="userID" value="<?= htmlspecialchars($userID) ?>">
    <br>
    <span style="color:red;"><?= $errors["userID"] ?? "" ?></span>

    <br><br>

    <label for="subscription">Subscription Type:</label>
    <select id="subscription" name="subscription">
        <option value="">Select Subscription</option>
        <option value="free" <?= ($subscription == "free") ? "selected" : "" ?>>Free</option>
        <option value="basic" <?= ($subscription == "basic") ? "selected" : "" ?>>Basic</option>
        <option value="premium" <?= ($subscription == "premium") ? "selected" : "" ?>>Premium</option>
    </select>
    <br>
    <span style="color:red;"><?= $errors["subscription"] ?? "" ?></span>

    <br><br>

    <input type="submit" class="btn" value="Update Subscription">

</form>

</div>

</div>

</section>

<footer>
<p>© 2026 Movieproject Database System</p>
</footer>

</body>
</html>