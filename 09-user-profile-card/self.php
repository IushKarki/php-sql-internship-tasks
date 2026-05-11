<?php 
    $user = [
        'name' => 'Anurag Karki',
        'email' => 'anuragkarki9528@gmail.com',
        'role' => 'Admin',
    ];



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile Card</title>

    <style>
        body {
            font-family: Arial, sans-serif; 
            display: flex;
            justify-content: center;
            margin-top: 50px;
        }
        .card {
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .badge {
        display: inline-block;
        background-color: green;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        margin-top: 10px;
        font-weight: bold;
        }
        .user-info {
        margin-bottom: 10px;
        }

    </style>
</head>
<body>
    
    <div class ="card">

    <h2><?php echo $user['name']?></h2> 
    <div class = "user-info"><strong>Email: </strong><?php echo $user['email']?></div>
    <div class = "user-info"><strong>Role: </strong><?php echo $user['role']?></div>

    <?php if ($user['role'] === 'Admin'):?>
        <div class = "badge">Admin</div>
    <?php endif?>


    </div>
   
</body>
</html>