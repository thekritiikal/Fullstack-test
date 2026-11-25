
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once("csrf.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    check_csrf();
}
?>
