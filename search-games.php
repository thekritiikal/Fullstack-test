
<?php
include("db.php");

$name = trim($_GET['name'] ?? '');
$search = "%" . $name . "%";

$sql = "SELECT game_name FROM PS5games
        WHERE game_name LIKE ?
        LIMIT 5";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $search);
$stmt->execute();

$results = $stmt->get_result();

$games = array();

while ($row = $results->fetch_assoc()) {
    $games[] = $row['game_name'];
}

header("Content-Type: application/json");
echo json_encode($games);
?>
