
<?php

echo "PHP Version: " . PHP_VERSION;

echo "<br><br>";

if (class_exists('Twig\Environment')) {
    echo "Twig is available.";
} else {
    echo "Twig is not currently loaded.";
}

?>
