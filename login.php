
<?php
session_start();
include("db.php");

$message = "";

// Check login form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $captcha = filter_input(INPUT_POST, 'captcha', FILTER_VALIDATE_INT);

    // Check CAPTCHA answer
    if (!isset($_SESSION['captcha']) ||
        $captcha !== $_SESSION['captcha']) {

        $message = "Incorrect CAPTCHA answer.";

    } else {

        $sql = "SELECT * FROM PS5users WHERE username = ?";

        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];

            unset($_SESSION['captcha']);

            header("Location: list-games.php");
            exit();

        } else {

            $message = "Incorrect username or password.";

        }
    }
}

// Generate a new CAPTCHA question
$num1 = random_int(1, 10);
$num2 = random_int(1, 10);

$_SESSION['captcha'] = $num1 + $num2;
?>

<!doctype html>
<html lang="en">
<head>
    <title>PS5 Games Login</title>
    <meta charset="UTF-8">
</head>

<body>

<h1>PS5 Games Login</h1>

<p><?=htmlspecialchars($message)?></p>

<form method="POST">

    Username:<br>
    <input type="text" name="username" required>
    <br><br>

    Password:<br>
    <input type="password" name="password" required>
    <br><br>

    Security Question:<br>

    What is <?=$num1?> + <?=$num2?>?

    <br>

    <input type="number" name="captcha" required>

    <br><br>

    <button type="submit">Login</button>

</form>

<br>

<a href="register.php">Create an Account</a>

<br><br>

<a href="list-games.php">Back to Games</a>

</body>
</html>
