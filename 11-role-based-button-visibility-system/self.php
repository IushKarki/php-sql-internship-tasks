<?php 

$role = 'admin';     // user, admin

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role-Based Button Visibility</title>

    <style>
        .contaner {
            width: 300px;
            margin: 50px auto;
            text-align: center;
        }
        button {
            padding: 10px 15px;
            margin: 5px;
            font-size: 10px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="contaner">

    <?php if ($role === 'admin'): ?>
        <button>Edit</button>
        <button>Delete</button>
    <?php elseif ($role === 'user'): ?>
        <button>View</button>
    <?php else: ?>
        <p>No action available....</p>
    <?php endif?>
        
    

    </div>


</body>
</html>