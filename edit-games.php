
<?php
require_once("auth.php");
include("db.php");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("Invalid game ID.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['game_name']);
    $description = trim($_POST['game_description']);
    $date = $_POST['released_date'];
    $rating = filter_var($_POST['rating'], FILTER_VALIDATE_INT);

    if ($name == "" || $description == "" ||
        $date == "" || $rating === false ||
        $rating < 1 || $rating > 10) {

        exit("Please enter valid game details.");
    }

    $sql = "UPDATE PS5games SET game_name = ?,
            game_description = ?, released_date = ?,
            rating = ? WHERE game_id = ?";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("sssii", $name, $description, $date, $rating, $id);
    $stmt->execute();

    header("Location: list-games.php");
    exit();
}

$sql = "SELECT * FROM PS5games WHERE game_id = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$game = $stmt->get_result()->fetch_assoc();

if (!$game) {
    exit("Game not found.");
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Edit PS5 Game</title>
    <meta charset="UTF-8">
	<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit PS5 Game</h1>

<form method="POST">

    <input type="hidden" name="csrf_token"
    value="<?=htmlspecialchars($_SESSION['csrf_token'])?>">

    Game Name:<br>
    <input type="text" name="game_name"
    value="<?=htmlspecialchars($game['game_name'])?>"
    maxlength="255" required>
    <br><br>

    Game Description:<br>
    <textarea name="game_description" required><?=htmlspecialchars($game['game_description'])?></textarea>
    <br><br>

    Release Date:<br>
    <input type="date" name="released_date"
    value="<?=htmlspecialchars($game['released_date'])?>" required>
    <br><br>

    Rating (1-10):<br>
    <input type="number" name="rating"
    value="<?=htmlspecialchars($game['rating'])?>"
    min="1" max="10" required>
    <br><br>

    <button type="submit">Update Game</button>

</form>

<br>
<a href="list-games.php">Back to Games</a>

</body>
</html>
