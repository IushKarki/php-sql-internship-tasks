<?php 
session_start();



if(!isset($_SESSION['visits'])) {
    $_SESSION['visits'] = 1;
} else {
    $_SESSION['visits']++;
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

    <h2>You visited this page <?php echo $_SESSION['visits']?> times.</h2>

</body>
</html>