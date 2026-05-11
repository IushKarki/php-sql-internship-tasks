<?php
session_start();

/* Initialize */
if (!isset($_SESSION['employees'])) {
    $_SESSION['employees'] = [];
}

/* ADD */
function addEmployee($name, $position) {
    $_SESSION['employees'][] = [
        'id' => uniqid(),          // internal ID (hidden)
        'name' => $name,
        'position' => $position
    ];
}

/* DELETE by ID */
function deleteEmployee($id) {
    foreach ($_SESSION['employees'] as $key => $emp) {
        if ($emp['id'] === $id) {
            unset($_SESSION['employees'][$key]);
            $_SESSION['employees'] = array_values($_SESSION['employees']);
            break;
        }
    }
}

/* UPDATE by ID */
function updateEmployee($id, $name, $position) {
    foreach ($_SESSION['employees'] as &$emp) {
        if ($emp['id'] === $id) {
            $emp['name'] = $name;
            $emp['position'] = $position;
            break;
        }
    }
}

/* CRUD Logic */
if (isset($_POST['add'])) {
    addEmployee($_POST['name'], $_POST['position']);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['delete'])) {
    deleteEmployee($_GET['delete']);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['update'])) {
    updateEmployee($_POST['id'], $_POST['name'], $_POST['position']);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Management</title>
</head>
<body>

<h2>Employee Management System</h2>

<!-- ADD FORM (hidden while editing) -->
<?php if (!isset($_GET['edit'])): ?>
<form method="post">
    <input type="text" name="name" placeholder="Enter name" required>
    <input type="text" name="position" placeholder="Enter position" required>
    <button type="submit" name="add">Add</button>
</form>
<?php endif; ?>

<hr>

<!-- LIST -->
<h3>Employee List</h3>
<table border="1" cellpadding="10">
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Position</th>
        <th>Actions</th>
    </tr>

    <?php if (!empty($_SESSION['employees'])): ?>
        <?php foreach ($_SESSION['employees'] as $i => $emp): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($emp['name']) ?></td>
            <td><?= htmlspecialchars($emp['position']) ?></td>
            <td>
                <a href="?edit=<?= $emp['id'] ?>">Edit</a> |
                <a href="?delete=<?= $emp['id'] ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">No employees found</td>
        </tr>
    <?php endif; ?>
</table>

<hr>

<!-- EDIT -->
<?php
if (isset($_GET['edit'])):
    foreach ($_SESSION['employees'] as $emp) {
        if ($emp['id'] === $_GET['edit']) {
            $editEmp = $emp;
            break;
        }
    }
?>
<h3>Edit Employee</h3>
<form method="post">
    <input type="hidden" name="id" value="<?= $editEmp['id'] ?>">
    <input type="text" name="name" value="<?= htmlspecialchars($editEmp['name']) ?>" required>
    <input type="text" name="position" value="<?= htmlspecialchars($editEmp['position']) ?>" required>
    <button type="submit" name="update">Update</button>
</form>
<?php endif; ?>

</body>
</html>
