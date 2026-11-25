
<?php
session_start();
include("db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (strlen($username) < 3 || strlen($username) > 100 ||
        strlen($password) < 8 || strlen($password) > 72) {

        $message = "Username or password length is invalid.";

    } else {

        // Check if username already exists
        $sql = "SELECT user_id FROM PS5users WHERE username = ?";

        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $message = "Username already exists.";

        } else {

            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Create new account
            $sql = "INSERT INTO PS5users (username, password)
                    VALUES (?, ?)";

            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("ss", $username, $hashedPassword);
            $stmt->execute();

            $message = "Account created successfully!";
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Create Account</title>
</head>
<body>

<h1>Create PS5 Games Account</h1>

<p><?=htmlspecialchars($message)?></p>

<form method="POST">

    Username:<br>
    <input type="text" name="username"
    minlength="3" maxlength="100" required>
    <br><br>

    Password:<br>
    <input type="password" name="password"
    minlength="8" maxlength="72" required>
    <br><br>

    <button type="submit">Register</button>

</form>

<br>
<a href="list-games.php">Back to Games</a>

</body>
</html>
