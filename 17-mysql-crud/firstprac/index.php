<!-- Inserting data from form -->

<?php include 'database_practice.php'; ?>

<h2>Add User</h2>


<!-- updating record -->
<?php 
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>




<form action="" method="post">
    <input type="hidden" name="id" value="<?=$editUser['id'] ?? '' ?>">
    Name: <input type="text" name="name" value="<?= $editUser['name'] ?? '' ?>" required>
    Email: <input type="email" name="email" value="<?=$editUser['email'] ?? ''?>" required>
    <button type="submit" name="<?= isset($editUser) ? 'update' : 'add' ?>"> 
        <?= isset($editUser) ? 'Update' : 'Add' ?>
    </button>
</form>

<?php 
if (isset($_POST['add'])){
    $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    $stmt->execute([$_POST['name'], $_POST['email']]);
    echo "User added successfully!";
}
?>

<?php 
if (isset($_POST['update'])) {
    $stmt = $conn->prepare("UPDATE users SET name =?, email = ? WHERE id = ?");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['id']]);
    header("Location: index.php");
}

?>

<?php 
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: index.php");
}
?>





<!-- Fetching data and showing in table -->

<h2>Users List</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Emial</th>
        <th>Action</th>
    </tr>
<?php
$stmt = $conn->query("SELECT * FROM users");
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td>
        <a href="?edit=<?= $row['id']; ?>">Edit</a>
        <a href="?delete=<?= $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</table>






