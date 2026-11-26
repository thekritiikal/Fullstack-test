
<?php

session_start();

include("db.php");
require_once("twig.php");
require_once("csrf.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    check_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $captcha = filter_input(INPUT_POST, 'captcha', FILTER_VALIDATE_INT);

    // Check CAPTCHA
    if (!isset($_SESSION['captcha']) ||
        $captcha !== $_SESSION['captcha']) {

        $message = "Incorrect CAPTCHA answer.";

    } else {

        // Find user in database
        $sql = "SELECT * FROM PS5users WHERE username = ?";

        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Verify password
        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];

            unset($_SESSION['captcha']);
            unset($_SESSION['csrf_token']);

            header("Location: list-games.php");
            exit();

        } else {

            $message = "Incorrect username or password.";

        }
    }
}

// Generate CAPTCHA question
$num1 = random_int(1, 10);
$num2 = random_int(1, 10);

$_SESSION['captcha'] = $num1 + $num2;

// Display Twig template
echo $twig->render('login.html', [

    'message' => $message,
    'num1' => $num1,
    'num2' => $num2,
    'csrf_token' => $_SESSION['csrf_token']

]);
