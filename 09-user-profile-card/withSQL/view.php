<?php 

require 'db.php';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_GET['id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if($user): ?>
        <div class="card">
            <h2><?=htmlspecialchars($user['name']) ?></h2>
            <h2><?=htmlspecialchars($user['email']) ?></h2>
            <p>Role: <?= htmlspecialchars($user['role']) ?></p>

            <?php if ($user['role'] === "Admin"): ?>
                <div class="badge">Admin</div>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <p>User not found.</p>
        <?php endif; ?>
</body>
</html>