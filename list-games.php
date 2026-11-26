
<?php

session_start();

require_once("csrf.php");
require_once("twig.php");
include("db.php");

// Receive search information
$name = trim($_GET['name'] ?? '');
$rating = (int)($_GET['rating'] ?? 0);
$date = $_GET['date'] ?? '';

// Search database
$sql = "SELECT * FROM PS5games
        WHERE game_name LIKE ?
        AND rating >= ?
        AND (? = '' OR released_date >= ?)
        ORDER BY released_date";

$search = "%" . $name . "%";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("siss", $search, $rating, $date, $date);
$stmt->execute();

$results = $stmt->get_result();

// Convert results into an array
$games = $results->fetch_all(MYSQLI_ASSOC);

// Display Twig template
echo $twig->render('games.html', [

    'games' => $games,
    'num_rows' => count($games),
    'name' => $name,
    'rating' => $rating,
    'date' => $date,
    'logged_in' => isset($_SESSION['user_id']),
    'username' => $_SESSION['username'] ?? '',
    'csrf_token' => $_SESSION['csrf_token']

]);
