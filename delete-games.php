
<?php
require_once("auth.php");
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        exit("Invalid game ID.");
    }

    $sql = "DELETE FROM PS5games WHERE game_id = ?";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: list-games.php");
    exit();
}

echo "Invalid request.";
?>
