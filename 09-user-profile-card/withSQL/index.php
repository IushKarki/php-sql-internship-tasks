<?php 

require 'db.php';

$stmt = $conn->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchALL(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
    <style>
body { font-family: Arial; background:#f4f4f4; }
table { width:80%; margin:30px auto; border-collapse: collapse; background:white; }
th, td { padding:10px; border:1px solid #ccc; text-align:center; }
a { text-decoration:none; padding:5px 8px; }
.add-btn { display:block; width:120px; margin:20px auto; text-align:center; background:green; color:white; }
</style>
</head>
<body>
    
    <a href="add.php" class="add-btn">Add User</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Action</th>
        </tr>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= htmlspecialchars($user['name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['role']) ?></td>
                <td>
                    <a href="view.php?id=<?= $user['id'] ?>">View</a>
                    <a href="edit.php?id=<?= $user['id'] ?>">Edit</a>
                    <a href="delete.php?id=<?= $user['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
    </table>
</body>
</html>



