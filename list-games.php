
<?php
session_start();
include("db.php");

$name = trim($_GET['name'] ?? '');
$rating = (int)($_GET['rating'] ?? 0);
$date = $_GET['date'] ?? '';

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
?>

<!doctype html>
<html lang="en">
<head>
    <title>PS5 Games Database</title>
    <meta charset="UTF-8">
</head>

<body>

<h1>PS5 Games Database</h1>

<?php if (isset($_SESSION['user_id'])): ?>

    <p>Welcome, <?=htmlspecialchars($_SESSION['username'])?></p>

    <a href="logout.php">Logout</a>
    |
    <a href="add-games.php">Add New Game</a>

<?php else: ?>

    <a href="login.php">Login</a>
    |
    <a href="register.php">Register</a>

<?php endif; ?>

<br><br>

<form method="GET">

    Game Name:

    <input type="text" name="name" id="gameSearch"
    list="suggestions"
    value="<?=htmlspecialchars($name)?>">

    <datalist id="suggestions"></datalist>

    Minimum Rating:

    <input type="number" name="rating"
    min="0" max="10"
    value="<?=$rating?>">

    Released After or On:

    <input type="date" name="date"
    value="<?=htmlspecialchars($date)?>">

    <button type="submit">Search</button>

    <a href="list-games.php">Reset</a>

</form>

<br>

<p><?=$results->num_rows?> games found.</p>

<table border="1">

    <tr>
        <th>Game Name</th>
        <th>Description</th>
        <th>Release Date</th>
        <th>Rating</th>

        <?php if (isset($_SESSION['user_id'])): ?>
            <th>Actions</th>
        <?php endif; ?>
    </tr>

    <?php while($a_row = mysqli_fetch_assoc($results)): ?>

    <tr>
        <td><?=htmlspecialchars($a_row['game_name'])?></td>
        <td><?=htmlspecialchars($a_row['game_description'])?></td>
        <td><?=htmlspecialchars($a_row['released_date'])?></td>
        <td><?=htmlspecialchars($a_row['rating'])?></td>

        <?php if (isset($_SESSION['user_id'])): ?>

        <td>
            <a href="edit-games.php?id=<?=(int)$a_row['game_id']?>">Edit</a>

            <form method="POST" action="delete-games.php"
            onsubmit="return confirm('Delete this game?');">

                <input type="hidden" name="id"
                value="<?=(int)$a_row['game_id']?>">

                <button type="submit">Delete</button>

            </form>
        </td>

        <?php endif; ?>

    </tr>

    <?php endwhile; ?>

</table>

<script>

document.getElementById("gameSearch").addEventListener("input", function() {

    let name = this.value;

    fetch("search-games.php?name=" + encodeURIComponent(name))
    .then(response => response.json())
    .then(games => {

        let suggestions = document.getElementById("suggestions");

        suggestions.innerHTML = "";

        games.forEach(function(game) {

            let option = document.createElement("option");
            option.value = game;
            suggestions.appendChild(option);

        });

    })
    .catch(error => console.log(error));

});

</script>

</body>
</html>
