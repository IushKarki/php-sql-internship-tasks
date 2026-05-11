<?php 

session_start();

// initialize array
if(!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

// Create
if (isset($_POST['add'])) {
    $_SESSION['users'][] = $_POST['name'];          // question  where is position
}

// Delete
if(isset($_GET['delete'])) {
    $index = $_GET['delete'];                   
    if (isset($_SESSION['users'][$index])) {
        unset($_SESSION['users'][$index]);
        $_SESSION['users'] = array_values($_SESSION['users']); // reindex array
    }

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;

}
// Update
if(isset($_POST['update'])) {
    $index = (int) $_POST['index'];
    $name = trim($_POST['name']);
    if (isset($_SESSION['users'][$index]) && $name !== '') {
        $_SESSION['users'][$index] = $name;
    }
    header("Location: ".$_SERVER['PHP_SELF']); // redirect to prevent refresh issues
    exit;
}
// $employees = [
//     ["id"=>1, "name"=>"Ayush", "position"=> "Manager"],
//     ["id"=>2, "name"=>"Anurag", "position"=> "Intern"],
//     ["id"=>3, "name"=>"Bikash", "position"=> "Developer"],
//     ["id"=>4, "name"=>"Bipul", "position"=> "Designer"]
// ];

// function displayEmployees($employees) {
//     if (empty($employees)){
//         echo "No employees found.<br />";
//         return;
//     }

//     echo "<h3>Employee List</h3>";
//     foreach ($employees as $index=> $emp){
//         echo "Index: $index | ID: {$emp['id']} | Name: {$emp['name']} | Position: {$emp['position']}<br> ";
//     }
// }

// // function to add employee
// function addEmployee(&$employees, $id, $name, $position) {
//     $employees[] = [
//         "id"=>$id,
//         "name"=>$name,
//         "position"=>$position
//     ];
// }

// // function to delete employee using index
// function deleteEmployee(&$employees, $index) {
//    if (isset($employees[$index])) {
//     unset($employees[$index]);
//     $employees = array_values($employees);
//    }else{
//     echo "Invalide index. Cannot delete.<br>";
//    }
// }

// displayEmployees($employees);

// addEmployee($employees, 4,"Sita", "HR");

// deleteEmployee($employees, 1);

// echo "<br><strong>After Add & Delete:</strong><br />";
// displayEmployees($employees);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Crud</title>
</head>
<body>

    <h2>Simple CRUD using HTML & PHP</h2>

    <!-- creat -->
    <form method = "post" action ="<?= $_SERVER['PHP_SELF'] ?>">
        <input type="text" name="name" placeholder= "Enter name" required>
        <button type="submit" name="add">Add</button>
    </form>

    <!-- read -->
    <table border="1" cellpadding="10">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($_SESSION['users'] as $i => $name):  ?>
            <tr>
                <td><?= $i ?></td>
                <td><?= $name ?></td>
                <td>
                    <a href="?edit=<?= $i ?>">Edit</a> |            
                    <a href="?delete=<?= $i ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <!-- update -->
    <?php if (isset($_GET['edit'])): ?>
    <?php $editIndex = (int) $_GET['edit']; ?>
    <?php if (isset($_SESSION['users'][$editIndex])): ?>
        <form method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
            <input type="hidden" name="index" value="<?= $editIndex ?>">
            <input type="text" name="name" value="<?= htmlspecialchars($_SESSION['users'][$editIndex]) ?>" required>
            <button type="submit" name="update">Update</button>
        </form>
    <?php endif; ?>
<?php endif; ?>

</body>
</html>