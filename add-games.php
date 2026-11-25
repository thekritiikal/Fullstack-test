
<?php
require_once("auth.php");
include("db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['game_name']);
    $description = trim($_POST['game_description']);
    $date = $_POST['released_date'];
    $rating = filter_var($_POST['rating'], FILTER_VALIDATE_INT);

    if ($name != "" && $description != "" &&
        $date != "" && $rating !== false &&
        $rating >= 1 && $rating <= 10) {

        $sql = "INSERT INTO PS5games
        (game_name, game_description, released_date, rating)
        VALUES (?, ?, ?, ?)";

        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sssi", $name, $description, $date, $rating);
        $stmt->execute();

        $message = "Game added successfully!";

    } else {
        $message = "Please enter valid game details.";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Add PS5 Game</title>
    <meta charset="UTF-8">
</head>
<body>

<h1>Add New PS5 Game</h1>

<p><?=htmlspecialchars($message)?></p>

<form method="POST">

    <input type="hidden" name="csrf_token"
    value="<?=htmlspecialchars($_SESSION['csrf_token'])?>">

    Game Name:<br>
    <input type="text" name="game_name" maxlength="255" required>
    <br><br>

    Game Description:<br>
    <textarea name="game_description" required></textarea>
    <br><br>

    Release Date:<br>
    <input type="date" name="released_date" required>
    <br><br>

    Rating (1-10):<br>
    <input type="number" name="rating" min="1" max="10" required>
    <br><br>

    <button type="submit">Add Game</button>

</form>

<br>
<a href="list-games.php">Back to Games</a>

</body>
</html>
