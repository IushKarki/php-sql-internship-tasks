<?php

session_start();

if (!isset($_SESSION['visit'])) {
    $_SESSION['visit'] = 1;
} else {
    $_SESSION['visit']++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Visit Counter</title>
</head>
<body>
    <h2>You visited this page <?= $_SESSION['visit']?> times</h2>
</body>
</html>