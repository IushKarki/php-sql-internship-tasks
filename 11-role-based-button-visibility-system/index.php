<?php 

$role = null;       // user, admin

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? null;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role-Based Button Visibility</title>

    
</head>
<body>
    
    <form action="" method="post">
        <select name="role" id="">
            <option value="admin" <?= ($role === 'admin') ? 'selected' : ''?>>Admin</option>
            <option value="user" <?= ($role === 'user') ? 'selected' : ''?>>User</option>
        </select>
        <button type="submit">Submit Role</button>
    </form>


    <div>
        <?php if ($role === "admin"): ?>
            <button>Edit</button>
            <button>Delete</button>
        <?php elseif ($role === "user"): ?>
            <button>View</button>
        <?php endif ?>
    </div>



</body>
</html>