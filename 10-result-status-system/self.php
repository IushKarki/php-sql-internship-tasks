<?php 

$status = 'pass';       // pass , fail , pending 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result Status Page</title>

    <style>
        .box{
            width: 300px;
            padding: 20px;
            margin: 50px auto;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            border-radius: 8px;
            color: white;
            background-color: grey;
        }
        .pass {
            background-color: green;
        }
        .fail {
            background-color: red;
        }
        .pending {
            background-color: yellow;
        }
    </style>
</head>
<body>
    
    <?php if ($status === 'pass'): ?>
        <div class = "box pass">You have Passed!</div>
    <?php elseif ($status === 'fail'): ?>
        <div class="box fail">You have Failed!</div>
    <?php elseif ($status === 'pending'): ?>
        <div class="box pending">Result is Pending...</div>
    <?php else:?>
        <div class="box">Unknown Status..</div>
    <?php endif?>

</body>
</html>