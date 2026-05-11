<?php 
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['flash_message'] = "Form submitted succesfully!";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>flash message</title>
</head>
<body>
    
    <?php
        if (isset($_SESSION['flash_message'])) {
            echo '<div>' . $_SESSION['flash_message'] . '</div>';
            unset($_SESSION['flash_message']);
        }
    ?>


    <form method="post">
        <button type="submit">Sumbit Form</button>
    </form>

</body>
</html>