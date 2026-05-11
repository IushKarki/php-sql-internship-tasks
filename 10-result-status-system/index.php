<?php 

$status = null;       // pass, fail, pending

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? null;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result Status Page</title>

    <style>
        .box {
            width: 300px;
            padding:20px;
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
            background-color: goldenrod;
        }
    </style>


</head>
<body>
    
    <form action="" method="POST">
        <select name="status">
            <option value="pass" <?= ($status === 'pass') ? 'selected' : ''?>>Pass</option>
            <option value="fail" <?= ($status === 'fail') ? 'selected' : ''?>>Fail</option>
            <option value="pending" <?= ($status === 'pending') ? 'selected' : ''?>>Pending</option>
        </select>
        
        <button type = "submit">Submit</button>
    </form>







    <?php if ($status === "pass"): ?>
        <div class="box pass">You Passed!</div>
    
    <?php elseif ($status === "fail"): ?>
        <div class="box fail">You Failed!</div>
    
    <?php elseif ($status === "pending"): ?>
        <div class="box pending">Result Pending!</div>

    <?php endif;?>

</body>
</html>